<?php

namespace App\Controllers;

use App\Libraries\AccesoProyecto;
use App\Models\DenunciaModel;
use App\Models\MensajeModel;
use App\Models\ProyectoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class DenunciasController extends BaseController
{
    /** POST proyecto/{id}/denunciar : permite a un usuario denunciar un proyecto (1 vez por usuario) */
    public function denunciar(int $idProyecto)
    {
        $proyecto = (new ProyectoModel())->find($idProyecto);
        if ($proyecto === null) {
            throw PageNotFoundException::forPageNotFound('No existe el proyecto solicitado.');
        }

        $acceso = AccesoProyecto::de($proyecto);
        if (! $acceso['puedeVer']) {
            throw PageNotFoundException::forPageNotFound('No existe el proyecto solicitado.');
        }

        $volver = redirect()->to('proyecto/' . $idProyecto . '#denuncias');

        if ($acceso['yo'] <= 0 || $acceso['tipo'] === 'admin') {
            return $volver->with('error', 'Tu cuenta no puede denunciar proyectos.');
        }

        if ($acceso['esEquipo']) {
            return $volver->with('error', 'No podés denunciar un proyecto del que formás parte.');
        }

        $denunciaModel = new DenunciaModel();

        if ($denunciaModel->yaDenuncio($idProyecto, $acceso['yo'])) {
            return $volver->with('error', 'Ya denunciaste este proyecto anteriormente.');
        }

        $motivo      = trim((string) $this->request->getPost('motivo'));
        $descripcion = trim((string) $this->request->getPost('descripcion'));

        if (! in_array($motivo, DenunciaModel::MOTIVOS, true)) {
            return $volver->withInput()->with('error', 'Seleccioná un motivo de denuncia válido.');
        }

        if (mb_strlen($descripcion) > 500) {
            return $volver->withInput()->with('error', 'El detalle de la denuncia no puede superar los 500 caracteres.');
        }

        $guardada = $denunciaModel->insert([
            'id_proyecto' => $idProyecto,
            'id_usuario'  => $acceso['yo'],
            'motivo'      => $motivo,
            'descripcion' => $descripcion !== '' ? $descripcion : null,
        ]);

        if (! $guardada) {
            return $volver->withInput()->with('error', 'No se pudo registrar la denuncia. Intentá de nuevo.');
        }

        return $volver->with('exito', 'Tu denuncia fue registrada. Un admin revisará el proyecto.');
    }

    /** GET admin/denuncias : vista propia del admin para revisar y eliminar proyectos denunciados */
    public function admin()
    {
        if (session()->get('tipo') !== 'admin') {
            return redirect()->to('/')->with('error', 'No tienes acceso como admin.');
        }

        return view('Denuncias/admin', [
            'proyectos'    => (new DenunciaModel())->proyectosDenunciados(),
            'minDenuncias' => DenunciaModel::MIN_DENUNCIAS_ELIMINAR,
        ]);
    }

    /** POST admin/denuncias/eliminar/{id} : elimina el proyecto solo si alcanzó el mínimo de denuncias */
    public function eliminarProyecto(int $idProyecto)
    {
        if (session()->get('tipo') !== 'admin') {
            return redirect()->to('/')->with('error', 'No tienes acceso como admin.');
        }

        $proyectoModel = new ProyectoModel();
        $proyecto      = $proyectoModel->find($idProyecto);

        if ($proyecto === null) {
            throw PageNotFoundException::forPageNotFound('No existe el proyecto solicitado.');
        }

        $totalDenuncias = (new DenunciaModel())->contarDeProyecto($idProyecto);
        $minimo         = DenunciaModel::MIN_DENUNCIAS_ELIMINAR;

        if ($totalDenuncias < $minimo) {
            return redirect()->to('admin/denuncias')
                ->with('error', "El proyecto «{$proyecto['titulo']}» tiene {$totalDenuncias} denuncia(s). Solo se puede eliminar al llegar a {$minimo} denuncias.");
        }

        $idCreador      = (int) ($proyecto['id_usuario'] ?? 0);
        $tituloProyecto = $proyecto['titulo'] ?? '';
        $idAdmin        = (int) session()->get('id');

        if (! $proyectoModel->eliminarConImagenes($idProyecto)) {
            return redirect()->to('admin/denuncias')
                ->with('error', 'No se pudo eliminar el proyecto. Intentá de nuevo.');
        }

        if ($idCreador > 0 && $idCreador !== $idAdmin) {
            (new MensajeModel())->insert([
                'id_emisor'   => $idAdmin,
                'id_receptor' => $idCreador,
                'texto'       => "Tu proyecto «{$tituloProyecto}» ha sido eliminado por infligir las normas de la comunidad ({$totalDenuncias} denuncias)",
            ]);
        }

        return redirect()->to('admin/denuncias')
            ->with('exito', "El proyecto «{$tituloProyecto}» fue eliminado por alcanzar {$totalDenuncias} denuncias.");
    }
}
