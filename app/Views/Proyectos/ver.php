<?= view('templates/header') ?>
<?php
helper('proyectos');

$idProyecto    = (int) $proyecto['id_proyecto'];
$falta         = max(0, (float) $proyecto['dinero_conseguir'] - (float) $proyecto['recaudado']);
$idCreador     = (int) ($proyecto['id_usuario'] ?? 0);
$esUsuario     = $yo > 0 && $tipo !== 'admin';
$puedeEscribir = $esUsuario;
$puedeComentar = $esEquipo || ($esUsuario && (float) ($miAporte ?? 0) > 0);
$maxImagenes   = \App\Libraries\ImagenesProyecto::MAX_POR_PROYECTO;
?>

<main class="np-page">
    <?php if (session()->getFlashdata('exito')): ?>
        <div class="np-flash np-flash--ok"><?= esc(session()->getFlashdata('exito')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="np-flash np-flash--error"><?= esc(session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <a class="np-volver" href="<?= site_url('/') ?>">&larr; Volver al inicio</a>

    <?php if ($financiado): ?>
        <div class="np-flash np-flash--meta">
            <?php if ($esEquipo || $tipo === 'admin'): ?>
                <strong>¡Meta alcanzada!</strong> Este proyecto ya no es visible para el público y no recibe más donaciones.
            <?php else: ?>
                <strong>¡Este proyecto alcanzó su meta!</strong> Gracias por tu aporte.
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="np-detalle">
        <section class="np-detalle__main">
            <?php if ($esDueno): ?>
                <span class="np-insignia">Tu proyecto</span>
            <?php elseif ($esColaborador): ?>
                <span class="np-insignia">Eres parte del equipo</span>
            <?php endif; ?>
            

            <h1 class="np-detalle__titulo"><?= esc($proyecto['titulo']) ?></h1>
            <p class="np-card__autor">
                por <strong><?= esc($proyecto['autor']) ?></strong>
                · publicado el <?= esc(date('d/m/Y', strtotime($proyecto['fecha_publicacion']))) ?>
            </p>

            <?php if (! empty($proyecto['etiquetas'])): ?>
                <div class="np-tags">
                    <?php foreach ($proyecto['etiquetas'] as $et): ?>
                        <a class="np-tag" href="<?= site_url('etiqueta/' . $et['slug']) ?>">#<?= esc($et['nombre']) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Galería de imágenes -->
            <?php if (! empty($imagenes)): ?>
                <div class="np-galeria">
                    <img id="galeria-principal" class="np-galeria__principal"
                         src="<?= base_url('uploads/proyectos/' . $imagenes[0]['archivo']) ?>" alt="<?= esc($proyecto['titulo']) ?>">
                    <?php if (count($imagenes) > 1): ?>
                        <div class="np-galeria__minis">
                            <?php foreach ($imagenes as $img): ?>
                                <img class="np-galeria__mini" src="<?= base_url('uploads/proyectos/' . $img['archivo']) ?>"
                                     alt="Imagen del proyecto" loading="lazy">
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <script>
                    document.querySelectorAll('.np-galeria__mini').forEach(function (mini) {
                        mini.addEventListener('click', function () {
                            document.getElementById('galeria-principal').src = this.src;
                        });
                    });
                </script>
            <?php endif; ?>

            <p class="np-detalle__desc"><?= nl2br(esc($proyecto['descripcion'])) ?></p>

            <!-- Equipo del proyecto -->
            <h2 class="np-subtitulo" style="margin-top: 28px;">Equipo</h2>
                        <ul class="np-equipo">
                <li>
                    <?php $tieneFotoCreador = ! empty($fotoCreador) && is_file(FCPATH . 'uploads/perfiles/' . $fotoCreador); ?>
                    <span class="np-avatar" style="overflow: hidden; background-size: cover; background-position: center; <?= $tieneFotoCreador ? "background-image: url('" . base_url('uploads/perfiles/' . $fotoCreador) . "'); color: transparent;" : '' ?>">
                        <?= esc(mb_strtoupper(mb_substr($proyecto['autor'], 0, 1))) ?>
                    </span>
                    <span class="np-equipo__nombre">@<?= esc($proyecto['autor']) ?> <small>Creador</small></span>
                    <?php if ($puedeEscribir && $idCreador > 0 && $idCreador !== $yo): ?>
                        <a class="np-btn np-btn--borde" href="<?= site_url('mensajes/' . $idCreador) ?>">Escribir</a>
                    <?php endif; ?>
                </li>
                <?php foreach ($equipo as $miembro): ?>
                    <?php $tieneFotoMiembro = ! empty($miembro['foto_perfil']) && is_file(FCPATH . 'uploads/perfiles/' . $miembro['foto_perfil']); ?>
                    <li>
                        <span class="np-avatar" style="overflow: hidden; background-size: cover; background-position: center; <?= $tieneFotoMiembro ? "background-image: url('" . base_url('uploads/perfiles/' . $miembro['foto_perfil']) . "'); color: transparent;" : '' ?>">
                            <?= esc(mb_strtoupper(mb_substr($miembro['alias'], 0, 1))) ?>
                        </span>
                        <span class="np-equipo__nombre">@<?= esc($miembro['alias']) ?> <small>Colaborador</small></span>
                        <?php if ($puedeEscribir && (int) $miembro['id_usuario'] !== $yo): ?>
                            <a class="np-btn np-btn--borde" href="<?= site_url('mensajes/' . (int) $miembro['id_usuario']) ?>">Escribir</a>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>


                        <?php if ($esDueno): ?>
                <div class="np-invitar-wrap" style="position: relative; max-width: 460px;">
                    <form action="<?= site_url('usuario/proyectos/' . $idProyecto . '/invitar') ?>" method="POST" class="np-invitar" autocomplete="off">
                        <?= csrf_field() ?>
                        <input type="text" id="input-invitar-alias" name="alias" class="np-form__input" maxlength="30" required
                               placeholder="Buscar usuario por alias o nombre…">
                        <button type="submit" class="np-btn np-btn--verde">Invitar al equipo</button>
                    </form>

                    <div id="popup-usuarios-invitar"
                         style="display: none; position: absolute; top: 100%; left: 0; right: 0; z-index: 50; margin-top: 4px; background: #fff; border: 1px solid #d1d5db; border-radius: 10px; box-shadow: 0 10px 25px rgba(0,0,0,0.12); overflow: hidden;">
                    </div>
                </div>

                <script>
                    (function () {
                        var input = document.getElementById('input-invitar-alias');
                        var popup = document.getElementById('popup-usuarios-invitar');
                        if (!input || !popup) return;

                        var timer = null;
                        var formInvitar = input.closest('form');
                        var urlBuscar = formInvitar.action.replace(/\/invitar\/?$/, '/buscar-usuarios');

                        function ocultarPopup() {
                            popup.style.display = 'none';
                            popup.innerHTML = '';
                        }

                        function escaparHtml(texto) {
                            var div = document.createElement('div');
                            div.textContent = texto || '';
                            return div.innerHTML;
                        }

                        input.addEventListener('input', function () {
                            clearTimeout(timer);
                            var q = this.value.trim().replace(/^@+/, '');

                            if (q.length < 1) {
                                ocultarPopup();
                                return;
                            }

                            timer = setTimeout(function () {
                                fetch(urlBuscar + '?q=' + encodeURIComponent(q), {
                                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                                })
                                .then(function (r) { return r.json(); })
                                .then(function (usuarios) {
                                    if (!Array.isArray(usuarios) || usuarios.length === 0) {
                                        popup.innerHTML = '<div style="padding: 10px 14px; font-size: 13px; color: #6b7280;">No se encontraron usuarios disponibles.</div>';
                                        popup.style.display = 'block';
                                        return;
                                    }

                                    popup.innerHTML = usuarios.map(function (u) {
                                        var inicial = escaparHtml((u.alias || '?').charAt(0).toUpperCase());
                                        var avatar = u.foto
                                            ? '<span class="np-avatar" style="width: 32px; height: 32px; font-size: 13px; background-size: cover; background-position: center; background-image: url(\'' + escaparHtml(u.foto) + '\'); color: transparent;">' + inicial + '</span>'
                                            : '<span class="np-avatar" style="width: 32px; height: 32px; font-size: 13px;">' + inicial + '</span>';

                                        return '<button type="button" data-alias="' + escaparHtml(u.alias) + '" ' +
                                            'style="width: 100%; display: flex; align-items: center; gap: 10px; padding: 9px 14px; border: none; border-bottom: 1px solid #f3f4f6; background: #fff; text-align: left; cursor: pointer;">' +
                                            avatar +
                                            '<div style="line-height: 1.25;">' +
                                                '<strong style="display: block; font-size: 14px; color: #111827;">@' + escaparHtml(u.alias) + '</strong>' +
                                                (u.nombre ? '<small style="color: #6b7280; font-size: 12px;">' + escaparHtml(u.nombre) + '</small>' : '') +
                                            '</div>' +
                                        '</button>';
                                    }).join('');

                                    popup.style.display = 'block';

                                    popup.querySelectorAll('button[data-alias]').forEach(function (btn) {
                                        btn.addEventListener('mouseenter', function () { this.style.background = '#f9fafb'; });
                                        btn.addEventListener('mouseleave', function () { this.style.background = '#fff'; });
                                        btn.addEventListener('click', function () {
                                            input.value = this.getAttribute('data-alias');
                                            ocultarPopup();
                                            input.focus();
                                        });
                                    });
                                })
                                .catch(ocultarPopup);
                            }, 220);
                        });

                        document.addEventListener('click', function (e) {
                            if (!popup.contains(e.target) && e.target !== input) {
                                ocultarPopup();
                            }
                        });
                    })();
                </script>

                <?php if (! empty($invitados)): ?>
                    <p class="np-nota">
                        Invitaciones pendientes:
                        <?php foreach ($invitados as $i => $inv): ?>
                            <?= $i > 0 ? ', ' : '' ?>@<?= esc($inv['alias']) ?>
                        <?php endforeach; ?>
                    </p>
                <?php endif; ?>
            <?php endif; ?>


            <!-- Administrar imágenes (solo el equipo) -->
            <?php if ($esEquipo): ?>
                <h2 class="np-subtitulo" style="margin-top: 28px;">Imágenes del proyecto</h2>

                <?php if (! empty($imagenes)): ?>
                    <div class="np-imagenes-admin">
                        <?php foreach ($imagenes as $i => $img): ?>
                            <div class="np-imagen-item">
                                <img src="<?= base_url('uploads/proyectos/' . $img['archivo']) ?>" alt="Imagen del proyecto" loading="lazy">
                                <?php if ($i === 0): ?><span class="np-chip-portada">Portada</span><?php endif; ?>
                                <form action="<?= site_url('usuario/imagenes/' . (int) $img['id_imagen'] . '/eliminar') ?>" method="POST"
                                      onsubmit="return confirm('¿Eliminar esta imagen?');">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="np-link-peligro">Eliminar</button>
                                </form>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if (count($imagenes) < $maxImagenes): ?>
                    <form action="<?= site_url('usuario/proyectos/' . $idProyecto . '/imagenes') ?>" method="POST"
                          enctype="multipart/form-data" class="np-subir">
                        <?= csrf_field() ?>
                        <input type="file" name="imagenes[]" accept="image/jpeg,image/png,image/webp" multiple required>
                        <button type="submit" class="np-btn np-btn--verde">Subir imágenes</button>
                    </form>
                    <p class="np-nota">Hasta <?= $maxImagenes ?> imágenes por proyecto, de 2 MB cada una (JPG, PNG o WebP). La primera es la portada.</p>
                <?php else: ?>
                    <p class="np-nota">Llegaste al máximo de <?= $maxImagenes ?> imágenes. Elimina alguna para subir otra.</p>
                <?php endif; ?>
            <?php endif; ?>
        </section>

        <aside class="np-panel">
            <?= view('Proyectos/_barra', ['proy' => $proyecto]) ?>

            <ul class="np-stats">
                <li><strong><?= (int) $proyecto['donantes'] ?></strong> <?= ((int) $proyecto['donantes'] === 1) ? 'inversionista' : 'inversionistas' ?></li>
                <li><strong><?= (int) $proyecto['total_donaciones'] ?></strong> <?= ((int) $proyecto['total_donaciones'] === 1) ? 'aporte' : 'aportes' ?></li>
                <li>
                    <?php if ($falta > 0): ?>
                        Faltan <strong><?= dinero($falta) ?></strong>
                    <?php else: ?>
                        <strong>¡Meta alcanzada!</strong>
                    <?php endif; ?>
                </li>
            </ul>
                        <?php if ($esEquipo): ?>
    <p class="np-nota">Así ven los usuarios este proyecto. La barra se llena con cada donación.</p>
    <?php if ($esDueno): ?>
        <form action="<?= site_url('usuario/proyectos/' . $idProyecto . '/eliminar') ?>" method="POST"
              onsubmit="return confirm('¿Estás seguro de eliminar este proyecto? Esta acción no se puede deshacer.');"
              style="margin-top: 12px;">
            <?= csrf_field() ?>
            <button type="submit" class="np-btn np-btn--block" style="background-color: #dc3545; color: #fff; border: none;">
                Eliminar proyecto
            </button>
        </form>
    <?php endif; ?>
<?php elseif ($esUsuario): ?>
    <?php if ($miAporte > 0): ?>
        <p class="np-miaporte">Tu aporte hasta ahora: <strong><?= dinero($miAporte) ?></strong></p>
    <?php endif; ?>
    <?php if (! $financiado): ?>
        <a class="np-btn np-btn--verde np-btn--block" href="<?= site_url('usuario/proyectos/' . $idProyecto . '/donar') ?>">
            Donar a este proyecto
        </a>
    <?php else: ?>
        <p class="np-nota">Este proyecto ya alcanzó su meta y no recibe más donaciones.</p>
    <?php endif; ?>
    <?php if ($idCreador > 0): ?>
        <a class="np-btn np-btn--borde np-btn--block" href="<?= site_url('mensajes/' . $idCreador) ?>">
            Escribir al creador
        </a>
    <?php endif; ?>

    <div id="denuncias" style="margin-top: 14px; padding-top: 12px; border-top: 1px solid #e5e7eb;">
        <?php if (! empty($yaDenuncio)): ?>
            <p class="np-nota" style="margin: 0; color: #b91c1c;">Ya enviaste una denuncia sobre este proyecto.</p>
        <?php else: ?>
            <button type="button" id="btnAbrirDenuncia" class="np-btn np-btn--borde np-btn--block"
                    style="color: #b91c1c; border-color: #fca5a5;">
                Denunciar proyecto
            </button>
            <form id="formDenuncia" action="<?= site_url('proyecto/' . $idProyecto . '/denunciar') ?>" method="POST"
                  style="display: none; margin-top: 10px;">
                <?= csrf_field() ?>
                <label for="denuncia-motivo" class="np-form__label" style="font-size: 13px;">Motivo de la denuncia</label>
                <select id="denuncia-motivo" name="motivo" class="np-form__input" required style="margin-bottom: 8px;">
                    <option value="">Selecciona un motivo…</option>
                    <?php foreach ($motivosDenuncia ?? [] as $motivo): ?>
                        <option value="<?= esc($motivo) ?>"<?= old('motivo') === $motivo ? ' selected' : '' ?>><?= esc($motivo) ?></option>
                    <?php endforeach; ?>
                </select>
                <textarea name="descripcion" class="np-form__input" maxlength="500" rows="3"
                          placeholder="Describe brevemente el problema (opcional)" style="margin-bottom: 8px;"><?= esc(old('descripcion')) ?></textarea>
                <div style="display: flex; gap: 8px;">
                    <button type="submit" class="np-btn" style="flex: 1; background-color: #dc3545; color: #fff; border: none;">
                        Enviar denuncia
                    </button>
                    <button type="button" id="btnCancelarDenuncia" class="np-btn np-btn--borde">Cancelar</button>
                </div>
            </form>
            <script>
                (function () {
                    var btnAbrir = document.getElementById('btnAbrirDenuncia');
                    var btnCancelar = document.getElementById('btnCancelarDenuncia');
                    var form = document.getElementById('formDenuncia');
                    if (!btnAbrir || !form) return;
                    btnAbrir.addEventListener('click', function () {
                        form.style.display = 'block';
                        btnAbrir.style.display = 'none';
                    });
                    if (btnCancelar) {
                        btnCancelar.addEventListener('click', function () {
                            form.style.display = 'none';
                            btnAbrir.style.display = 'block';
                        });
                    }
                })();
            </script>
        <?php endif; ?>
    </div>
<?php elseif ($tipo === null): ?>
    <a class="np-btn np-btn--verde np-btn--block" href="<?= site_url('login') ?>">Inicia sesión para donar</a>
<?php else: ?>
    <p class="np-nota">Los admines no pueden donar a los proyectos.</p>
<?php endif; ?>
</aside>
</div>
    <?php if ($esEquipo): ?>
        <section class="np-panel np-panel--ancho">
            <h2 class="np-subtitulo">Últimos aportes</h2>
            <?php if (! empty($recientes)): ?>
                <table class="np-tabla">
                    <thead><tr><th>Inversionista</th><th>Monto</th><th>Fecha</th><th></th></tr></thead>
                    <tbody>
                        <?php foreach ($recientes as $r): ?>
                            <tr>
                                <td><?= esc($r['alias'] ?? 'Cuenta eliminada') ?></td>
                                <td><?= dinero($r['monto']) ?></td>
                                <td><?= esc(date('d/m/Y H:i', strtotime($r['created_at']))) ?></td>
                                <td>
                                    <?php if (! empty($r['id_usuario'])): ?>
                                        <a href="<?= site_url('mensajes/' . (int) $r['id_usuario']) ?>">Escribir</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <p class="np-vacio">Todavía no hay aportes en este proyecto.</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <!-- Comentarios -->
    <section id="comentarios" class="np-panel np-panel--ancho">
        <h2 class="np-subtitulo">Comentarios (<?= count($comentarios) ?>)</h2>

                <?php if ($puedeComentar): ?>
            <form action="<?= site_url('proyecto/' . $idProyecto . '/comentar') ?>" method="POST" class="np-comentar">
                <?= csrf_field() ?>
                <textarea id="texto-comentario" name="texto" class="np-form__input" maxlength="250" rows="3" required
                          placeholder="Escribe un comentario sobre este proyecto (máx. 250 caracteres)…"></textarea>
                <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px;">
                    <small id="contador-caracteres" class="np-nota" style="margin: 0;">0 / 250 caracteres</small>
                    <button type="submit" class="np-btn np-btn--verde">Comentar</button>
                </div>
            </form>
            <script>
                (function () {
                    var textarea = document.getElementById('texto-comentario');
                    var contador = document.getElementById('contador-caracteres');
                    if (!textarea || !contador) return;
                    textarea.addEventListener('input', function () {
                        contador.textContent = this.value.length + ' / 250 caracteres';
                    });
                })();
            </script>
        <?php elseif ($esUsuario && ! $esEquipo): ?>
            <p class="np-nota">Debes donar a este proyecto para poder comentar.</p>
        <?php elseif ($tipo === null): ?>
            <p class="np-nota"><a href="<?= site_url('login') ?>">Inicia sesión</a> para comentar.</p>
        <?php endif; ?>

        <?php if (! empty($comentarios)): ?>
            <ul class="np-comentarios">
                <?php foreach ($comentarios as $c): ?>
                    <li class="np-comentario">
                        <div class="np-comentario__cab">
                            <strong>@<?= esc($c['alias'] ?? 'cuenta eliminada') ?></strong>
                            <small>
                 <?php if ((int) $c['id_usuario'] === $idCreador): ?>Creador · <?php endif; ?>
                    <?= esc(date('d/m/Y H:i', strtotime($c['created_at']))) ?>
                            </small>
                <?php if ($esEquipo): ?>
                        <form action="<?= site_url('usuario/comentarios/' . (int) $c['id_comentario'] . '/eliminar') ?>" method="POST"

                                      onsubmit="return confirm('¿Eliminar este comentario?');" class="np-comentario__borrar">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="np-link-peligro">Eliminar</button>
                                </form>
                            <?php endif; ?>
                        </div>
                        <p class="np-comentario__texto"><?= nl2br(esc($c['texto'])) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p class="np-vacio">Todavía no hay comentarios. ¡Sé el primero!</p>
        <?php endif; ?>
        
    </section>
</main>

<?= view('templates/footer') ?>
