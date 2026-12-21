<?php
$totalRes = count($reservas);
$pendientes = 0;
$enGestion = 0;
$confirmadas = 0;
foreach ($reservas as $r) {
    $est = strtolower(trim((string) ($r['estado'] ?? '')));
    if ($est === 'contactar') $pendientes++;
    elseif ($est === 'cotizado' || $est === 'contactado') $enGestion++;
    elseif ($est === 'confirmado') $confirmadas++;
}
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3">
                <h1 class="text-white mb-1"><i class="fas fa-suitcase-rolling me-2"></i>Reservas</h1>
                <h6 class="text-white-50 mb-0">Gestiona solicitudes de paquetes turísticos, cotizaciones y seguimiento por correo o WhatsApp</h6>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4">
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold">Total Reservas</div>
                                <div class="fs-4 fw-bold" style="color:#0B4F6C;"><?= $totalRes ?></div>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#e0f2fe;color:#0E7490;">
                                <i class="fas fa-list"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold">Por Contactar</div>
                                <div class="fs-4 fw-bold text-warning"><?= $pendientes ?></div>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#fef3c7;color:#d97706;">
                                <i class="fas fa-clock"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold">Cotizadas / En Gestión</div>
                                <div class="fs-4 fw-bold text-info"><?= $enGestion ?></div>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#cffafe;color:#0891b2;">
                                <i class="fas fa-paper-plane"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold">Confirmadas</div>
                                <div class="fs-4 fw-bold text-success"><?= $confirmadas ?></div>
                            </div>
                            <div class="rounded-circle d-flex align-items-center justify-content-center" style="width:44px;height:44px;background:#dcfce7;color:#16a34a;">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid px-4 dataTable-container mb-5">
            <table id="tableReservas" class="table table-striped table-bordered align-middle" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Cliente</th>
                        <th>Contacto</th>
                        <th>Paquete / Destino</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservas as $reserva) :
                        $nombreCompleto = trim(($reserva['nombre'] ?? '') . ' ' . ($reserva['apellidos'] ?? ''));
                        $paqueteNombre = (string) ($reserva['nombre_paquete'] ?? 'Paquete turístico');
                        $telLimpio = preg_replace('/\D+/', '', (string) ($reserva['telefono'] ?? ''));
                        $waMsg = rawurlencode("Hola {$nombreCompleto}, te saludamos de Brisa & Destino respecto a tu reserva para {$paqueteNombre}.");
                        $waUrl = ($telLimpio !== '' && $telLimpio !== '2147483647') ? 'https://wa.me/57' . $telLimpio . '?text=' . $waMsg : '';
                    ?>
                        <tr>
                            <td class="text-center fw-semibold"><?= (int) $reserva['id'] ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($nombreCompleto) ?></div>
                                <?php if (!empty($reserva['cedula'])): ?>
                                    <small class="text-muted">CC: <?= esc($reserva['cedula']) ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><i class="fas fa-phone-alt text-muted me-1"></i><?= esc($reserva['telefono']) ?></div>
                                <small class="text-muted"><i class="fas fa-envelope me-1"></i><?= esc($reserva['correo'] ?? '') ?></small>
                            </td>
                            <td>
                                <span class="badge px-3 py-2" style="background:#f0f9ff;color:#0B4F6C;border:1px solid #bae6fd;font-size:12.5px;">
                                    <i class="fas fa-map-marker-alt me-1"></i><?= esc($paqueteNombre) ?>
                                </span>
                            </td>
                            <td class="text-center" style="min-width:155px;">
                                <select class="form-control form-control-sm"
                                    data-id="<?= (int) $reserva['id'] ?>"
                                    data-prev="<?= esc($reserva['estado']) ?>"
                                    data-nombre="<?= esc($nombreCompleto) ?>"
                                    data-correo="<?= esc($reserva['correo'] ?? '') ?>"
                                    data-destino="<?= esc($paqueteNombre) ?>"
                                    data-ciudad="<?= esc($reserva['nombre_ciudad'] ?? '') ?>"
                                    data-estadia="<?= esc($reserva['tiempo_estadia'] ?? '') ?>"
                                    data-personas="<?= esc($reserva['cant_personas'] ?? '') ?>"
                                    data-costo="<?= isset($reserva['paquete_costo']) ? '$' . number_format((float) $reserva['paquete_costo'], 2, ',', '.') . ' COP' : '' ?>"
                                    data-descripcion="<?= esc($reserva['paquete_descripcion'] ?? '') ?>"
                                    onchange="abrirModalEstadoReserva(this)">
                                    <option value="Contactar" <?= $reserva['estado'] == 'Contactar' ? 'selected' : '' ?>>Contactar</option>
                                    <option value="Cotizado" <?= $reserva['estado'] == 'Cotizado' ? 'selected' : '' ?>>Cotizado</option>
                                    <option value="Contactado" <?= $reserva['estado'] == 'Contactado' ? 'selected' : '' ?>>Contactado</option>
                                    <option value="Confirmado" <?= $reserva['estado'] == 'Confirmado' ? 'selected' : '' ?>>Confirmado</option>
                                    <option value="Cancelado" <?= $reserva['estado'] == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                </select>
                            </td>
                            <td class="text-center text-nowrap">
                                <button type="button" class="btn btn-info btn-sm text-white"
                                    onclick="convertirAFactura(<?= (int) $reserva['id'] ?>, '<?= esc($nombreCompleto, 'js') ?>', '<?= esc($reserva['cedula'] ?? '', 'js') ?>')"
                                    title="Crear Cliente y Factura de Reserva">
                                    <i class="fas fa-file-invoice-dollar"></i>
                                </button>
                                <button type="button" class="btn btn-primary btn-sm"
                                    onclick="abrirModalEstadoReserva(this.closest('tr').querySelector('select'))"
                                    title="Enviar correo / cotización">
                                    <i class="fas fa-envelope"></i>
                                </button>
                                <?php if ($waUrl !== ''): ?>
                                    <a href="<?= esc($waUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-success btn-sm" title="Escribir por WhatsApp">
                                        <i class="fab fa-whatsapp"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Estado y Correo Personalizado para Reservas -->
    <div id="modalEstadoReserva" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-envelope-open-text me-2"></i>Actualizar estado de reserva y notificar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="frmEstadoReserva">
                        <input type="hidden" id="res_id" name="id">
                        <input type="hidden" id="res_estado" name="estado">
                        <input type="hidden" id="res_destino_nombre" name="destino_nombre">

                        <div class="alert alert-info py-2 px-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <strong>Cliente:</strong> <span id="res_nombre_lbl"></span> (<span id="res_correo_lbl"></span>)
                                <div class="small text-muted">Paquete / Destino: <strong id="res_destino_lbl"></strong></div>
                            </div>
                            <span class="badge bg-primary px-3 py-2" id="res_badge_lbl"></span>
                        </div>

                        <div class="mb-3">
                            <label for="res_asunto" class="form-label fw-semibold">Asunto del correo</label>
                            <input type="text" class="form-control" id="res_asunto" name="asunto" required>
                        </div>

                        <div class="mb-3">
                            <label for="res_mensaje" class="form-label fw-semibold">Mensaje personalizado (editable antes de enviar)</label>
                            <textarea class="form-control" id="res_mensaje" name="mensaje" rows="6" required></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary px-4" id="btnGuardarEstadoReserva">
                                <i class="fas fa-paper-plane me-1"></i> Guardar y enviar correo
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; <?= date('Y') ?> Brisa &amp; Destino — Todos los derechos reservados</div>
                <div>
                    <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="text-muted fw-semibold">Developer Jojama — Visite mi página web</a>
                </div>
            </div>
        </div>
    </footer>
</div>

<script>
(function() {
    let selectResActivo = null;
    let resConfirmado = false;
    const ofertasActivas = <?= json_encode($ofertasActivas ?? [], JSON_UNESCAPED_UNICODE) ?>;

    function textoOfertasActivas() {
        if (!ofertasActivas || !ofertasActivas.length) return '';
        let txt = '\n\nOferta promocional vigente:\n';
        ofertasActivas.forEach(function(o) {
            txt += `• ${o.nombre} (${o.descuento}${o.dirigido ? ' — ' + o.dirigido : ''}): ${o.descripcion}\n`;
        });
        return txt;
    }

    const plantillasReserva = {
        'Contactar': {
            asunto: 'Solicitud de reserva en revisión — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\nHemos recibido tu solicitud de reserva para "${d.destino}"${d.ciudad ? ' (' + d.ciudad + ')' : ''}. Un asesor de Brisa & Destino se pondrá en contacto contigo muy pronto para brindarte toda la información.`
        },
        'Cotizado': {
            asunto: 'Cotización oficial de tu paquete turístico — Brisa & Destino',
            mensaje: (d) => {
                let lineas = [
                    `Hola ${d.nombre},`,
                    '',
                    `Te compartimos la cotización oficial del paquete turístico "${d.destino}" en Brisa & Destino:`,
                    '',
                    `• Paquete: ${d.destino}`,
                    d.ciudad ? `• Destino / Ciudad: ${d.ciudad}` : null,
                    d.estadia ? `• Tiempo de estadía: ${d.estadia}` : null,
                    d.personas ? `• Capacidad: ${d.personas}` : null,
                    d.costo ? `• Valor del paquete: ${d.costo}` : null,
                ].filter(Boolean).join('\n');

                if (d.descripcion) {
                    lineas += `\n\nDetalles y lo que incluye el paquete:\n${d.descripcion}`;
                }
                lineas += textoOfertasActivas();
                lineas += `\n\nResponde a este correo o contáctanos por WhatsApp para separar tu cupo y definir las fechas de viaje.`;
                return lineas;
            }
        },
        'Contactado': {
            asunto: 'Seguimiento a tu reserva — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\nGracias por conversar con nuestro equipo sobre tu viaje "${d.destino}"${d.costo ? ' (Valor: ' + d.costo + ')' : ''}. Quedamos atentos a tu confirmación para formalizar la reserva.`
        },
        'Confirmado': {
            asunto: '¡Tu reserva ha sido Confirmada! — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\n¡Felicitaciones! Tu reserva para "${d.destino}"${d.ciudad ? ' (' + d.ciudad + ')' : ''} ha sido CONFIRMADA en Brisa & Destino.\n${d.estadia ? '• Estadía: ' + d.estadia + '\n' : ''}${d.personas ? '• Pasajeros: ' + d.personas + '\n' : ''}${d.costo ? '• Valor: ' + d.costo + '\n' : ''}\nMuy pronto te enviaremos tu itinerario y recomendaciones de viaje. ¡Gracias por viajar con nosotros!`
        },
        'Cancelado': {
            asunto: 'Actualización de tu reserva — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\nTe informamos que tu solicitud de reserva para "${d.destino}" ha sido marcada como Cancelada. Si deseas reprogramar o explorar otros destinos, estaremos encantados de ayudarte.`
        }
    };

    window.convertirAFactura = function(reservaId, nombre, cedulaActual) {
        swal({
            title: 'Crear Cliente y Factura',
            text: 'Cliente: ' + nombre + (cedulaActual ? ' (Cédula: ' + cedulaActual + ')' : '\nIngresa la cédula del cliente (si no la registró en la solicitud):'),
            content: cedulaActual ? undefined : {
                element: 'input',
                attributes: {
                    placeholder: 'Número de cédula del cliente',
                    type: 'text',
                },
            },
            buttons: ['Cancelar', 'Crear Factura'],
        }).then((val) => {
            if (val === null || val === false) return;
            const cedulaFinal = cedulaActual || (typeof val === 'string' ? val.trim() : '');
            const fd = new FormData();
            fd.append('cedula', cedulaFinal);
            fetch('<?= base_url('reservas/convertir-factura/') ?>' + reservaId, {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    swal('¡Factura creada!', res.message, 'success').then(() => {
                        window.location.href = res.redirect_url;
                    });
                } else {
                    swal('Error', res.message || 'No se pudo crear la factura.', 'error');
                }
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'));
        });
    };

    window.abrirModalEstadoReserva = function(selectEl) {
        selectResActivo = selectEl;
        resConfirmado = false;

        const d = {
            id: selectEl.getAttribute('data-id'),
            nombre: selectEl.getAttribute('data-nombre') || 'Cliente',
            correo: selectEl.getAttribute('data-correo') || '',
            destino: selectEl.getAttribute('data-destino') || 'Paquete turístico',
            ciudad: selectEl.getAttribute('data-ciudad') || '',
            estadia: selectEl.getAttribute('data-estadia') || '',
            personas: selectEl.getAttribute('data-personas') || '',
            costo: selectEl.getAttribute('data-costo') || '',
            descripcion: selectEl.getAttribute('data-descripcion') || '',
            estado: selectEl.value
        };

        const tpl = plantillasReserva[d.estado] || plantillasReserva['Contactado'];
        document.getElementById('res_id').value = d.id;
        document.getElementById('res_estado').value = d.estado;
        document.getElementById('res_destino_nombre').value = d.destino;
        document.getElementById('res_nombre_lbl').textContent = d.nombre;
        document.getElementById('res_correo_lbl').textContent = d.correo || 'Sin correo';
        document.getElementById('res_destino_lbl').textContent = d.destino + (d.costo ? ' — ' + d.costo : '');
        document.getElementById('res_badge_lbl').textContent = 'Nuevo estado: ' + d.estado;
        document.getElementById('res_asunto').value = tpl.asunto;
        document.getElementById('res_mensaje').value = tpl.mensaje(d);

        new bootstrap.Modal(document.getElementById('modalEstadoReserva')).show();
    };

    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('modalEstadoReserva');
        if (!modalEl) return;

        modalEl.addEventListener('hidden.bs.modal', function() {
            if (!resConfirmado && selectResActivo) {
                selectResActivo.value = selectResActivo.getAttribute('data-prev');
            }
        });

        document.getElementById('frmEstadoReserva').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnGuardarEstadoReserva');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando...';

            const fd = new FormData(this);
            fetch('<?= base_url('reservas/update') ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    resConfirmado = true;
                    if (selectResActivo) {
                        selectResActivo.setAttribute('data-prev', document.getElementById('res_estado').value);
                    }
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    swal(
                        res.email_sent ? 'Reserva actualizada y correo enviado' : 'Reserva actualizada',
                        res.message,
                        res.email_sent ? 'success' : 'info'
                    ).then(() => location.reload());
                } else {
                    swal('Error', res.message || 'No se pudo actualizar.', 'error');
                }
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = orig;
            });
        });
    });
})();
</script>
