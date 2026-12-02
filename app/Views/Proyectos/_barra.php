<?php
/** Barra de progreso. Recibe $proy con: recaudado, dinero_conseguir, porcentaje */
helper('proyectos');
$cumplida = (float) $proy['porcentaje'] >= 100;
$ancho    = ancho_barra($proy['porcentaje']);
?>
<div class="np-progreso"
     data-barra-progreso
     data-meta="<?= (float) $proy['dinero_conseguir'] ?>"
     data-recaudado="<?= (float) $proy['recaudado'] ?>"
     data-porcentaje="<?= (float) $proy['porcentaje'] ?>">
    <div class="np-barra" role="progressbar" aria-label="Progreso de financiación"
         aria-valuemin="0" aria-valuemax="100" aria-valuenow="<?= (int) round(min(100, (float) $proy['porcentaje'])) ?>">
        <div class="np-barra__relleno<?= $cumplida ? ' np-barra__relleno--meta' : '' ?>"
             style="--ancho: <?= $ancho ?>%; width: <?= $ancho ?>%; transition: width 0.9s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.4s ease;"></div>
    </div>
    <div class="np-progreso__texto">
        <span><strong data-barra-recaudado><?= dinero($proy['recaudado']) ?></strong> de <?= dinero($proy['dinero_conseguir']) ?></span>
        <span class="np-progreso__pct" data-barra-pct><?= porcentaje_texto($proy['porcentaje']) ?>%</span>
    </div>
</div>
