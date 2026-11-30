<?= view('templates/header') ?>
<link rel="stylesheet" href="<?= base_url('assets/css/perfil-editar.css') ?>">

<main class="ext-profile">
  <div class="ew-container">

    <!-- Mensajes de feedback -->
    <?php if (session()->getFlashdata('mensaje')): ?>
        <div style="color: green; padding: 10px; background: #e6ffe6; margin-bottom: 10px; border-radius: 5px;">
            <?= esc(session()->getFlashdata('mensaje')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div style="color: red; padding: 10px; background: #ffe6e6; margin-bottom: 10px; border-radius: 5px;">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <?php $tieneBanner = ! empty($banner) && is_file(FCPATH . 'uploads/banners/' . $banner); ?>
    <div class="ew-cover<?= $tieneBanner ? ' ew-cover--foto' : '' ?>"<?= $tieneBanner ? ' style="background-image: url(\'' . base_url('uploads/banners/' . $banner) . '\');"' : '' ?>></div>

    <!-- AVATAR MODIFICADO (Si hay foto, se inyecta el background-image y se oculta el texto interior) -->
    <div class="ew-avatar" id="ewAvatar" style="position: relative; overflow: hidden; background-size: cover; background-position: center; <?= (!empty($foto_perfil)) ? "background-image: url('".base_url('uploads/perfiles/'.$foto_perfil)."'); color: transparent;" : '' ?>">
      
      <!-- Solo muestra la inicial si NO hay una foto cargada -->
      <?php if (empty($foto_perfil)): ?>
          <?= esc(mb_strtoupper(mb_substr($alias ?? '', 0, 1))) ?>
      <?php endif; ?>

    </div>

    <!-- SECCIÓN DE PRESENTACIÓN GENERAL (Se corrigió la apertura que faltaba aquí) -->
    <section class="ew-profile-header">
      <div class="ew-creator">
        <h1 id="alias">
          <span><?= esc($alias) ?></span>
        </h1>
        <div class="ew-handle" id="ewHandle">
          <span><?= esc(strtok($nombre ?? '', ' ')) ?>!!!</span>
        </div>
      </div>

      <div class="ew-actions">
        <?php if ($es_el_propio_perfil): ?>
            <button type="button" class="ew-btn" id="btnEditarPerfil">✎ Editar</button>
        <?php endif; ?>
        <?php if (! $es_el_propio_perfil): ?>
            <button class="ew-btn" id="ewFollow" onclick="ewToggleFollow()">
                + Seguir
            </button>
        <?php endif; ?>

        <button class="ew-btn ew-btn-outline" onclick="ewShare()">
          Compartir ↗
        </button>
      </div>
    </section>

    <p class="ew-bio" id="ewBio">
      <?php if (! empty($descripcion)): ?>
        <?= nl2br(esc($descripcion)) ?>
      <?php elseif ($tipo === 'inversionista'): ?>
        Inversionista en Nextwork. Apoyo los proyectos que creo que pueden convertir
        grandes ideas en realidad.
      <?php else: ?>
        Soy un creador independiente que busca convertir grandes ideas
      en proyectos reales. Explora mis proyectos y acompáñame
      en el proceso de hacerlos realidad.
      <?php endif; ?>
    </p>

    <div class="ew-meta">
      <span>◷ Miembro desde 2026</span>
      <span>⌖ Argentina</span>
      <span>✉ <?= $tipo === 'inversionista' ? 'Inversionista' : 'Creador independiente' ?></span>
    </div>

    <?php helper('proyectos'); ?>
    <section class="ew-stats">
      <div class="ew-stat">
        <strong id="ewFollowers">0</strong>
        <span>Seguidores</span>
      </div>
      <?php if ($tipo === 'desarrollador'): ?>
        <div class="ew-stat">
          <strong><?= (int) $stats['publicados'] ?></strong>
          <span>Proyectos publicados</span>
        </div>
        <div class="ew-stat">
          <strong><?= dinero($stats['fondos']) ?></strong>
          <span>Fondos recaudados</span>
        </div>
      <?php elseif ($tipo === 'inversionista' && $es_el_propio_perfil): ?>
        <div class="ew-stat">
          <strong><?= (int) $stats['invertidos'] ?></strong>
          <span>Proyectos invertidos</span>
        </div>
        <div class="ew-stat">
          <strong><?= dinero($stats['donado']) ?></strong>
          <span>Dinero donado</span>
        </div>
      <?php endif; ?>
    </section>

    <?php if ($tipo === 'desarrollador' || ($tipo === 'inversionista' && $es_el_propio_perfil)): ?>
    <section id="ewProjects">
      <div class="ew-section-title">
        <h2><?= $tipo === 'desarrollador' ? 'Proyectos del creador' : 'Proyectos invertidos' ?></h2>
      </div>

      <?php if (! empty($proyectos)): ?>
        <div class="ew-tabs">
          <button class="ew-tab active" onclick="npFiltrarPerfil('all', this)">Todos</button>
          <button class="ew-tab" onclick="npFiltrarPerfil('live', this)">En financiación</button>
          <button class="ew-tab" onclick="npFiltrarPerfil('finished', this)">Finalizados</button>
        </div>

        <div class="np-grid" id="ewGrid">
          <?php foreach ($proyectos as $proy): ?>
            <div data-estado="<?= ! empty($proy['financiado_at']) ? 'finished' : 'live' ?>">
              <?= view('Proyectos/_tarjeta', ['proy' => $proy]) ?>
            </div>
          <?php endforeach; ?>
        </div>

        <script>
          function npFiltrarPerfil(estado, boton) {
            document.querySelectorAll('.ew-tab').forEach(function (t) { t.classList.remove('active'); });
            boton.classList.add('active');
            document.querySelectorAll('#ewGrid [data-estado]').forEach(function (c) {
              c.style.display = (estado === 'all' || c.dataset.estado === estado) ? '' : 'none';
            });
          }
        </script>
      <?php else: ?>
        <p class="np-vacio">
          <?= $tipo === 'desarrollador' ? 'Todavía no hay proyectos publicados.' : 'Todavía no invertiste en ningún proyecto.' ?>
        </p>
      <?php endif; ?>

      <?php if (! empty($puede_crear)): ?>
        <!-- Botón que  solo ve el dueño del perfil (desarrollador) -->
        <a href="<?= base_url('desarrollador/proyectos/nuevo') ?>" class="btn btn-primary">
          Crear Nuevo Proyecto
        </a>
      <?php elseif (! empty($limite_alcanzado)): ?>
        <p class="np-nota">Alcanzaste el máximo de <?= (int) $max_proyectos ?> proyectos.</p>
      <?php endif; ?>
    </section>
    <?php endif; ?>

  </div>
</main>
  <?php if ($es_el_propio_perfil): ?>
<?php
  $inicial     = esc(mb_strtoupper(mb_substr($alias ?? '', 0, 1)));
  $fotoValida  = ! empty($foto_perfil) && is_file(FCPATH . 'uploads/perfiles/' . $foto_perfil);
  $bannerValido = ! empty($banner) && is_file(FCPATH . 'uploads/banners/' . $banner);
?>
<!-- VENTANA EMERGENTE: EDITAR PERFIL -->
<dialog id="modalEditarPerfil" class="np-modal">
  <form action="<?= base_url('perfil/editar') ?>" method="post" enctype="multipart/form-data" class="np-modal__form">
    <?= csrf_field() ?>

    <div class="np-modal__cab">
      <h2>Editar perfil</h2>
      <button type="button" class="np-modal__x" id="cerrarEditarPerfil" aria-label="Cerrar">&times;</button>
    </div>

    <?php if (session()->getFlashdata('error_editar')): ?>
      <div class="np-modal__error"><?= esc(session()->getFlashdata('error_editar')) ?></div>
    <?php endif; ?>

    <span class="np-modal__label">Banner <small>(se recorta a 1600 × 300 px, siempre el mismo tamaño)</small></span>
    <div id="previaBanner" class="np-modal__banner"<?= $bannerValido ? ' style="background-image: url(\'' . base_url('uploads/banners/' . $banner) . '\');"' : '' ?>></div>
    <input type="file" name="banner" id="inputBanner" accept="image/jpeg,image/png,image/webp">

    <span class="np-modal__label">Foto de perfil <small>(se recorta a cuadrado)</small></span>
    <div class="np-modal__fila">
      <div id="previaFoto" class="np-modal__avatar"<?= $fotoValida ? ' style="background-image: url(\'' . base_url('uploads/perfiles/' . $foto_perfil) . '\'); color: transparent;"' : '' ?>><?= $fotoValida ? '' : $inicial ?></div>
      <input type="file" name="foto" id="inputFotoModal" accept="image/jpeg,image/png,image/webp">
    </div>

    <label class="np-modal__label" for="inputAlias">Alias</label>
    <input type="text" name="alias" id="inputAlias" class="np-modal__input" required minlength="3" maxlength="15"
           value="<?= esc(old('alias') ?? $alias) ?>">
    <p class="np-modal__hint">De 3 a 15 caracteres: letras sin tildes, números y espacios.</p>

    <label class="np-modal__label" for="inputDescripcion">Descripción</label>
    <textarea name="descripcion" id="inputDescripcion" class="np-modal__input np-modal__textarea" rows="4" maxlength="500"
              placeholder="Cuenta algo sobre ti…"><?= esc(old('descripcion') ?? ($descripcion ?? '')) ?></textarea>
    <p class="np-modal__hint np-modal__contador"><span id="contadorDescripcion">0 / 500</span> · Si la dejas vacía se muestra el texto por defecto.</p>

    <p class="np-modal__hint">Imágenes JPG, PNG o WebP de hasta 4 MB. Si no eliges archivo, se conserva el actual.</p>

    <div class="np-modal__acciones">
      <button type="button" class="ew-btn ew-btn-outline" id="cancelarEditarPerfil">Cancelar</button>
      <button type="submit" class="ew-btn">Guardar cambios</button>
    </div>
  </form>
</dialog>

<script>
(function () {
  var modal = document.getElementById('modalEditarPerfil');
  var abrir = document.getElementById('btnEditarPerfil');
  if (!modal || !abrir) { return; }

  abrir.addEventListener('click', function () { modal.showModal(); });
  document.getElementById('cerrarEditarPerfil').addEventListener('click', function () { modal.close(); });
  document.getElementById('cancelarEditarPerfil').addEventListener('click', function () { modal.close(); });

  // Clic en el fondo oscuro = cerrar
  modal.addEventListener('click', function (e) { if (e.target === modal) { modal.close(); } });

  // Vista previa de la imagen elegida (y aviso si pesa más de 4 MB)
  function previsualizar(input, destino) {
    input.addEventListener('change', function () {
      var archivo = input.files[0];
      if (!archivo) { return; }
      if (archivo.size > 4 * 1024 * 1024) {
        alert('La imagen pesa más de 4 MB. Elige una más liviana.');
        input.value = '';
        return;
      }
      destino.style.backgroundImage = "url('" + URL.createObjectURL(archivo) + "')";
      destino.style.color = 'transparent';
    });
  }
  previsualizar(document.getElementById('inputBanner'), document.getElementById('previaBanner'));
  previsualizar(document.getElementById('inputFotoModal'), document.getElementById('previaFoto'));

  // Contador de caracteres de la descripción
  var campoDescripcion = document.getElementById('inputDescripcion');
  var contador = document.getElementById('contadorDescripcion');
  if (campoDescripcion && contador) {
    var actualizar = function () { contador.textContent = campoDescripcion.value.length + ' / 500'; };
    campoDescripcion.addEventListener('input', actualizar);
    actualizar();
  }

  <?php if (session()->getFlashdata('error_editar')): ?>
  // Si hubo un error al guardar, la ventana se vuelve a abrir mostrando el mensaje
  modal.showModal();
  <?php endif; ?>
})();
</script>
<?php endif; ?>

<?= view('templates/footer') ?>