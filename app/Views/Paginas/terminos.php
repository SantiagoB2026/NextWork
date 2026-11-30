<?= $this->extend('Paginas/layout') ?>
<?= $this->section('contenido') ?>

<p class="pg-lead">
    Al crear una cuenta o usar <?= esc($sitio->nombre) ?> aceptas estos términos. Léelos con atención: explican cómo
    funciona la plataforma y qué se espera de cada persona que la usa.
</p>

<section class="pg-seccion">
    <h2>1. Qué es <?= esc($sitio->nombre) ?></h2>
    <p>
        <?= esc($sitio->nombre) ?> es una plataforma de financiamiento colectivo: ofrece un espacio donde los
        desarrolladores publican proyectos y los inversionistas pueden aportar a ellos. <?= esc($sitio->razonSocial) ?>
        facilita ese encuentro, pero no es parte de la relación entre quien crea un proyecto y quien lo apoya, ni
        garantiza que un proyecto se complete.
    </p>
</section>

<section class="pg-seccion">
    <h2>2. Tu cuenta</h2>
    <ul class="pg-lista">
        <li>Debes ser mayor de edad según la legislación de tu país.</li>
        <li>Los datos que das al registrarte deben ser verdaderos y mantenerse actualizados.</li>
        <li>Cada cuenta es de un tipo, desarrollador o inversionista, y solo puede usar las funciones de ese tipo.</li>
        <li>Eres responsable de la seguridad de tu contraseña y de lo que ocurra en tu cuenta. Avísanos si sospechas
            que alguien accedió a ella.</li>
        <li>Tu alias debe ser único y no puede hacerse pasar por otra persona ni por <?= esc($sitio->nombre) ?>.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>3. Reglas para desarrolladores</h2>
    <ul class="pg-lista">
        <li>La información de tu proyecto (descripción, meta, imágenes) debe ser veraz y no inducir a error.</li>
        <li>Solo puedes subir imágenes y contenidos que te pertenezcan o que tengas derecho a usar.</li>
        <li>Puedes tener hasta 3 proyectos activos a la vez. Un proyecto deja de estar activo cuando alcanza su meta.</li>
        <li>Cada proyecto puede tener hasta 6 imágenes de hasta 2 MB cada una.</li>
        <li>Si formas un equipo con otros desarrolladores, el creador del proyecto es el responsable de invitar a sus
            colaboradores, y todo el equipo es responsable del contenido que publica.</li>
        <li>Tienes la responsabilidad de llevar adelante lo que prometes en tu proyecto y de comunicarte con quienes lo apoyaron.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>4. Reglas para inversionistas y aportes</h2>
    <ul class="pg-lista">
        <li>Los aportes son voluntarios y se destinan al proyecto que elijas. Un aporte no es una compra de acciones ni
            garantiza una ganancia, un rendimiento financiero o un resultado.</li>
        <li>No se puede aportar más de lo que falta para completar la meta del proyecto. Al alcanzarla, el proyecto
            deja de recibir aportes y se oculta del público.</li>
        <li>Antes de aportar, revisa el proyecto, sus comentarios y su calificación. La decisión de apoyar es tuya.</li>
        <li>Las condiciones de devolución de aportes se establecerán al habilitar el procesamiento de pagos y se
            comunicarán antes de realizar un aporte.</li>
        <li>Solo las cuentas de inversionista pueden calificar proyectos, con una calificación de 1 a 5 estrellas por proyecto.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>5. Comentarios y contenido de los usuarios</h2>
    <p>
        Puedes publicar comentarios (de hasta 500 caracteres) y otros contenidos en la plataforma. Eres responsable de lo
        que publicas. Queda prohibido:
    </p>
    <ul class="pg-lista">
        <li>Publicar contenido ilegal, engañoso, ofensivo, discriminatorio o que invada la privacidad de otras personas.</li>
        <li>Hacer spam, suplantar la identidad de otros o manipular calificaciones y comentarios.</li>
        <li>Infringir derechos de autor, marcas u otros derechos de terceros.</li>
        <li>Intentar vulnerar la seguridad de la plataforma o acceder a cuentas ajenas.</li>
    </ul>
    <p>
        El equipo de cada proyecto puede eliminar los comentarios de su proyecto. <?= esc($sitio->razonSocial) ?> puede
        retirar contenido y suspender o cerrar cuentas que incumplan estos términos.
    </p>
</section>

<section class="pg-seccion">
    <h2>6. Propiedad intelectual</h2>
    <p>
        Sigues siendo dueño de los contenidos que publicas. Al publicarlos nos das permiso, no exclusivo y gratuito, para
        mostrarlos dentro de <?= esc($sitio->nombre) ?> con el fin de operar el servicio. El nombre, el logo y el diseño
        de <?= esc($sitio->nombre) ?> pertenecen a <?= esc($sitio->razonSocial) ?>; consulta cómo usarlos en
        <a href="<?= site_url('recursos-de-marca') ?>">Recursos de marca</a>.
    </p>
</section>

<section class="pg-seccion">
    <h2>7. Disponibilidad del servicio</h2>
    <p>
        Hacemos lo posible por mantener la plataforma disponible, pero puede haber interrupciones por mantenimiento o por
        causas ajenas a nosotros. Podemos modificar o suspender funciones cuando sea necesario.
    </p>
</section>

<section class="pg-seccion">
    <h2>8. Limitación de responsabilidad</h2>
    <p>
        <?= esc($sitio->nombre) ?> no es responsable de que los proyectos se cumplan, de la veracidad de lo que publican
        los usuarios ni de los acuerdos entre ellos. En la medida que la ley lo permita, nuestra responsabilidad se
        limita a los daños directos causados por un incumplimiento nuestro, y no incluye pérdidas indirectas ni
        ganancias esperadas.
    </p>
</section>

<section class="pg-seccion">
    <h2>9. Suspensión y cierre de cuentas</h2>
    <p>
        Puedes dejar de usar la plataforma y pedir el cierre de tu cuenta cuando quieras. Nosotros podemos suspender o
        cerrar una cuenta que incumpla estos términos o ponga en riesgo a otros usuarios.
    </p>
</section>

<section class="pg-seccion">
    <h2>10. Cambios en los términos</h2>
    <p>
        Podemos actualizar estos términos. Si los cambios son importantes, lo indicaremos en esta página con la fecha de
        la última actualización. Seguir usando la plataforma después de un cambio implica que lo aceptas.
    </p>
</section>

<section class="pg-seccion">
    <h2>11. Ley aplicable</h2>
    <p>
        Estos términos se rigen por las leyes de <?= esc($sitio->pais) ?>. Cualquier controversia se resolverá ante los
        tribunales competentes de ese lugar, sin perjuicio de los derechos que la ley te reconozca como consumidor.
    </p>
</section>

<section class="pg-seccion">
    <h2>12. Contacto</h2>
    <p>
        Si tienes preguntas sobre estos términos, escríbenos a
        <a href="mailto:<?= esc($sitio->emailContacto, 'attr') ?>"><?= esc($sitio->emailContacto) ?></a>.
    </p>
</section>

<?= $this->endSection() ?>
