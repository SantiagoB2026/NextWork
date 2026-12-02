<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- RUTA RAÍZ Y PÚBLICAS ---
$routes->get('/', 'Home::index');
$routes->get('logout', 'Auth::logout');
$routes->get('search/results', 'Buscar::index');

// --- ETIQUETAS (públicas): listado general y filtro de proyectos por etiqueta ---
$routes->get('etiquetas', 'EtiquetasController::index');
$routes->get('etiqueta/(:segment)', 'EtiquetasController::ver/$1');

// --- PÁGINAS INFORMATIVAS DEL FOOTER (públicas) ---
$routes->get('acerca-de-nosotros', 'Paginas::acerca');
$routes->get('confianza-y-seguridad', 'Paginas::confianza');
$routes->get('politica-de-privacidad', 'Paginas::privacidad');
$routes->get('terminos-de-uso', 'Paginas::terminos');
$routes->get('recursos-de-marca', 'Paginas::marca');

// --- PÁGINA DE UN PROYECTO (pública: cada rol ve su versión) ---
$routes->get('proyecto/(:num)', 'ProyectosController::ver/$1');
$routes->post('proyecto/(:num)/comentar', 'ComentariosController::guardar/$1', ['filter' => 'auth']);
$routes->post('proyecto/(:num)/calificar', 'CalificacionesController::guardar/$1', ['filter' => 'auth']);
$routes->post('proyecto/(:num)/denunciar', 'DenunciasController::denunciar/$1', ['filter' => 'auth']);

// --- MENSAJES: chat 1 a 1 entre desarrolladores, y entre desarrolladores e inversionistas ---
$routes->get('mensajes', 'ChatController::index', ['filter' => 'auth']);
$routes->get('mensajes/(:num)', 'ChatController::conversacion/$1', ['filter' => 'auth']);
$routes->post('mensajes/(:num)/enviar', 'ChatController::enviar/$1', ['filter' => 'auth']);
$routes->get('mensajes/(:num)/nuevos', 'ChatController::nuevos/$1', ['filter' => 'auth']);

// --- RUTAS DE INVITADOS (Solo si NO estás logueado) ---
$routes->get('login', 'Auth::login', ['filter' => 'redirectIfAuth']);
$routes->post('login', 'Auth::processLogin');
$routes->get('register', 'Auth::register', ['filter' => 'redirectIfAuth']);
$routes->post('register', 'Auth::processRegister'); 

// --- RUTAS DE USUARIO LOGUEADO (Proyectos y Donaciones) ---
$routes->group('perfil', ['filter' => 'auth'], function($routes) {
        //PERFIL
        $routes->get('/', 'Perfil::index');
        $routes->get('(:num)', 'Perfil::index/$1');
});
$routes->group('usuario', ['filter' => 'auth'], function($routes) {
    // Proyectos
    $routes->get('proyectos', 'ProyectosController::mios');
    $routes->get('proyectos/nuevo', 'ProyectosController::nuevo');
    $routes->post('proyectos/guardar', 'ProyectosController::guardar');
    $routes->post('proyectos/(:num)/eliminar', 'ProyectosController::eliminar/$1');

    // Colaboradores e invitaciones
    $routes->post('proyectos/(:num)/invitar', 'ColaboradoresController::invitar/$1');
    $routes->post('invitaciones/(:num)/aceptar', 'ColaboradoresController::aceptar/$1');
    $routes->post('invitaciones/(:num)/rechazar', 'ColaboradoresController::rechazar/$1');

    // Imágenes y moderación de comentarios
    $routes->post('proyectos/(:num)/imagenes', 'ImagenesController::subir/$1');
    $routes->post('imagenes/(:num)/eliminar', 'ImagenesController::eliminar/$1');
    $routes->post('comentarios/(:num)/eliminar', 'ComentariosController::eliminar/$1');

    // Donaciones / Inversiones
    $routes->get('donaciones', 'DonacionesController::mias');
    $routes->get('proyectos/(:num)/donar', 'DonacionesController::formulario/$1');
    $routes->post('proyectos/(:num)/donar', 'DonacionesController::guardar/$1');
});
// --- RESTRICCIÓN: SOLO ADMINISTRADORES ---
$routes->group('Administrador', ['filter' => 'auth'], static function ($routes) {
    $routes->get('/', 'Usuario::home');
    $routes->get('nuevo', 'Usuarios::nuevo');
    $routes->post('guardar', 'Usuarios::guardar');
    $routes->get('editar/(:num)', 'Administrador::editar/$1');
    $routes->post('actualizar/(:num)', 'Administrador::actualizar/$1');
    $routes->post('eliminar/(:num)', 'Administrador::eliminar/$1');

    // Gestión de etiquetas (AuthFilter exige tipo 'admin' bajo /Administrador)
    $routes->get('etiquetas', 'EtiquetasController::admin');
    $routes->post('etiquetas/guardar', 'EtiquetasController::guardar');
    $routes->post('etiquetas/eliminar/(:num)', 'EtiquetasController::eliminar/$1');

    // Gestión de denuncias sobre proyectos
    $routes->get('denuncias', 'DenunciasController::admin');
    $routes->post('denuncias/eliminar/(:num)', 'DenunciasController::eliminarProyecto/$1');
});

$routes->post('perfil/subirFoto', 'Perfil::subirFoto');
$routes->post('perfil/editar', 'Perfil::editar', ['filter' => 'auth']);

// Ruta de pagos (SDK de Mercado Pago)
$routes->group('pagos', ['filter' => 'auth'], static function ($routes) {
 $routes->post('iniciar/(:num)', 'DonacionesPagos::iniciar/$1'); // crea el pedido y la preferencia
 $routes->get('exito', 'DonacionesPagos::exito'); // vuelve de Mercado Pago
 $routes->get('fallo', 'DonacionesPagos::fallo');
 $routes->get('pendiente', 'DonacionesPagos::pendiente');
 $routes->get('estado/(:num)', 'DonacionesPagos::estado/$1'); // consulta AJAX al estado del pago en MP
});
$routes->post('pagos/webhook', 'DonacionesPagos::webhook');

