<?= $this->extend('Paginas/layout') ?>
<?= $this->section('contenido') ?>

<p class="pg-lead">
    En <?= esc($sitio->nombre) ?> nos importa tu privacidad. Esta política explica qué datos recopilamos, para qué los
    usamos, con quién los compartimos y qué derechos tienes sobre ellos.
</p>

<section class="pg-seccion">
    <h2>1. Quién es el responsable</h2>
    <p>
        El responsable del tratamiento de tus datos es <?= esc($sitio->razonSocial) ?>. Puedes contactarnos en
        <a href="mailto:<?= esc($sitio->emailContacto, 'attr') ?>"><?= esc($sitio->emailContacto) ?></a>.
    </p>
</section>

<section class="pg-seccion">
    <h2>2. Qué datos recopilamos</h2>
    <ul class="pg-lista">
        <li><strong>Datos de registro:</strong> alias, nombre, apellido, correo electrónico, fecha de nacimiento, tipo de
            cuenta (desarrollador o inversionista) y contraseña (que se guarda cifrada).</li>
        <li><strong>Datos de tu perfil:</strong> foto de perfil, banner y descripción, si decides agregarlos.</li>
        <li><strong>Datos de tu actividad:</strong> los proyectos que publicas (título, descripción, meta, etiquetas e
            imágenes), los aportes que realizas (proyecto, monto y fecha), tus comentarios, tus calificaciones, las
            invitaciones a equipos y, si usas la mensajería entre usuarios, el contenido de tus mensajes.</li>
        <li><strong>Datos técnicos:</strong> una cookie de sesión que te mantiene conectado y un token de seguridad en los formularios.</li>
    </ul>
    <p>No almacenamos números de tarjeta ni datos de cuentas bancarias.</p>
</section>

<section class="pg-seccion">
    <h2>3. Para qué usamos tus datos</h2>
    <ul class="pg-lista">
        <li>Crear y administrar tu cuenta y permitirte iniciar sesión.</li>
        <li>Mostrar tu perfil, tus proyectos, comentarios y calificaciones dentro de la plataforma.</li>
        <li>Registrar los aportes y mostrar el avance de cada proyecto.</li>
        <li>Permitir la comunicación entre usuarios y la formación de equipos de desarrolladores.</li>
        <li>Mantener la seguridad de la plataforma y prevenir abusos o fraudes.</li>
        <li>Responder tus consultas y reportes.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>4. Qué información es pública</h2>
    <ul class="pg-lista">
        <li><strong>Es visible para cualquiera:</strong> tu alias, tu nombre de pila, tu foto, tu banner y tu descripción;
            los proyectos que creas; y tus comentarios y calificaciones.</li>
        <li><strong>Es visible para el equipo de un proyecto:</strong> el alias de quienes aportan y los montos de sus aportes.</li>
        <li><strong>No es público:</strong> tu correo electrónico, tu fecha de nacimiento, tu contraseña y el total que has
            aportado entre todos los proyectos.</li>
    </ul>
</section>

<section class="pg-seccion">
    <h2>5. Con quién compartimos tus datos</h2>
    <p>No vendemos tus datos personales. Solo los compartimos en estos casos:</p>
    <ul class="pg-lista">
        <li>Con proveedores que nos ayudan a operar la plataforma (por ejemplo, alojamiento del sitio y, cuando se habilite,
            el procesamiento de pagos), que solo pueden usarlos para prestarnos ese servicio.</li>
        <li>Con autoridades, cuando una ley o una orden válida nos lo exija.</li>
        <li>Si es necesario para proteger los derechos, la seguridad o la propiedad de la plataforma y de sus usuarios.</li>
    </ul>
    <p>
        Algunos recursos del sitio, como fuentes tipográficas o librerías, se cargan desde servidores de terceros; al
        hacerlo, esos servidores pueden recibir tu dirección IP.
    </p>
</section>

<section class="pg-seccion">
    <h2>6. Cookies y sesión</h2>
    <p>
        Usamos una cookie de sesión, necesaria para mantenerte conectado, y un token de seguridad que protege los
        formularios. No usamos cookies con fines publicitarios.
    </p>
</section>

<section class="pg-seccion">
    <h2>7. Cuánto tiempo conservamos tus datos</h2>
    <p>
        Conservamos tus datos mientras tu cuenta esté activa. Si pides eliminarla, borraremos o anonimizaremos tus datos
        personales, salvo aquellos que debamos guardar para cumplir obligaciones legales o resolver disputas.
    </p>
</section>

<section class="pg-seccion">
    <h2>8. Tus derechos</h2>
    <p>
        Puedes acceder a tus datos, corregirlos, pedir que se eliminen u oponerte a su uso. Algunos datos puedes
        modificarlos tú mismo desde tu perfil (alias, foto, banner y descripción). Para el resto, o para eliminar tu
        cuenta, escríbenos a
        <a href="mailto:<?= esc($sitio->emailContacto, 'attr') ?>"><?= esc($sitio->emailContacto) ?></a>.
        Responderemos dentro de un plazo razonable.
    </p>
</section>

<section class="pg-seccion">
    <h2>9. Seguridad</h2>
    <p>
        Aplicamos medidas técnicas para proteger tu información, como el cifrado de contraseñas y la protección de los
        formularios. Aun así, ningún sistema es completamente infalible; te recomendamos usar una contraseña única y no
        compartirla.
    </p>
</section>

<section class="pg-seccion">
    <h2>10. Menores de edad</h2>
    <p>
        <?= esc($sitio->nombre) ?> está dirigido a personas mayores de edad. Si crees que un menor creó una cuenta,
        avísanos para que podamos eliminarla.
    </p>
</section>

<section class="pg-seccion">
    <h2>11. Cambios en esta política</h2>
    <p>
        Podemos actualizar esta política. Cuando haya cambios importantes, lo indicaremos en esta página, junto con la
        fecha de la última actualización.
    </p>
</section>

<?= $this->endSection() ?>
