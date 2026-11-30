<?= view('templates/header') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/paginas.css') ?>">

<main class="pg-page">
    <aside class="pg-nav">
        <h2 class="pg-nav__titulo">Acerca de nosotros</h2>
        <nav aria-label="Páginas informativas">
            <ul>
                <?php foreach ($paginas as $clave => $p): ?>
                    <li>
                        <a href="<?= site_url($p['url']) ?>"<?= $clave === $actual ? ' class="activo" aria-current="page"' : '' ?>>
                            <?= esc($p['titulo']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>
    </aside>

    <article class="pg-contenido">
        <h1><?= esc($titulo) ?></h1>
        <?php if (! empty($mostrarFecha)): ?>
            <p class="pg-actualizado">Última actualización: <?= esc($sitio->actualizado) ?></p>
        <?php endif; ?>

        <?= $this->renderSection('contenido') ?>
    </article>
</main>

<?= view('templates/footer') ?>
