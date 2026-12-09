<?php

namespace App\Controllers;

use App\Models\ColaboradorModel;
use App\Models\ProyectoModel;
use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ColaboradoresController extends BaseController
{
    /** POST desarrollador/proyectos/{id}/invitar : el creador invita a otro desarrollador por alias */
    public function invitar(int $idProyecto)
    {
        $yo       = (int) session()->get('id');
        $proyecto = (new ProyectoModel())->find($idProyecto);

        if ($proyecto === null) {
            throw PageNotFoundException::forPageNotFound('No existe el proyecto solicitado.');
        }

        $volver = redirect()->to('proyecto/' . $idProyecto);

        if ((int) ($proyecto['id_usuario'] ?? 0) !== $yo) {
            return $volver->with('error', 'Solo el creador del proyecto puede invitar colaboradores.');
        }

        $alias = ltrim(trim((string) $this->request->getPost('alias')), '@');

        if ($alias === '') {
            return $volver->with('error', 'Escribe el alias del usuario que quieres invitar.');
        }

        $invitado = (new UserModel())->where('alias', $alias)->first();

        if ($invitado === null || ($invitado['tipo'] ?? null) !== 'usuario') {
            return $volver->with('error', 'No existe un usuario con ese alias.');
        }

        $idInvitado = (int) $invitado['id_usuario'];

        if ($idInvitado === $yo) {
            return $volver->with('error', 'Ya eres el creador de este proyecto.');
        }

        $colaboradores = new ColaboradorModel();

        if ($colaboradores->existe($idProyecto, $idInvitado) !== null) {
            return $volver->with('error', 'Ese usuario ya fue invitado o ya forma parte del equipo.');
        }

        $colaboradores->invitar($idProyecto, $idInvitado);

        return $volver->with('exito', 'Invitación enviada a @' . $invitado['alias'] . '.');
    }
        /** GET usuario/proyectos/{id}/buscar-usuarios?q=... : devuelve JSON con usuarios similares */
        /** GET usuario/proyectos/{id}/buscar-usuarios?q=... : devuelve JSON con usuarios similares */
    public function buscarUsuarios(int $idProyecto)
    {
        $yo       = (int) session()->get('id');
        $proyecto = (new ProyectoModel())->find($idProyecto);

        if ($proyecto === null || (int) ($proyecto['id_usuario'] ?? 0) !== $yo) {
            return $this->response->setStatusCode(403)->setJSON([]);
        }

        $q = ltrim(trim((string) $this->request->getGet('q')), '@');
        if (mb_strlen($q) < 1) {
            return $this->response->setJSON([]);
        }

        $colaboradores = new ColaboradorModel();
        $equipoIds     = array_column($colaboradores->equipo($idProyecto), 'id_usuario');
        $pendientesIds = array_column($colaboradores->invitadosPendientes($idProyecto), 'id_usuario');
        $excluirIds    = array_values(array_filter(array_unique(
            array_merge([$yo], array_map('intval', $equipoIds), array_map('intval', $pendientesIds))
        )));

        $db      = \Config\Database::connect();
        $builder = $db->table('Usuario')
            ->where('tipo', 'usuario');

        if (! empty($excluirIds)) {
            $builder->whereNotIn('id_usuario', $excluirIds);
        }

        $usuarios = $builder
            ->groupStart()
                ->like('alias', $q, 'both')
                ->orLike('nombre', $q, 'both')
                ->orLike('apellido', $q, 'both')
            ->groupEnd()
            ->limit(6)
            ->get()
            ->getResultArray();

        $resultados = array_map(static function ($u) {
            $tieneFoto = ! empty($u['foto_perfil']) && is_file(FCPATH . 'uploads/perfiles/' . $u['foto_perfil']);

            return [
                'id'     => (int) $u['id_usuario'],
                'alias'  => $u['alias'] ?? '',
                'nombre' => trim(($u['nombre'] ?? '') . ' ' . ($u['apellido'] ?? '')),
                'foto'   => $tieneFoto ? base_url('uploads/perfiles/' . $u['foto_perfil']) : null,
            ];
        }, $usuarios);

        return $this->response->setJSON($resultados);
    }


    /** POST desarrollador/invitaciones/{id_proyecto}/aceptar */
    public function aceptar(int $idProyecto)
    {
        return $this->responder($idProyecto, true);
    }

    /** POST desarrollador/invitaciones/{id_proyecto}/rechazar */
    public function rechazar(int $idProyecto)
    {
        return $this->responder($idProyecto, false);
    }

    private function responder(int $idProyecto, bool $aceptar)
    {
        $yo            = (int) session()->get('id');
        $colaboradores = new ColaboradorModel();
        $invitacion    = $colaboradores->existe($idProyecto, $yo);

        if ($invitacion === null || $invitacion['estado'] !== 'pendiente') {
            return redirect()->to('usuario/proyectos')->with('error', 'No tienes una invitación pendiente para ese proyecto.');
        }

        $colaboradores->responder($idProyecto, $yo, $aceptar);

        if ($aceptar) {
            return redirect()->to('proyecto/' . $idProyecto)->with('exito', '¡Ahora eres parte del equipo de este proyecto!');
        }

        return redirect()->to('usuario/proyectos')->with('exito', 'Invitación rechazada.');
    }
}
