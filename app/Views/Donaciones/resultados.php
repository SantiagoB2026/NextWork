<?= view('templates/header') ?>
<?php
helper('proyectos');

$estado             = (string) ($donacion['estado'] ?? '');
$esPendiente        = in_array($estado, ['pending', 'in_process', 'pendiente'], true);
$recaudadoInicial   = (float) ($recaudadoAnterior ?? $proyecto['recaudado']);
$porcentajeInicial  = (float) ($porcentajeAnterior ?? $proyecto['porcentaje']);

$proyBarraInicial = array_merge($proyecto, [
    'recaudado'  => $recaudadoInicial,
    'porcentaje' => $porcentajeInicial,
]);
?>

<main class="np-page np-page--angosta">
    <div class="np-panel">
        <div id="estadoPagoBox">
            <?php if (! empty($pagoAutorizado)): ?>
                <h1 class="np-detalle__titulo" id="estadoPagoTitulo">¡Donación aprobada!</h1>
                <p id="estadoPagoMensaje">Tu aporte #<?= esc($donacion['id_donacion']) ?> fue completado y autorizado por Mercado Pago.</p>
            <?php elseif ($esPendiente): ?>
                <h1 class="np-detalle__titulo" id="estadoPagoTitulo">Pago pendiente de autorización</h1>
                <p id="estadoPagoMensaje">Estamos esperando que Mercado Pago complete y autorice tu pago. La barra se llenará automáticamente al acreditarse.</p>
            <?php else: ?>
                <h1 class="np-detalle__titulo" id="estadoPagoTitulo">El pago no se aprobó</h1>
                <p id="estadoPagoMensaje">No se acreditó el pago, por lo que no se sumó a la barra del proyecto. Podés intentarlo de nuevo con otro medio de pago.</p>
            <?php endif; ?>
        </div>

        <p>Total de este aporte: <strong><?= dinero((float) $donacion['monto']) ?></strong></p>

        <div style="margin: 18px 0;">
            <?= view('Proyectos/_barra', ['proy' => $proyBarraInicial]) ?>
        </div>

        <a class="np-btn np-btn--verde" href="<?= site_url('proyecto/' . (int) $donacion['id_proyecto']) ?>">
            Volver al proyecto
        </a>
    </div>
</main>

<style>
    .np-barra {
        background-color: #e5e7eb;
        border-radius: 999px;
        overflow: hidden;
        height: 14px;
    }
    .np-barra__relleno {
        background-color: #22c55e;
        height: 100%;
        width: var(--ancho, 0%);
        transition: width 0.9s cubic-bezier(0.22, 1, 0.36, 1), background-color 0.4s ease;
    }
    .np-barra__relleno--meta {
        background-color: #16a34a;
    }
</style>

<script>
    (function () {
        var contenedor = document.querySelector('[data-barra-progreso]');
        if (!contenedor) return;

        var relleno    = contenedor.querySelector('.np-barra__relleno');
        var barra      = contenedor.querySelector('.np-barra');
        var txtRecaud  = contenedor.querySelector('[data-barra-recaudado]');
        var txtPct     = contenedor.querySelector('[data-barra-pct]');
        var tituloEl   = document.getElementById('estadoPagoTitulo');
        var mensajeEl  = document.getElementById('estadoPagoMensaje');

        var idDonacion         = <?= (int) $donacion['id_donacion'] ?>;
        var paymentId          = <?= json_encode((string) ($paymentId ?? '')) ?>;
        var urlEstado          = <?= json_encode(site_url('pagos/estado/' . (int) $donacion['id_donacion'])) ?>;
        var pagoAutorizado     = <?= ! empty($pagoAutorizado) ? 'true' : 'false' ?>;
        var esPendiente        = <?= $esPendiente ? 'true' : 'false' ?>;
        var recaudadoInicial   = <?= json_encode($recaudadoInicial) ?>;
        var recaudadoObjetivo  = <?= json_encode((float) $proyecto['recaudado']) ?>;
        var porcentajeObjetivo = <?= json_encode((float) $proyecto['porcentaje']) ?>;
        var anchoObjetivo      = <?= json_encode(ancho_barra($proyecto['porcentaje'])) ?>;

        function formatearDinero(valor) {
            var num = Number(valor) || 0;
            var decimales = Math.abs(num % 1) < 0.001 ? 0 : 2;
            return '$' + num.toLocaleString('es-AR', {
                minimumFractionDigits: decimales,
                maximumFractionDigits: decimales
            });
        }

        function formatearPorcentaje(valor) {
            var num = Math.round((Number(valor) || 0) * 10) / 10;
            return num.toLocaleString('es-AR', {
                minimumFractionDigits: 0,
                maximumFractionDigits: 1
            }) + '%';
        }

        function animarNumero(el, desde, hasta, duracion, formateador) {
            if (!el) return;
            var inicio = performance.now();
            function paso(ahora) {
                var t = Math.min(1, (ahora - inicio) / duracion);
                var ease = 1 - Math.pow(1 - t, 3);
                el.textContent = formateador(desde + (hasta - desde) * ease);
                if (t < 1) {
                    requestAnimationFrame(paso);
                } else {
                    el.textContent = formateador(hasta);
                }
            }
            requestAnimationFrame(paso);
        }

        function llenarBarritaVerde(desdeRecaudado, hastaRecaudado, hastaPct, ancho) {
            var pctVisual = Math.min(100, Math.max(0, parseFloat(ancho) || 0));
            requestAnimationFrame(function () {
                setTimeout(function () {
                    if (relleno) {
                        relleno.style.setProperty('--ancho', pctVisual + '%');
                        relleno.style.width = pctVisual + '%';
                        if (hastaPct >= 100) {
                            relleno.classList.add('np-barra__relleno--meta');
                        }
                    }
                    if (barra) {
                        barra.setAttribute('aria-valuenow', String(Math.round(pctVisual)));
                    }
                    animarNumero(txtRecaud, desdeRecaudado, hastaRecaudado, 850, formatearDinero);
                    animarNumero(txtPct, parseFloat(contenedor.dataset.porcentaje) || 0, hastaPct, 850, formatearPorcentaje);
                    contenedor.dataset.recaudado  = String(hastaRecaudado);
                    contenedor.dataset.porcentaje = String(hastaPct);
                }, 120);
            });
        }

        // 1. Si Mercado Pago ya completó y autorizó el pago, llenamos la barrita verde inmediatamente al cargar
        if (pagoAutorizado) {
            llenarBarritaVerde(recaudadoInicial, recaudadoObjetivo, porcentajeObjetivo, anchoObjetivo);
            return;
        }

        // 2. Si el pago quedó pendiente, consultamos periódicamente vía SDK hasta que Mercado Pago lo autorice
        if (esPendiente) {
            var intentos = 0;
            var maxIntentos = 30;
            var timer = setInterval(function () {
                intentos++;
                if (intentos > maxIntentos) {
                    clearInterval(timer);
                    return;
                }

                var query = paymentId ? ('?payment_id=' + encodeURIComponent(paymentId)) : '';
                fetch(urlEstado + query, { headers: { 'Accept': 'application/json' } })
                    .then(function (resp) { return resp.ok ? resp.json() : null; })
                    .then(function (data) {
                        if (!data) return;

                        if (data.autorizado) {
                            clearInterval(timer);
                            if (tituloEl) tituloEl.textContent = '¡Donación aprobada!';
                            if (mensajeEl) {
                                mensajeEl.textContent = 'Tu aporte #' + idDonacion + ' fue completado y autorizado por Mercado Pago.';
                            }
                            llenarBarritaVerde(
                                parseFloat(contenedor.dataset.recaudado) || recaudadoInicial,
                                data.recaudado,
                                data.porcentaje,
                                data.ancho
                            );
                        } else if (data.estado === 'rejected' || data.estado === 'cancelled') {
                            clearInterval(timer);
                            if (tituloEl) tituloEl.textContent = 'El pago no se aprobó';
                            if (mensajeEl) {
                                mensajeEl.textContent = 'No se acreditó el pago, por lo que no se sumó a la barra del proyecto.';
                            }
                        }
                    })
                    .catch(function () {
                        // Reintenta en el próximo intervalo
                    });
            }, 4000);
        }
    })();
</script>

<?= view('templates/footer') ?>
