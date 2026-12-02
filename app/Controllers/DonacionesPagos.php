<?php

namespace App\Controllers;

use App\Models\DonacionModel;
use App\Models\ProyectoModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use MercadoPago\Client\Payment\PaymentClient;
use MercadoPago\Client\Preference\PreferenceClient;
use MercadoPago\Exceptions\MPApiException;
use MercadoPago\MercadoPagoConfig;

class DonacionesPagos extends BaseController
{
    private DonacionModel $donaciones;
    private ProyectoModel $proyectos;

    public function __construct()
    {
        MercadoPagoConfig::setAccessToken(env('MP_ACCESS_TOKEN'));

        $this->donaciones = new DonacionModel();
        $this->proyectos  = new ProyectoModel();
    }

    // POST /pagos/iniciar/{id_proyecto}
    public function iniciar(int $idProyecto)
    {
        helper('proyectos');

        $proyecto = $this->proyectos->find($idProyecto);
        if ($proyecto === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        if (! empty($proyecto['financiado_at'])) {
            return redirect()->to('proyecto/' . $idProyecto)
                ->with('error', 'Este proyecto ya alcanzó su meta y no recibe más donaciones.');
        }

        $monto = round((float) $this->request->getPost('monto'), 2);
        if ($monto <= 0) {
            return redirect()->back()->withInput()->with('error', 'Ingresá un monto válido mayor a 0.');
        }

        $idUsuario = (int) session()->get('id');
        if ((int) $proyecto['id_usuario'] === $idUsuario) {
            return redirect()->back()->with('error', 'No podés donar a tu propio proyecto.');
        }

        $proyectoConProgreso = $this->proyectos->conProgreso([$proyecto])[0];
        $falta               = round((float) $proyectoConProgreso['dinero_conseguir'] - (float) $proyectoConProgreso['recaudado'], 2);

        if ($falta <= 0) {
            return redirect()->to('proyecto/' . $idProyecto)
                ->with('error', 'Este proyecto ya alcanzó su meta y no recibe más donaciones.');
        }

        if ($monto > $falta) {
            return redirect()->back()->withInput()
                ->with('error', 'Solo faltan ' . dinero($falta) . ' para llegar a la meta.');
        }

        // 1. Guardamos la donación como 'pendiente' antes de ir a Mercado Pago (no suma a la barra todavía)
        $idDonacion = $this->donaciones->insert([
            'id_proyecto' => $proyecto['id_proyecto'],
            'id_usuario'  => $idUsuario,
            'monto'       => $monto,
            'estado'      => 'pendiente',
        ]);

        // 2. Armamos la preferencia
        $datosPreferencia = [
            'items' => [[
                'id'          => (string) $proyecto['id_proyecto'],
                'title'       => 'Donación a: ' . $proyecto['titulo'],
                'quantity'    => 1,
                'unit_price'  => $monto,
                'currency_id' => 'ARS',
            ]],
            'external_reference' => (string) $idDonacion,
            'back_urls' => [
                'success' => site_url('pagos/exito'),
                'failure' => site_url('pagos/fallo'),
                'pending' => site_url('pagos/pendiente'),
            ],
        ];

        // Solo activamos auto_return y notification_url si NO estamos en localhost puro
        if (! $this->esLocal()) {
            $datosPreferencia['auto_return']      = 'approved';
            $datosPreferencia['notification_url'] = site_url('pagos/webhook');
        }

        try {
            $preferencia = (new PreferenceClient())->create($datosPreferencia);
        } catch (MPApiException $e) {
            log_message('error', 'MP Error: ' . json_encode($e->getApiResponse()->getContent()));
            $this->donaciones->delete($idDonacion);
            return redirect()->back()->with('error', 'No se pudo iniciar el pago. Probá de nuevo.');
        }

        // 3. Guardamos el preference_id y redirigimos al Checkout Pro
        $this->donaciones->update($idDonacion, [
            'preference_id' => $preferencia->id,
        ]);

        return redirect()->to($preferencia->init_point);
    }

    // GET /pagos/exito, /pagos/fallo y /pagos/pendiente
    public function exito()
    {
        return $this->volver();
    }

    public function fallo()
    {
        return $this->volver();
    }

    public function pendiente()
    {
        return $this->volver();
    }

    // GET /pagos/estado/{id_donacion} : usado por JavaScript para verificar vía SDK si el pago fue completado y autorizado
    public function estado(int $idDonacion)
    {
        helper('proyectos');

        $donacion = $this->donaciones->find($idDonacion);
        if ($donacion === null || (int) $donacion['id_usuario'] !== (int) session()->get('id')) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Donación no encontrada.']);
        }

        $paymentId = $this->request->getGet('payment_id') ?: ($donacion['payment_id'] ?? null);

        // Si tenemos payment_id y el pago aún no terminó en estado definitivo, consultamos al SDK de Mercado Pago
        if ($paymentId && ! in_array($donacion['estado'], array_merge(DonacionModel::ESTADOS_MP_AUTORIZADOS, ['rejected', 'cancelled']), true)) {
            $actualizada = $this->sincronizarPago((string) $paymentId);
            if ($actualizada !== null) {
                $donacion = $actualizada;
            }
        }

        $proyecto = $this->proyectos->find((int) $donacion['id_proyecto']);
        if ($proyecto === null) {
            return $this->response->setStatusCode(404)->setJSON(['error' => 'Proyecto no encontrado.']);
        }

        $proyecto   = $this->proyectos->conProgreso([$proyecto])[0];
        $autorizado = in_array($donacion['estado'], DonacionModel::ESTADOS_MP_AUTORIZADOS, true);

        return $this->response->setJSON([
            'id_donacion' => (int) $donacion['id_donacion'],
            'estado'      => $donacion['estado'],
            'autorizado'  => $autorizado,
            'recaudado'   => (float) $proyecto['recaudado'],
            'meta'        => (float) $proyecto['dinero_conseguir'],
            'porcentaje'  => (float) $proyecto['porcentaje'],
            'ancho'       => ancho_barra($proyecto['porcentaje']),
            'financiado'  => ! empty($proyecto['financiado_at']),
        ]);
    }

    private function volver()
    {
        $paymentId = $this->request->getGet('payment_id') ?: $this->request->getGet('collection_id');
        if (! $paymentId || $paymentId === 'null') {
            return redirect()->to('/usuario/donaciones')->with('error', 'El pago no se completó o fue cancelado.');
        }

        $donacion = $this->sincronizarPago((string) $paymentId);
        if ($donacion === null || (int) $donacion['id_usuario'] !== (int) session()->get('id')) {
            return redirect()->to('/usuario/donaciones')->with('error', 'No encontramos esa donación.');
        }

        $proyecto = $this->proyectos->find((int) $donacion['id_proyecto']);
        if ($proyecto === null) {
            return redirect()->to('/usuario/donaciones')->with('error', 'No encontramos el proyecto asociado.');
        }

        $proyecto          = $this->proyectos->conProgreso([$proyecto])[0];
        $pagoAutorizado    = in_array($donacion['estado'], DonacionModel::ESTADOS_MP_AUTORIZADOS, true);
        $recaudadoActual   = (float) $proyecto['recaudado'];
        $recaudadoAnterior = $pagoAutorizado
            ? max(0.0, round($recaudadoActual - (float) $donacion['monto'], 2))
            : $recaudadoActual;
        $meta              = (float) $proyecto['dinero_conseguir'];
        $porcentajeAnterior = $meta > 0 ? round($recaudadoAnterior / $meta * 100, 1) : 0.0;

        return view('Donaciones/resultados', [
            'donacion'           => $donacion,
            'proyecto'           => $proyecto,
            'paymentId'          => (string) $paymentId,
            'pagoAutorizado'     => $pagoAutorizado,
            'recaudadoAnterior'  => $recaudadoAnterior,
            'porcentajeAnterior' => $porcentajeAnterior,
        ]);
    }

    // true si la app corre en la compu (localhost / 127.0.0.1)
    private function esLocal(): bool
    {
        $host = parse_url(site_url(), PHP_URL_HOST);

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    }

    // Consulta el estado real del pago en Mercado Pago mediante la SDK y actualiza la BD
    private function sincronizarPago(string $paymentId): ?array
    {
        try {
            $pago = (new PaymentClient())->get((int) $paymentId);
        } catch (MPApiException $e) {
            log_message('error', 'MP Error al leer pago ' . $paymentId . ': ' . json_encode($e->getApiResponse()->getContent()));
            return null;
        }

        $donacion = $this->donaciones->find((int) $pago->external_reference);
        if ($donacion === null) {
            return null;
        }

        $idProyecto = (int) $donacion['id_proyecto'];
        $estado     = (string) $pago->status;

        $db = \Config\Database::connect();
        $db->transBegin();
        $db->query(
            'SELECT id_proyecto FROM ' . $db->prefixTable('Proyectos') . ' WHERE id_proyecto = ? FOR UPDATE',
            [$idProyecto]
        );

        // Guardamos el estado real ('approved', 'authorized', 'pending', 'rejected', etc.) y el payment_id
        $this->donaciones->update($donacion['id_donacion'], [
            'estado'     => $estado,
            'payment_id' => (string) $paymentId,
        ]);

        // Solo cuando el pago se completa y se autoriza actualizamos el estado de financiación del proyecto
        if (in_array($estado, DonacionModel::ESTADOS_MP_AUTORIZADOS, true)) {
            $this->proyectos->marcarSiAlcanzoMeta($idProyecto);
        }

        $db->transCommit();

        return $this->donaciones->find($donacion['id_donacion']);
    }

    // POST /pagos/webhook
    public function webhook()
    {
        $json   = $this->request->getJSON(true);
        $tipo   = $this->request->getGet('type') ?? ($json['type'] ?? null);
        $dataId = $this->request->getGet('data_id')
            ?? $this->request->getGet('data.id')
            ?? ($json['data']['id'] ?? null);

        $dataId = $dataId !== null ? (string) $dataId : null;

        if (! $this->firmaValida($dataId)) {
            return $this->response->setStatusCode(401);
        }

        if ($tipo === 'payment' && $dataId) {
            $this->sincronizarPago($dataId);
        }

        return $this->response->setStatusCode(200);
    }

    private function firmaValida(?string $dataId): bool
    {
        $firma     = $this->request->getHeaderLine('x-signature');
        $requestId = $this->request->getHeaderLine('x-request-id');

        $partes = [];
        foreach (explode(',', $firma) as $par) {
            [$clave, $valor] = array_pad(explode('=', trim($par), 2), 2, '');
            $partes[$clave] = $valor;
        }

        if (empty($partes['ts']) || empty($partes['v1'])) {
            return false;
        }

        $manifiesto = "id:{$dataId};request-id:{$requestId};ts:{$partes['ts']};";
        $esperado   = hash_hmac('sha256', $manifiesto, env('MP_WEBHOOK_SECRET'));

        return hash_equals($esperado, $partes['v1']);
    }
}
