<?= $this->extend('Paginas/layout') ?>
<?= $this->section('contenido') ?>
<?php
$logos = [
    ['archivo' => 'Logo_NextWork.png',         'nombre' => 'Isotipo verde',            'fondo' => 'claro',  'uso' => 'Para fondos claros o blancos.'],
    ['archivo' => 'Logo_Nextwork_Blanco.png',  'nombre' => 'Isotipo blanco',           'fondo' => 'oscuro', 'uso' => 'Para fondos oscuros o de color.'],
    ['archivo' => 'logoverdecompleto.png',     'nombre' => 'Logotipo completo verde',  'fondo' => 'claro',  'uso' => 'Para fondos claros o blancos.'],
    ['archivo' => 'logoblancocompleto.png',    'nombre' => 'Logotipo completo blanco', 'fondo' => 'oscuro', 'uso' => 'Para fondos oscuros o de color.'],
];

$colores = [
    ['nombre' => 'Verde Nextwork',  'hex' => '#00BD68', 'uso' => 'Color principal: botones, enlaces y acentos.'],
    ['nombre' => 'Verde oscuro',    'hex' => '#009E58', 'uso' => 'Estado al pasar el cursor sobre botones.'],
    ['nombre' => 'Verde profundo',  'hex' => '#004B2B', 'uso' => 'Degradados y portadas.'],
    ['nombre' => 'Verde claro',     'hex' => '#B8F4D3', 'uso' => 'Fondos suaves y degradados.'],
    ['nombre' => 'Negro Nextwork',  'hex' => '#181818', 'uso' => 'Pie de página y fondos oscuros.'],
    ['nombre' => 'Gris de texto',   'hex' => '#222222', 'uso' => 'Texto principal.'],
];

$esOscuro = static function (string $hex): bool {
    [$r, $g, $b] = sscanf($hex, '#%02x%02x%02x');
    return (0.299 * $r + 0.587 * $g + 0.114 * $b) < 150;
};
?>

<p class="pg-lead">
    Si quieres mencionar o mostrar <?= esc($sitio->nombre) ?> en un artículo, un video o tu sitio web, aquí encontrarás
    nuestros logos, colores y las reglas básicas para usarlos.
</p>

<section class="pg-seccion">
    <h2>Logos</h2>
    <p>Descarga la versión que mejor se vea sobre tu fondo. Todos los archivos son PNG con fondo transparente.</p>

    <div class="pg-logos">
        <?php foreach ($logos as $logo): ?>
            <?php
            $ruta = FCPATH . 'assets/img/' . $logo['archivo'];
            $dim  = is_file($ruta) ? @getimagesize($ruta) : false;
            ?>
            <div class="pg-logo">
                <div class="pg-logo__vista pg-logo__vista--<?= $logo['fondo'] ?>">
                    <img src="<?= base_url('assets/img/' . $logo['archivo']) ?>" alt="<?= esc($logo['nombre']) ?>" loading="lazy">
                </div>
                <div class="pg-logo__info">
                    <strong><?= esc($logo['nombre']) ?></strong>
                    <small><?= esc($logo['uso']) ?><?= $dim ? ' ' . (int) $dim[0] . ' × ' . (int) $dim[1] . ' px.' : '' ?></small>
                    <a class="pg-btn pg-btn--chico" href="<?= base_url('assets/img/' . $logo['archivo']) ?>" download>Descargar PNG</a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<section class="pg-seccion">
    <h2>Colores</h2>
    <p>Haz clic en un color para copiar su código.</p>

    <div class="pg-colores">
        <?php foreach ($colores as $color): ?>
            <button type="button" class="pg-color" data-hex="<?= esc($color['hex'], 'attr') ?>"
                    title="Copiar <?= esc($color['hex'], 'attr') ?>">
                <span class="pg-color__muestra<?= $esOscuro($color['hex']) ? ' es-oscuro' : '' ?>" style="background: <?= esc($color['hex'], 'attr') ?>;">
                    <span class="pg-color__hex"><?= esc($color['hex']) ?></span>
                </span>
                <span class="pg-color__nombre"><?= esc($color['nombre']) ?></span>
                <span class="pg-color__uso"><?= esc($color['uso']) ?></span>
            </button>
        <?php endforeach; ?>
    </div>
</section>

<section class="pg-seccion">
    <h2>Tipografía</h2>
    <p>
        La plataforma usa tipografías sans-serif limpias y legibles (Segoe UI, Roboto y Arial como alternativas). Para
        materiales propios te recomendamos una sans-serif simple, con títulos en negrita y mucho espacio en blanco.
    </p>
</section>

<section class="pg-seccion">
    <h2>Cómo usar nuestra marca</h2>
    <div class="pg-uso">
        <div class="pg-uso__col pg-uso__col--si">
            <h3>Sí</h3>
            <ul class="pg-lista">
                <li>Usa los archivos originales, sin modificarlos.</li>
                <li>Mantén las proporciones al cambiar el tamaño.</li>
                <li>Usa la versión blanca sobre fondos oscuros y la verde sobre fondos claros.</li>
                <li>Deja un espacio libre alrededor del logo, al menos del tamaño de la letra «N».</li>
            </ul>
        </div>
        <div class="pg-uso__col pg-uso__col--no">
            <h3>No</h3>
            <ul class="pg-lista">
                <li>No estires, gires ni deformes el logo.</li>
                <li>No cambies sus colores ni le agregues sombras o efectos.</li>
                <li>No lo pongas sobre fondos que dificulten leerlo.</li>
                <li>No lo uses de forma que sugiera que <?= esc($sitio->nombre) ?> respalda tu producto o proyecto.</li>
            </ul>
        </div>
    </div>
</section>

<section class="pg-seccion">
    <h2>Prensa y contacto</h2>
    <p>
        ¿Necesitas otro formato o tienes dudas sobre el uso de la marca? Escríbenos a
        <a href="mailto:<?= esc($sitio->emailContacto, 'attr') ?>"><?= esc($sitio->emailContacto) ?></a>.
    </p>
</section>

<script>
    // Clic en un color = copia su código
    document.querySelectorAll('.pg-color').forEach(function (boton) {
        boton.addEventListener('click', function () {
            var hex = boton.dataset.hex;
            var etiqueta = boton.querySelector('.pg-color__hex');
            var original = etiqueta.textContent;
            navigator.clipboard.writeText(hex).then(function () {
                etiqueta.textContent = '¡Copiado!';
                setTimeout(function () { etiqueta.textContent = original; }, 1200);
            });
        });
    });
</script>

<?= $this->endSection() ?>
