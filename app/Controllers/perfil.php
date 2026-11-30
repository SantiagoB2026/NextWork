<?php
namespace App\Controllers;

use App\Libraries\ImagenesPerfil;
use App\Models\DonacionModel;
use App\Models\ProyectoModel;
use App\Models\UserModel;

class Perfil extends BaseController
{
    public function index($id_perfil_visitado = null)
    {
        $session = session();
        $db = \Config\Database::connect();
        
        if ($id_perfil_visitado === null) {
            $id_perfil_visitado = $session->get('id');
        }
        $id_perfil_visitado = (int) $id_perfil_visitado;

        $usuarioDb = $db->table('Usuario')
                        ->where('id_usuario', $id_perfil_visitado)
                        ->get()
                        ->getRowArray();

        if (!$usuarioDb) {
            $usuarioDb = [
                'alias'       => 'Sin Alias',
                'nombre'      => $session->get('name') ?? 'Usuario',
                'apellido'    => '',
                'foto_perfil' => null // Plan B por si no encuentra el usuario
            ];
        }

        $esPropio     = ((int) $session->get('id') === $id_perfil_visitado);
        $tipoVisitado = $usuarioDb['tipo'] ?? null; // el tipo de la cuenta del perfil, no el de quien lo mira

        $proyectoModel   = new ProyectoModel();
        $donaciones      = new DonacionModel();
        $proyectos       = [];
        $stats           = [];
        $limiteAlcanzado = false;

        if ($tipoVisitado === 'desarrollador') {
            // Proyectos creados (quien no es el dueño no ve los que ya llegaron a su meta)
            $proyectos = $proyectoModel->conProgreso(
                $proyectoModel->conEtiquetas($proyectoModel->delCreador($id_perfil_visitado, $esPropio))
            );
            $stats = [
                'publicados' => count($proyectos),
                'fondos'     => $donaciones->totalRecaudadoPor($id_perfil_visitado),
            ];
            $limiteAlcanzado = $esPropio && $proyectoModel->alcanzoLimite($id_perfil_visitado);
        } elseif ($tipoVisitado === 'inversionista' && $esPropio) {
            // Proyectos en los que invirtió (solo lo ve el propio inversionista)
            $aportes = $donaciones->resumenDeUsuario($id_perfil_visitado);
            $mapa    = array_column($aportes, 'mi_aporte', 'id_proyecto');

            $proyectos = $proyectoModel->conProgreso(
                $proyectoModel->conEtiquetas($proyectoModel->porIds(array_keys($mapa)))
            );
            foreach ($proyectos as &$proyecto) {
                $proyecto['mi_aporte'] = (float) ($mapa[$proyecto['id_proyecto']] ?? 0);
            }
            unset($proyecto);

            $stats = [
                'invertidos' => count($aportes),
                'donado'     => array_sum($mapa),
            ];
        }

        $data = [
            'id_usuario_logueado' => $session->get('id'),
            'id_cuenta_visitada'  => $id_perfil_visitado,
            'es_el_propio_perfil' => $esPropio,

            'alias'               => $usuarioDb['alias'] ?? 'Sin Alias',
            'nombre'              => $usuarioDb['nombre'] ?? '',
            'apellido'            => $usuarioDb['apellido'] ?? '',
            'email'               => $session->get('email'),
            'tipo'                => $tipoVisitado,
            'foto_perfil'         => $usuarioDb['foto_perfil'] ?? null,
            'banner'              => $usuarioDb['banner'] ?? null,
            'descripcion'         => $usuarioDb['descripcion'] ?? null,
            'proyectos'           => $proyectos,
            'stats'               => $stats,
            'puede_crear'         => $esPropio && $tipoVisitado === 'desarrollador' && ! $limiteAlcanzado,
            'limite_alcanzado'    => $limiteAlcanzado,
            'max_proyectos'       => ProyectoModel::MAX_POR_DESARROLLADOR,
        ];

        return view('perfil/mi_cuenta_view', $data);
    }

    public function subirFoto()
    {
        $session = session();
        $id_usuario = $session->get('id');

        if (!$id_usuario) {
            return redirect()->to(base_url('login'));
        }

        // Validación del archivo (máximo 2MB, solo imágenes)
        $validacion = $this->validate([
            'foto' => [
                'uploaded[foto]',
                'mime_in[foto,image/jpg,image/jpeg,image/png,image/webp]',
                'max_size[foto,4092]',
            ]
        ]);

        if (!$validacion) {
            return redirect()->back()->with('error', 'Archivo no válido. Asegúrate de que sea una imagen de menos de 2MB.');
        }

        $file = $this->request->getFile('foto');

        if ($file->isValid() && !$file->hasMoved()) {
            // Genera un nombre aleatorio seguro para la imagen
            $nuevoNombre = $file->getRandomName();
            
            // Movemos el archivo a la carpeta pública 'public/uploads/perfiles/'
            $file->move(FCPATH . 'uploads/perfiles/', $nuevoNombre);

            // Actualizamos la base de datos
            $db = \Config\Database::connect();
            $db->table('Usuario')
               ->where('id_usuario', $id_usuario)
               ->update(['foto_perfil' => $nuevoNombre]);

            return redirect()->back()->with('mensaje', 'Foto de perfil actualizada correctamente.');
        }

        return redirect()->back()->with('error', 'Error al subir el archivo.');
    }

    /** POST perfil/editar : cambia alias, descripción, foto de perfil y banner desde la ventana emergente */
    public function editar()
    {
        $session   = session();
        $idUsuario = (int) $session->get('id');

        if (! $idUsuario) {
            return redirect()->to(base_url('login'));
        }

        $volver = redirect()->to(base_url('perfil'));
        $alias  = trim((string) $this->request->getPost('alias'));

        // Mismas reglas que el registro, pero con el límite real de la columna (15 caracteres)
        $validacion = \Config\Services::validation();
        $validacion->setRules(['alias' => 'required|alpha_numeric_space|min_length[3]|max_length[15]']);

        if (! $validacion->run(['alias' => $alias])) {
            return $volver->withInput()->with('error_editar', 'El alias debe tener entre 3 y 15 caracteres (letras sin tildes, números y espacios).');
        }

        $repetido = (new UserModel())->where('alias', $alias)->where('id_usuario !=', $idUsuario)->first();
        if ($repetido !== null) {
            return $volver->withInput()->with('error_editar', 'Ese alias ya está en uso. Elige otro.');
        }

        // Descripción del perfil (opcional, hasta 500 caracteres; si queda vacía vuelve el texto por defecto)
        $descripcion = str_replace("\r\n", "\n", trim((string) $this->request->getPost('descripcion')));
        $descripcion = preg_replace('/\R{3,}/u', "\n\n", $descripcion); // máximo una línea en blanco seguida

        if (mb_strlen($descripcion) > 500) {
            return $volver->withInput()->with('error_editar', 'La descripción no puede superar los 500 caracteres.');
        }

        $db     = \Config\Database::connect();
        $actual = $db->table('Usuario')->where('id_usuario', $idUsuario)->get()->getRowArray();

        if (! $actual) {
            return $volver->with('error', 'No se encontró tu cuenta.');
        }

        // Imágenes (opcionales): se procesan antes de tocar la base de datos
        $foto   = $this->request->getFile('foto');
        $banner = $this->request->getFile('banner');
        $nuevaFoto = $nuevoBanner = null;

        try {
            if ($foto !== null && $foto->getError() !== UPLOAD_ERR_NO_FILE) {
                $nuevaFoto = ImagenesPerfil::guardar($foto, 'perfiles', ImagenesPerfil::FOTO_ANCHO, ImagenesPerfil::FOTO_ALTO);
            }
            if ($banner !== null && $banner->getError() !== UPLOAD_ERR_NO_FILE) {
                $nuevoBanner = ImagenesPerfil::guardar($banner, 'banners', ImagenesPerfil::BANNER_ANCHO, ImagenesPerfil::BANNER_ALTO);
            }
        } catch (\RuntimeException $e) {
            // Si una de las dos falla, no se guarda nada
            ImagenesPerfil::borrar('perfiles', $nuevaFoto);
            ImagenesPerfil::borrar('banners', $nuevoBanner);

            return $volver->withInput()->with('error_editar', $e->getMessage());
        }

        $cambios = [
            'alias'       => $alias,
            'descripcion' => $descripcion !== '' ? $descripcion : null,
            'updated_at'  => date('Y-m-d H:i:s'),
        ];
        if ($nuevaFoto !== null) {
            $cambios['foto_perfil'] = $nuevaFoto;
        }
        if ($nuevoBanner !== null) {
            $cambios['banner'] = $nuevoBanner;
        }

        $db->transStart();
        $db->table('Usuario')->where('id_usuario', $idUsuario)->update($cambios);

        // El nombre del autor se guarda como texto en cada proyecto: se actualiza para que no quede el alias viejo
        if ($alias !== $actual['alias']) {
            $db->table('Proyectos')->where('id_usuario', $idUsuario)->update(['autor' => $alias]);
        }
        $db->transComplete();

        if (! $db->transStatus()) {
            ImagenesPerfil::borrar('perfiles', $nuevaFoto);
            ImagenesPerfil::borrar('banners', $nuevoBanner);

            return $volver->withInput()->with('error_editar', 'No se pudieron guardar los cambios. Inténtalo de nuevo.');
        }

        // Ya guardado: se borran los archivos anteriores que se reemplazaron
        if ($nuevaFoto !== null) {
            ImagenesPerfil::borrar('perfiles', $actual['foto_perfil'] ?? null);
        }
        if ($nuevoBanner !== null) {
            ImagenesPerfil::borrar('banners', $actual['banner'] ?? null);
        }

        // La sesión también se actualiza (el avatar del header sale de ahí)
        $session->set(['alias' => $alias]);
        if ($nuevaFoto !== null) {
            $session->set(['foto_perfil' => $nuevaFoto]);
        }

        return $volver->with('mensaje', 'Perfil actualizado correctamente.');
    }
}
