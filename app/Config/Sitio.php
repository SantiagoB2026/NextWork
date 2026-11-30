<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

/**
 * Datos de la plataforma que aparecen en las páginas del footer
 * (Acerca de nosotros, Confianza y seguridad, Privacidad, Términos y Recursos de marca).
 * Cámbialos aquí y se actualizan en todas las páginas.
 */
class Sitio extends BaseConfig
{
    public string $nombre        = 'Nextwork';
    public string $razonSocial   = 'Nextwork, PBC';
    public string $emailContacto = 'contacto@tu-dominio.com'; // <-- CAMBIA ESTO por tu correo real
    public string $pais          = '[tu país]';               // <-- CAMBIA ESTO (se usa en los Términos)
    public string $youtube       = 'https://youtube.com/@nextwork-pbc26';
    public string $actualizado   = '24 de noviembre de 2026';
}
