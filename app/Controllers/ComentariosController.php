<?php

namespace App\Controllers;

use App\Libraries\AccesoProyecto;
use App\Models\ComentarioModel;
use App\Models\ProyectoModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ComentariosController extends BaseController
{
    private const MAX_CARACTERES              = 250;
    private const MAX_COMENTARIOS_POR_USUARIO = 3;

    /** Lista de palabras prohibidas (en minúsculas) */
    private const PALABRAS_PROHIBIDAS = [
        'estafa',
        'fraude',
        'puto',
        'puta',
        'mierda',
        'pelotudo',
        'boludo',
        'idiota',
        'imbecil',
        'forro',
        // Agregá acá todas las palabras que quieras bloquear
    ];

    /** POST proyecto/{id}/comentar : solo donantes o equipo del proyecto */
    public function guardar(int $idProyecto)
    {
        $proyecto = $this->cargarProyecto($idProyecto);
        $acceso   = AccesoProyecto::de($proyecto);
        $volver   = redirect()->to('proyecto/' . $idProyecto . '#comentarios');

        if (! $acceso['puedeVer']) {
            throw PageNotFoundException::forPageNotFound('No existe el proyecto solicitado.');
        }

        if (! in_array($acceso['tipo'], ['usuario'], true)) {
            return $volver->with('error', 'Tu tipo de cuenta no puede comentar.');
        }

        // 1. Solo donantes o integrantes del equipo pueden comentar
        if (! $acceso['esEquipo'] && ! $acceso['esDonante']) {
            return $volver->with('error', 'Debes donar a este proyecto para poder comentar.');
        }

        $modelo = new ComentarioModel();

        // 2. Límite de cantidad de comentarios por usuario en este proyecto
        $cantidadActual = $modelo
            ->where('id_proyecto', $idProyecto)
            ->where('id_usuario', $acceso['yo'])
            ->countAllResults();

        if ($cantidadActual >= self::MAX_COMENTARIOS_POR_USUARIO) {
            return $volver->with('error', 'Alcanzaste el límite de ' . self::MAX_COMENTARIOS_POR_USUARIO . ' comentarios en este proyecto.');
        }

        // 3. Límite de caracteres
        $texto = trim((string) $this->request->getPost('texto'));

        if ($texto === '' || mb_strlen($texto) > self::MAX_CARACTERES) {
            return $volver->with('error', 'El comentario debe tener entre 1 y ' . self::MAX_CARACTERES . ' caracteres.');
        }

        // 4. Filtro de palabras prohibidas (busca palabras completas sin importar mayúsculas/tildes básicas)
        if ($this->contienePalabrasProhibidas($texto)) {
            return $volver->with('error', 'Tu comentario contiene palabras no permitidas.');
        }

        $modelo->insert([
            'id_proyecto' => $idProyecto,
            'id_usuario'  => $acceso['yo'],
            'texto'       => $texto,
        ]);

        return $volver->with('exito', 'Comentario publicado.');
    }

    /** POST usuario/comentarios/{id}/eliminar : solo el equipo del proyecto */
    public function eliminar(int $idComentario)
    {
        $modelo     = new ComentarioModel();
        $comentario = $modelo->find($idComentario);

        if ($comentario === null) {
            throw PageNotFoundException::forPageNotFound('No existe el comentario.');
        }

        $idProyecto = (int) $comentario['id_proyecto'];
        $acceso     = AccesoProyecto::de($this->cargarProyecto($idProyecto));
        $volver     = redirect()->to('proyecto/' . $idProyecto . '#comentarios');

        if (! $acceso['esEquipo']) {
            return $volver->with('error', 'Solo el equipo del proyecto puede eliminar comentarios.');
        }

        $modelo->delete($idComentario);

        return $volver->with('exito', 'Comentario eliminado.');
    }

    private function contienePalabrasProhibidas(string $texto): bool
    {
        $textoNormalizado = mb_strtolower($texto, 'UTF-8');

        foreach (self::PALABRAS_PROHIBIDAS as $palabra) {
            $patron = '/\b' . preg_quote(mb_strtolower($palabra, 'UTF-8'), '/') . '\b/u';
            if (preg_match($patron, $textoNormalizado) === 1) {
                return true;
            }
        }

        return false;
    }

    private function cargarProyecto(int $id): array
    {
        $proyecto = (new ProyectoModel())->find($id);

        if ($proyecto === null) {
            throw PageNotFoundException::forPageNotFound('No existe el proyecto solicitado.');
        }

        return $proyecto;
    }
}
