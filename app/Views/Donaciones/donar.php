<?= view('templates/header') ?>
<?php
helper('proyectos');

$idProyecto = (int) $proyecto['id_proyecto'];
$falta      = max(0, round((float) $proyecto['dinero_conseguir'] - (float) $proyecto['recaudado'], 2));
?>

<main class="np-page np-page--angosta">
    <a class="np-volver" href="<?= site_url('proyecto/' . $idProyecto) ?>">&larr; Volver al proyecto</a>

    <h1 class="np-detalle__titulo">Donar a «<?= esc($proyecto['titulo']) ?>»</h1>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="np-flash np-flash--error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="np-panel">
        <?= view('Proyectos/_barra', ['proy' => $proyecto]) ?>

        <form action="<?= site_url('pagos/iniciar/' . $idProyecto) ?>" method="POST" class="np-form" id="formDonacion">
            <?= csrf_field() ?>

            <label for="monto" class="np-form__label">¿Cuánto quieres aportar? ($)</label>
            <p class="np-nota" style="margin: 0;">Faltan <strong><?= dinero($falta) ?></strong> para llegar a la meta; no se puede aportar más que eso.</p>

            <div class="np-presets">
                <?php foreach ([10, 25, 50, 100] as $preset): ?>
                    <?php if ($preset <= $falta): ?>
                        <button type="button" class="np-preset" data-monto="<?= $preset ?>">$<?= $preset ?></button>
                    <?php endif; ?>
                <?php endforeach; ?>
                <button type="button" class="np-preset" data-monto="<?= number_format($falta, 2, '.', '') ?>">Completar la meta (<?= dinero($falta) ?>)</button>
            </div>

            <input type="number" id="monto" name="monto" class="np-form__input" min="0.01" max="<?= number_format($falta, 2, '.', '') ?>" step="0.01" required
                   placeholder="Otro monto" value="<?= esc(old('monto')) ?>">

            <button type="submit" id="btnConfirmarDonacion" class="np-btn np-btn--verde np-btn--block">Confirmar donación</button>
            <p class="np-nota">Al confirmar, serás redirigido a Mercado Pago. La barra verde se llenará automáticamente una vez que el pago se complete y sea autorizado.</p>
        </form>
    </div>
</main>

<style>
    .np-preset.is-selected {
        border-color: #16a34a;
        background-color: #dcfce7;
        color: #166534;
        font-weight: 600;
    }
</style>

<script>
    (function () {
        var inputMonto = document.getElementById('monto');
        var botones    = document.querySelectorAll('.np-preset');
        var form       = document.getElementById('formDonacion');
        var btnSubmit  = document.getElementById('btnConfirmarDonacion');
        var maxFalta   = parseFloat('<?= number_format($falta, 2, '.', '') ?>');

        // Seleccionar un número rellena el campo sin llenar todavía la barra verde (eso ocurre al autorizarse el pago en MP)
        botones.forEach(function (boton) {
            boton.addEventListener('click', function () {
                botones.forEach(function (b) { b.classList.remove('is-selected'); });
                this.classList.add('is-selected');
                inputMonto.value = this.dataset.monto;
                inputMonto.focus();
            });
        });

        inputMonto.addEventListener('input', function () {
            var actual = this.value;
            botones.forEach(function (b) {
                b.classList.toggle('is-selected', b.dataset.monto === actual);
            });
        });

        form.addEventListener('submit', function (e) {
            var monto = parseFloat(inputMonto.value);
            if (!monto || monto <= 0 || monto > maxFalta) {
                e.preventDefault();
                inputMonto.reportValidity();
                return;
            }
            if (btnSubmit) {
                btnSubmit.disabled = true;
                btnSubmit.textContent = 'Conectando con Mercado Pago…';
            }
        });
    })();
</script>

<?= view('templates/footer') ?>
