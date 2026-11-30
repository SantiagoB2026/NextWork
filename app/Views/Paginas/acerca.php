<?= $this->extend('Paginas/layout') ?>
<?= $this->section('contenido') ?>

<p class="pg-lead">
    <?= esc($sitio->nombre) ?> es una plataforma de financiamiento colectivo. Los desarrolladores publican sus
    proyectos y fijan una meta; los inversionistas los apoyan con aportes y siguen su avance en tiempo real.
</p>

<section class="pg-seccion">
    <h2>Nuestra misión</h2>
    <p>
        Acercar las buenas ideas a quienes pueden hacerlas realidad. Creemos que un proyecto no debería quedarse
        guardado por falta de apoyo, y que apoyar a quien crea tiene que ser simple, claro y transparente.
    </p>
</section>

<section class="pg-seccion">
    <h2>Cómo funciona</h2>
    <div class="pg-pasos">
        <div class="pg-paso">
            <span class="pg-paso__num">1</span>
            <h3>Publica</h3>
            <p>
                Si eres desarrollador, crea tu proyecto con título, descripción, meta de financiamiento, etiquetas
                e imágenes. Puedes tener hasta 3 proyectos activos a la vez e invitar a otros desarrolladores a
                formar un equipo.
            </p>
        </div>
        <div class="pg-paso">
            <span class="pg-paso__num">2</span>
            <h3>Apoya</h3>
            <p>
                Si eres inversionista, explora los proyectos por etiquetas o con el buscador, lee los comentarios y
                las calificaciones, y aporta al que más te convenza. La barra de progreso se llena con cada aporte.
            </p>
        </div>
        <div class="pg-paso">
            <span class="pg-paso__num">3</span>
            <h3>Alcanza la meta</h3>
            <p>
                Cuando un proyecto llega a su meta deja de recibir aportes y se oculta del público. Su equipo sigue
                gestionándolo y quienes aportaron pueden seguir viéndolo.
            </p>
        </div>
    </div>
</section>

<section class="pg-seccion">
    <h2>Lo que nos importa</h2>
    <ul class="pg-lista">
        <li><strong>Transparencia.</strong> Cada proyecto muestra cuánto lleva recaudado, cuántas personas aportaron y
            qué opinan quienes lo siguen, con comentarios y calificaciones de 1 a 5 estrellas.</li>
        <li><strong>Comunidad.</strong> Los desarrolladores pueden formar equipos para trabajar en proyectos conjuntos,
            y los inversionistas pueden conocer a quienes están detrás de cada idea.</li>
        <li><strong>Responsabilidad.</strong> Limitamos la cantidad de proyectos activos por desarrollador para que cada
            uno reciba la atención que merece, y cerramos los aportes cuando se alcanza la meta.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>Empieza ahora</h2>
    <div class="pg-acciones">
        <a class="pg-btn" href="<?= site_url('register') ?>">Crear una cuenta</a>
        <a class="pg-btn pg-btn--borde" href="<?= site_url('/') ?>#destacados">Explorar proyectos</a>
    </div>
</section>

<section class="pg-seccion">
    <h2>Contacto</h2>
    <p>
        ¿Tienes preguntas o sugerencias? Escríbenos a
        <a href="mailto:<?= esc($sitio->emailContacto, 'attr') ?>"><?= esc($sitio->emailContacto) ?></a>
        o síguenos en <a href="<?= esc($sitio->youtube, 'attr') ?>" target="_blank" rel="noopener">YouTube</a>.
    </p>
</section>

<?= $this->endSection() ?>
