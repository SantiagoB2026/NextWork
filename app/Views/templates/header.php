<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido a Nextwork</title>
    <!-- CORREGIDO: Ruta del Favicon absoluta -->
    <link type="image/png" href="<?= base_url('assets/img/Logo_Nextwork.png') ?>" rel="icon">
    
    <!-- Importación de tipografía -->
    <link href="https://googleapis.com" rel="stylesheet">
   
    <!-- CORREGIDO: Todos los estilos locales ahora usan base_url() y nunca se romperán -->
    <link rel="stylesheet" href="<?= base_url('assets/css/todo.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/register.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/login.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/perfil.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/proyectos.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/comunidad.css') ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@6.0.0-alpha.1/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
</head>
<body>

<!-- 1. HEADER SEPARADO -->
<!-- Línea decorativa verde superior fija en el diseño -->
<div class="top-line"></div>

<header class="main-header">
    <div class="header-container">
        <!-- Contenedor del Logo -->
        <div class="brand-logo">
           <a href="<?= base_url('/') ?>">
                <!-- CORREGIDO: Imagen del logo con ruta absoluta -->
                <img src="<?= base_url('assets/img/logoverdecompleto.png') ?>" alt="Logo Nextwork">
            </a>
        </div>
       
        <!-- Formulario de Búsqueda dinámico -->
        <form action="<?= site_url('search/results') ?>" method="GET" class="search-container">
            <input type="text" name="query" class="search-input" placeholder="Search" autocomplete="off" aria-label="Buscar">
            <button type="submit" class="search-button" aria-label="Buscar"></button>
        </form>

        <!-- Grupo de Botones / Control de sesión PHP -->
<div class="button-group">
    <?php if (session()->get('isLoggedIn')): ?>
        <?php if (session()->get('tipo') === 'admin'): ?>
            <?php $denunciasListas = (new \App\Models\DenunciaModel())->contarProyectosListosParaEliminar(); ?>
            <a href="<?= site_url('admin/denuncias') ?>" class="btn btn-login">
                Denuncias<?php if ($denunciasListas > 0): ?> <span class="np-badge"><?= $denunciasListas ?></span><?php endif; ?>
            </a>
            <a href="<?= site_url('admin/etiquetas') ?>" class="btn btn-login">Etiquetas</a>
        <?php endif; ?>
    <?php else: ?>
        <!-- Elementos por si no ha iniciado sesión, alineados al diseño -->
        <a href="<?= site_url('register') ?>" class="btn btn-register">Registrarse</a>
        <a href="<?= site_url('login') ?>" class="btn btn-login">Iniciar sesión</a>
    <?php endif; ?>
</div>


        <!-- EL AVATAR AHORA ES INTELIGENTE -->
<!-- EL AVATAR CON MENÚ DESPLEGABLE -->
        <?php if (session()->get('isLoggedIn')): ?>
            <?php 
                $sessionFoto = session()->get('foto_perfil'); 
                $tieneFoto = (!empty($sessionFoto) && file_exists(FCPATH . 'uploads/perfiles/' . $sessionFoto));
                $userId = (int) session()->get('id');

                $invPendientes = (session()->get('tipo') !== 'admin') 
                    ? (new \App\Models\ColaboradorModel())->contarPendientes($userId) 
                    : 0;

                // Usa directamente el método que ya creaste en MensajeModel
                $mensajesSinLeer = (new \App\Models\MensajeModel())->noLeidos($userId);
            ?>
            <div class="nw-avatar-dropdown">
                <button type="button" class="nw-avatar-btn" onclick="toggleNwMenu(event)" aria-label="Menú de usuario">
                    <div class="avatar-img" id="ewAvatar" style="width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden; background-size: cover; background-position: center; border: 1px solid #e8e8e8; <?= ($tieneFoto) ? "background-image: url('" . base_url('uploads/perfiles/' . $sessionFoto) . "'); color: transparent;" : 'background-color: #f0f0f0;' ?>">
                        <?php if (!$tieneFoto): ?>
                            <svg xmlns="http://w3.org" viewBox="0 0 24 24" fill="#999999" style="width: 22px; height: 22px;">
                                <path d="M12 12c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm0 2c-2.67 0-8 1.34-8 4v2h16v-2c0-2.66-5.33-4-8-4z"/>
                            </svg>
                        <?php endif; ?>
                    </div>

                    <!-- Redondel rojo sobre el avatar -->
                    <?php if ($mensajesSinLeer > 0): ?>
                        <span class="nw-red-dot-avatar" title="Tienes <?= $mensajesSinLeer ?> mensaje(s) nuevo(s)"></span>
                    <?php endif; ?>
                </button>

                <!-- Ventanita con opciones -->
                <div id="nwUserMenu" class="nw-dropdown-menu">
                    <a href="<?= site_url('perfil') ?>" class="nw-dropdown-item">
                        Mi perfil
                    </a>
                    <div class="nw-dropdown-divider"></div>
                    <a href="<?= site_url('usuario/proyectos') ?>" class="nw-dropdown-item">
                        <span>Ver proyectos</span>
                        <?php if ($invPendientes > 0): ?>
                            <span class="np-badge"><?= $invPendientes ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?= site_url('usuario/donaciones') ?>" class="nw-dropdown-item">
                        Ver inversiones
                    </a>
                    <a href="<?= site_url('mensajes') ?>" class="nw-dropdown-item">
                        <span>Ver mensajes</span>
                        <!-- Redondel rojo al lado de Ver mensajes -->
                        <?php if ($mensajesSinLeer > 0): ?>
                            <span class="nw-red-dot-item"></span>
                        <?php endif; ?>
                    </a>
                    <div class="nw-dropdown-divider"></div>
                    <a href="<?= site_url('logout') ?>" class="nw-dropdown-item nw-logout">
                        Cerrar Sesión
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>


<!-- Estilos y Script del menú desplegable -->
<style>
    .nw-avatar-dropdown {
        position: relative;
        display: inline-block;
    }

    .nw-avatar-btn {
        background: transparent;
        border: none;
        padding: 0;
        cursor: pointer;
        border-radius: 50%;
        display: flex;
        align-items: center;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .nw-avatar-btn:hover {
        box-shadow: 0 0 0 2px #00b359; /* Verde Nextwork al pasar el mouse */
    }

    .nw-dropdown-menu {
        display: none;
        position: absolute;
        right: 0;
        top: 50px;
        background-color: #ffffff;
        min-width: 210px;
        border: 1px solid #e8e8e8;
        border-radius: 8px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        padding: 6px 0;
        z-index: 1050;
    }

    .nw-dropdown-menu.show {
        display: block;
    }

    .nw-dropdown-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 16px;
        font-size: 14px;
        color: #333333;
        text-decoration: none;
        transition: background-color 0.15s, color 0.15s;
    }

    .nw-dropdown-item:hover {
        background-color: #f7f9f8;
        color: #00b359;
    }

    .nw-dropdown-divider {
        height: 1px;
        background-color: #eeeeee;
        margin: 6px 0;
    }

    .nw-dropdown-item.nw-logout:hover {
        background-color: #fff5f5;
        color: #d93025;
    }

    .nw-avatar-btn {
    position: relative;
}

.nw-red-dot-avatar {
    position: absolute;
    top: 0;
    right: 0;
    width: 11px;
    height: 11px;
    background-color: #ef4444;
    border: 2px solid #ffffff;
    border-radius: 50%;
}

.nw-red-dot-item {
    width: 9px;
    height: 9px;
    background-color: #ef4444;
    border-radius: 50%;
    display: inline-block;
}

</style>

<script>
    function toggleNwMenu(event) {
        event.stopPropagation();
        document.getElementById('nwUserMenu').classList.toggle('show');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.querySelector('.nw-avatar-dropdown');
        const menu = document.getElementById('nwUserMenu');
        if (dropdown && menu && !dropdown.contains(event.target)) {
            menu.classList.remove('show');
        }
    });
</script>

    </div>

<?php
    // Etiquetas del menú (se leen de la base de datos) y etiqueta activa según la URL
    $etiquetasNav = model(\App\Models\EtiquetaModel::class)->orderBy('nombre')->findAll(10);
    $uriActual    = service('request')->getUri();
    $slugActual   = $uriActual->getSegment(1) === 'etiqueta' ? $uriActual->getSegment(2) : null;
?>
    <!-- Menú inferior de Etiquetas: cada una filtra los proyectos -->
    <nav class="nav-tags-container">
        <ul class="nav-tags">
            <?php foreach ($etiquetasNav as $et): ?>
                <li>
                    <a href="<?= site_url('etiqueta/' . $et['slug']) ?>"<?= $slugActual === $et['slug'] ? ' class="active"' : '' ?>>
                        <?= esc($et['nombre']) ?>
                    </a>
                </li>
            <?php endforeach; ?>
            <li class="divider">|</li>
            <li><a href="<?= site_url('etiquetas') ?>" class="discover-link">Descubrir</a></li>
        </ul>
    </nav>
    <style>.nav-tags a.active { font-weight: 700; text-decoration: underline; }</style>
</header>
