<?= $this->extend('Paginas/layout') ?>
<?= $this->section('contenido') ?>

<p class="pg-lead">
    Queremos que apoyar y crear proyectos en <?= esc($sitio->nombre) ?> sea una experiencia segura.
    Esto es lo que hacemos para cuidar tu cuenta y la calidad de la plataforma, y lo que puedes hacer tú.
</p>

<section class="pg-seccion">
    <h2>Cuentas y roles claros</h2>
    <p>Cada cuenta es de un solo tipo y solo puede hacer lo que le corresponde:</p>
    <ul class="pg-lista">
        <li><strong>Desarrolladores:</strong> crean y administran proyectos, invitan a otros desarrolladores a su equipo,
            suben imágenes y pueden eliminar comentarios de sus proyectos.</li>
        <li><strong>Inversionistas:</strong> aportan a los proyectos y los califican.</li>
        <li>Solo el equipo de un proyecto puede modificarlo. Nadie más puede editarlo ni borrar sus imágenes o comentarios.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>Cómo protegemos tu cuenta</h2>
    <ul class="pg-lista">
        <li><strong>Contraseñas cifradas.</strong> Nunca guardamos tu contraseña en texto plano: se almacena transformada
            con un algoritmo de cifrado de un solo sentido.</li>
        <li><strong>Formularios protegidos.</strong> Las acciones importantes (donar, comentar, editar tu perfil) usan
            un token de seguridad para evitar solicitudes falsificadas.</li>
        <li><strong>Archivos verificados.</strong> Las imágenes que se suben se comprueban (formato real, peso y tamaño)
            y se renombran antes de guardarse.</li>
        <li><strong>Datos personales limitados.</strong> Tu correo y tu fecha de nacimiento no se muestran en tu perfil público.</li>
        <li><strong>No guardamos datos bancarios.</strong> <?= esc($sitio->nombre) ?> no almacena números de tarjeta ni
            datos de cuentas bancarias.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>Transparencia en los proyectos</h2>
    <ul class="pg-lista">
        <li>Cada proyecto muestra su meta, lo recaudado, el porcentaje de avance y la cantidad de aportes.</li>
        <li>Los comentarios y las calificaciones (de 1 a 5 estrellas, una por inversionista) son visibles para todos.</li>
        <li>Cada desarrollador puede tener hasta 3 proyectos activos a la vez.</li>
        <li>No se puede aportar más de lo que falta para llegar a la meta. Al alcanzarla, el proyecto deja de recibir
            aportes y se oculta del público.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>Consejos para apoyar con seguridad</h2>
    <ul class="pg-lista">
        <li>Lee la descripción completa, mira las imágenes y revisa los comentarios y la calificación antes de aportar.</li>
        <li>Aporta solo lo que estés dispuesto a apoyar: un aporte no garantiza que el proyecto se complete ni que
            obtengas una ganancia.</li>
        <li>Desconfía de quien prometa ganancias aseguradas o te pida pagar o enviar dinero fuera de la plataforma.</li>
        <li>Nunca compartas tu contraseña ni datos bancarios con otras personas, ni siquiera con quien diga ser parte
            de <?= esc($sitio->nombre) ?>.</li>
        <li>Usa una contraseña única y difícil de adivinar, y cierra sesión si usas un equipo compartido.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>Cómo reportar un problema</h2>
    <p>
        Si encuentras un proyecto sospechoso, un comentario abusivo o crees que alguien accedió a tu cuenta, escríbenos a
        <a href="mailto:<?= esc($sitio->emailContacto, 'attr') ?>"><?= esc($sitio->emailContacto) ?></a>
        con el enlace del proyecto o del perfil y una descripción de lo ocurrido. Revisaremos cada reporte.
    </p>
</section>

<?php /* Cuando integres un procesador de pagos (por ejemplo Mercado Pago), agrega aquí una sección "Pagos seguros". */ ?>

<?= $this->endSection() ?>
