<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

/** Foto de perfil y banner: se validan, se guardan y se recortan siempre al mismo tamaño */
class ImagenesPerfil
{
    public const FOTO_ANCHO   = 400;
    public const FOTO_ALTO    = 400;
    public const BANNER_ANCHO = 1600; // misma proporción (16:3) que el banner del perfil: 1120 x 210 px
    public const BANNER_ALTO  = 300;
    public const MAX_BYTES    = 4194304; // 4 MB

    private const TIPOS = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    /**
     * Guarda la imagen en public/uploads/{carpeta} recortada (centrada) a $ancho x $alto.
     * Devuelve el nombre del archivo, o lanza RuntimeException con un mensaje para mostrar al usuario.
     */
    public static function guardar(UploadedFile $archivo, string $carpeta, int $ancho, int $alto): string
    {
        if (! $archivo->isValid()) {
            throw new \RuntimeException('No se pudo subir la imagen. Inténtalo de nuevo.');
        }

        if ($archivo->getSize() > self::MAX_BYTES) {
            throw new \RuntimeException('La imagen pesa más de 4 MB.');
        }

        // Se comprueba el contenido real del archivo, no solo la extensión
        $mime = $archivo->getMimeType();
        $info = @getimagesize($archivo->getTempName());

        if (! isset(self::TIPOS[$mime]) || $info === false) {
            throw new \RuntimeException('El archivo debe ser una imagen JPG, PNG o WebP.');
        }

        if ($info[0] * $info[1] > 40000000) {
            throw new \RuntimeException('La imagen es demasiado grande (máximo 40 megapíxeles).');
        }

        $destino = FCPATH . 'uploads/' . $carpeta;
        if (! is_dir($destino)) {
            mkdir($destino, 0755, true);
        }

        $nombre = bin2hex(random_bytes(12)) . '.' . self::TIPOS[$mime];

        try {
            $archivo->move($destino, $nombre);
        } catch (\Throwable $e) {
            throw new \RuntimeException('No se pudo guardar la imagen.');
        }

        // Recorte al tamaño fijo. Si GD no está disponible se conserva el original y el CSS la ajusta igual
        try {
            \Config\Services::image()
                ->withFile($destino . '/' . $nombre)
                ->fit($ancho, $alto, 'center')
                ->save($destino . '/' . $nombre, 85);
        } catch (\Throwable $e) {
            log_message('warning', 'No se pudo recortar la imagen de perfil: ' . $e->getMessage());
        }

        return $nombre;
    }

    public static function borrar(string $carpeta, ?string $archivo): void
    {
        if (! empty($archivo)) {
            @unlink(FCPATH . 'uploads/' . $carpeta . '/' . basename($archivo));
        }
    }
}
