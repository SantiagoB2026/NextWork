<?= view('templates/header') ?>

<main style="padding: 20px; max-width: 1000px; margin: 0 auto; font-family: system-ui, -apple-system, sans-serif;">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 16px; flex-wrap: wrap; margin-bottom: 24px; border-bottom: 2px solid #f0f0f0; padding-bottom: 15px;">
        <div>
            <h2 style="margin: 0; color: #333; font-weight: 600;">Denuncias de proyectos</h2>
            <p style="margin: 6px 0 0; color: #666; font-size: 14px;">
                Los proyectos que alcancen <strong><?= (int) $minDenuncias ?> o más denuncias</strong> habilitan la opción de eliminación definitiva.
            </p>
        </div>
        <a href="<?= site_url('Administrador/etiquetas') ?>" class="np-btn np-btn--borde" style="text-decoration: none;">
            Administrar etiquetas
        </a>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
        <div style="background-color: #f8d7da; color: #721c24; padding: 12px 20px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #f5c6cb;">
            <?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('exito')): ?>
        <div style="background-color: #d4edda; color: #155724; padding: 12px 20px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #c3e6cb;">
            <?= esc(session()->getFlashdata('exito')) ?>
        </div>
    <?php endif; ?>

    <?php if (empty($proyectos)): ?>
        <div style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; padding: 30px; text-align: center; color: #666;">
            No hay proyectos denunciados por el momento.
        </div>
    <?php else: ?>
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <?php foreach ($proyectos as $proy): ?>
                <?php
                    $idProyecto     = (int) $proy['id_proyecto'];
                    $totalDenuncias = (int) $proy['total_denuncias'];
                    $puedeEliminar  = ! empty($proy['puede_eliminar']);
                    $faltantes      = max(0, (int) $minDenuncias - $totalDenuncias);
                ?>
                <section style="background: #fff; border: 1px solid <?= $puedeEliminar ? '#f5c6cb' : '#e5e7eb' ?>; border-radius: 10px; padding: 18px 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.04);">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap;">
                        <div>
                            <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                                <h3 style="margin: 0; font-size: 18px;">
                                    <a href="<?= site_url('proyecto/' . $idProyecto) ?>" style="color: #111827; text-decoration: none;">
                                        <?= esc($proy['titulo']) ?>
                                    </a>
                                </h3>
                                <span style="display: inline-block; padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; background-color: <?= $puedeEliminar ? '#f8d7da' : '#fff3cd' ?>; color: <?= $puedeEliminar ? '#842029' : '#664d03' ?>;">
                                    <?= $totalDenuncias ?> / <?= (int) $minDenuncias ?> <?= $totalDenuncias === 1 ? 'denuncia' : 'denuncias' ?>
                                </span>
                            </div>
                            <p style="margin: 6px 0 0; font-size: 13px; color: #6b7280;">
                                por <strong>@<?= esc($proy['autor']) ?></strong>
                                · publicado el <?= esc(date('d/m/Y', strtotime($proy['fecha_publicacion']))) ?>
                                <?php if (! empty($proy['ultima_denuncia'])): ?>
                                    · última denuncia: <?= esc(date('d/m/Y H:i', strtotime($proy['ultima_denuncia']))) ?>
                                <?php endif; ?>
                            </p>
                        </div>

                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <a href="<?= site_url('proyecto/' . $idProyecto) ?>" class="np-btn np-btn--borde" style="text-decoration: none;">
                                Ver proyecto
                            </a>

                            <?php if ($puedeEliminar): ?>
                                <form action="<?= site_url('Administrador/denuncias/eliminar/' . $idProyecto) ?>" method="POST"
                                      onsubmit="return confirm('¿Eliminar definitivamente el proyecto «<?= esc($proy['titulo'], 'js') ?>» por acumular <?= $totalDenuncias ?> denuncias? Esta acción no se puede deshacer.');"
                                      style="margin: 0;">
                                    <?= csrf_field() ?>
                                    <button type="submit" style="background-color: #dc3545; color: #fff; border: none; padding: 9px 16px; border-radius: 6px; font-weight: 600; cursor: pointer;">
                                        Eliminar proyecto
                                    </button>
                                </form>
                            <?php else: ?>
                                <button type="button" disabled title="Se requieren al menos <?= (int) $minDenuncias ?> denuncias para eliminar"
                                        style="background-color: #e5e7eb; color: #6b7280; border: 1px solid #d1d5db; padding: 9px 14px; border-radius: 6px; font-size: 13px; cursor: not-allowed;">
                                    Faltan <?= $faltantes ?> <?= $faltantes === 1 ? 'denuncia' : 'denuncias' ?> para eliminar
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>

                    <?php if (! empty($proy['denuncias'])): ?>
                        <details style="margin-top: 14px; border-top: 1px solid #f3f4f6; padding-top: 10px;">
                            <summary style="cursor: pointer; font-size: 13px; font-weight: 600; color: #374151;">
                                Ver detalle de denuncias (<?= count($proy['denuncias']) ?>)
                            </summary>
                            <ul style="list-style: none; padding: 0; margin: 10px 0 0; display: flex; flex-direction: column; gap: 8px;">
                                <?php foreach ($proy['denuncias'] as $den): ?>
                                    <li style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 10px 12px; font-size: 13px;">
                                        <div style="display: flex; justify-content: space-between; gap: 8px; flex-wrap: wrap;">
                                            <span>
                                                <strong>@<?= esc($den['alias'] ?? 'Cuenta eliminada') ?></strong>
                                                · <span style="color: #991b1b; font-weight: 600;"><?= esc($den['motivo']) ?></span>
                                            </span>
                                            <span style="color: #6b7280;">
                                                <?= ! empty($den['created_at']) ? esc(date('d/m/Y H:i', strtotime($den['created_at']))) : '' ?>
                                            </span>
                                        </div>
                                        <?php if (! empty($den['descripcion'])): ?>
                                            <p style="margin: 6px 0 0; color: #374151;"><?= nl2br(esc($den['descripcion'])) ?></p>
                                        <?php endif; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </details>
                    <?php endif; ?>
                </section>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</main>

<?= view('templates/footer') ?>
