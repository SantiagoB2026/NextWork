<?= view('templates/header') ?>
<?php helper('proyectos'); ?>

<main class="np-page np-page--angosta">
    <div class="np-panel">
        <?php if (($donacion['estado'] ?? '') === 'approved'): ?>
            <h1 class="np-detalle__titulo">¡Donación aprobada!</h1>
            <p>Tu aporte #<?= esc($donacion['id_donacion']) ?> ya se acreditó correctamente.</p>
        <?php elseif (in_array($donacion['estado'] ?? '', ['pending', 'in_process'], true)): ?>
            <h1 class="np-detalle__titulo">Pago pendiente</h1>
            <p>Te avisamos cuando Mercado Pago acredite tu aporte.</p>
        <?php else: ?>
            <h1 class="np-detalle__titulo">El pago no se aprobó</h1>
            <p>Podés intentarlo de nuevo con otro medio de pago.</p>
        <?php endif; ?>

        <p>Total aportado: <strong><?= dinero((float) $donacion['monto']) ?></strong></p>

        <a class="np-btn np-btn--verde" href="<?= site_url('proyecto/' . (int) $donacion['id_proyecto']) ?>">
            Volver al proyecto
        </a>
    </div>
</main>

<?= view('templates/footer') ?>
