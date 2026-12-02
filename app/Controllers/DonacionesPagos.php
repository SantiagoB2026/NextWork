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
        $proyecto = $this->proyectos->find($idProyecto);
        if ($proyecto === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $monto = (float) $this->request->getPost('monto');
        if ($monto <= 0) {
            return redirect()->back()->with('error', 'Ingresá un monto válido mayor a 0.');
        }

        $idUsuario = (int) session()->get('id');
        if ((int) $proyecto['id_usuario'] === $idUsuario) {
            return redirect()->back()->with('error', 'No podés donar a tu propio proyecto.');
        }

        // 1. Guardamos la donación como 'pendiente' antes de ir a Mercado Pago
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
        if (strpos(site_url(), 'localhost') === false && strpos(site_url(), '127.0.0.1') === false) {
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

    private function volver()
    {
        $paymentId = $this->request->getGet('payment_id');
        if (! $paymentId || $paymentId === 'null') {
            return redirect()->to('/usuario/donaciones')->with('error', 'El pago no se completó o fue cancelado.');
        }

        $donacion = $this->sincronizarPago($paymentId);
        if ($donacion === null || (int) $donacion['id_usuario'] !== (int) session()->get('id')) {
            return redirect()->to('/usuario/donaciones')->with('error', 'No encontramos esa donación.');
        }

        return view('Donaciones/resultados', ['donacion' => $donacion]);
    }

    // true si la app corre en la compu (localhost / 127.0.0.1)
    private function esLocal(): bool
    {
        $host = parse_url(site_url(), PHP_URL_HOST);

        return in_array($host, ['localhost', '127.0.0.1', '::1'], true);
    }

    // Consulta el estado real del pago en Mercado Pago y actualiza la BD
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

        // Actualizamos el estado con lo que responde Mercado Pago ('approved', 'pending', 'rejected')
        $this->donaciones->update($donacion['id_donacion'], [
            'estado' => $pago->status,
        ]);

        return $this->donaciones->find($donacion['id_donacion']);
    }

    // POST /pagos/webhook
    public function webhook()
    {
        $tipo   = $this->request->getGet('type');
        $dataId = $this->request->getGet('data_id');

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
