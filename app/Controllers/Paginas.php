<?php

namespace App\Controllers;

/** Páginas informativas del footer */
class Paginas extends BaseController
{
    private const PAGINAS = [
        'acerca'     => ['titulo' => 'Acerca de nosotros',    'url' => 'acerca-de-nosotros'],
        'confianza'  => ['titulo' => 'Confianza y seguridad', 'url' => 'confianza-y-seguridad'],
        'privacidad' => ['titulo' => 'Política de privacidad', 'url' => 'politica-de-privacidad'],
        'terminos'   => ['titulo' => 'Términos de uso',        'url' => 'terminos-de-uso'],
        'marca'      => ['titulo' => 'Recursos de marca',      'url' => 'recursos-de-marca'],
    ];

    public function acerca(): string
    {
        return $this->mostrar('acerca');
    }

    public function confianza(): string
    {
        return $this->mostrar('confianza');
    }

    public function privacidad(): string
    {
        return $this->mostrar('privacidad', true);
    }

    public function terminos(): string
    {
        return $this->mostrar('terminos', true);
    }

    public function marca(): string
    {
        return $this->mostrar('marca');
    }

    private function mostrar(string $clave, bool $mostrarFecha = false): string
    {
        return view('Paginas/' . $clave, [
            'paginas'      => self::PAGINAS,
            'actual'       => $clave,
            'titulo'       => self::PAGINAS[$clave]['titulo'],
            'sitio'        => config('Sitio'),
            'mostrarFecha' => $mostrarFecha,
        ]);
    }
}
