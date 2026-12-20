<?php
$totalSol = count($solicitudes);
$pendientes = 0;
$cotizadas = 0;
$confirmadas = 0;
foreach ($solicitudes as $row) {
    $est = strtolower(trim((string) ($row['estado'] ?? '')));
    if ($est === 'contactar') $pendientes++;
    elseif ($est === 'cotizado' || $est === 'contactado') $cotizadas++;
    elseif ($est === 'confirmado') $confirmadas++;
}
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3">
                <h1 class="text-white mb-1"><i class="fas fa-plane-departure me-2"></i>Solicitudes de Vuelos</h1>
                <h6 class="text-white-50 mb-0">Gestiona cotizaciones, seguimiento de pasajeros y notificaciones por correo o WhatsApp</h6>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4">
            <!-- KPIs rápidos -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-lg-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small fw-semibold">Total Solicitudes</div>
                                <div class="fs-4 fw-bold" style="color:#0B4F6C;"><?= $totalSol ?></div>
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
                                <div class="fs-4 fw-bold text-info"><?= $cotizadas ?></div>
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
            <table id="tableSolicitudes" class="table table-striped table-bordered align-middle" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center">#</th>
                        <th>Pasajero</th>
                        <th>Cédula</th>
                        <th>Ruta y Fechas</th>
                        <th>Contacto</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($solicitudes as $s) :
                        $nombreCompleto = trim(($s['nombre'] ?? '') . ' ' . ($s['apellido'] ?? ''));
                        $regreso = (!empty($s['fecha_regreso']) && $s['fecha_regreso'] !== '0000-00-00') ? $s['fecha_regreso'] : 'Solo ida';
                        $telLimpio = preg_replace('/\D+/', '', (string) ($s['telefono'] ?? ''));
                        $waMsg = rawurlencode("Hola {$nombreCompleto}, te saludamos de Brisa & Destino respecto a tu solicitud de vuelo {$s['desde']} -> {$s['hacia']} ({$s['fecha_ida']}).");
                        $waUrl = $telLimpio !== '' ? 'https://wa.me/57' . $telLimpio . '?text=' . $waMsg : '';
                    ?>
                    <tr>
                        <td class="text-center fw-semibold"><?= (int) $s['id'] ?></td>
                        <td><?= esc($nombreCompleto) ?></td>
                        <td><?= esc($s['cedula']) ?></td>
                        <td>
                            <div class="fw-semibold" style="color:#0B4F6C;">
                                <?= esc(ucfirst((string) $s['desde'])) ?> <i class="fas fa-plane mx-1 text-info"></i> <?= esc(ucfirst((string) $s['hacia'])) ?>
                            </div>
                            <small class="text-muted">Ida: <?= esc($s['fecha_ida']) ?> &bull; Regreso: <?= esc($regreso) ?> &bull; <?= esc($s['cantidad_pasajeros']) ?> pas.</small>
                        </td>
                        <td>
                            <div><i class="fas fa-phone-alt text-muted me-1"></i><?= esc($s['telefono']) ?></div>
                            <small class="text-muted"><i class="fas fa-envelope me-1"></i><?= esc($s['correo']) ?></small>
                        </td>
                        <td class="text-center" style="min-width:155px;">
                            <select class="form-control form-control-sm"
                                data-id="<?= (int) $s['id'] ?>"
                                data-prev="<?= esc($s['estado']) ?>"
                                data-nombre="<?= esc($nombreCompleto) ?>"
                                data-correo="<?= esc($s['correo']) ?>"
                                data-desde="<?= esc($s['desde']) ?>"
                                data-hacia="<?= esc($s['hacia']) ?>"
                                data-ida="<?= esc($s['fecha_ida']) ?>"
                                data-regreso="<?= esc($regreso) ?>"
                                data-pasajeros="<?= esc($s['cantidad_pasajeros']) ?>"
                                onchange="abrirModalEstadoVuelo(this)">
                                <option value="Contactar" <?= $s['estado'] == 'Contactar' ? 'selected' : '' ?>>Contactar</option>
                                <option value="Cotizado" <?= $s['estado'] == 'Cotizado' ? 'selected' : '' ?>>Cotizado</option>
                                <option value="Contactado" <?= $s['estado'] == 'Contactado' ? 'selected' : '' ?>>Contactado</option>
                                <option value="Confirmado" <?= $s['estado'] == 'Confirmado' ? 'selected' : '' ?>>Confirmado</option>
                                <option value="Cancelado" <?= $s['estado'] == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                            </select>
                        </td>
                        <td class="text-center text-nowrap">
                            <button class="btn btn-primary btn-sm" onclick="openDetailsModal(<?= (int) $s['id'] ?>)" title="Ver tarjeta de vuelo">
                                <i class="fas fa-plane"></i>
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

    <!-- Modal Tarjeta de Detalle de Vuelo -->
    <div id="detailsModal" class="modal fade" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-ticket-alt me-2"></i>Detalle de Solicitud de Vuelo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4" id="modal-body-content"></div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Cambio de Estado y Cotización por Correo -->
    <div id="modalEstadoVuelo" class="modal fade" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-envelope-open-text me-2"></i>Actualizar estado y notificar al pasajero</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="frmEstadoVuelo">
                        <input type="hidden" id="vu_id" name="id">
                        <input type="hidden" id="vu_estado" name="estado">

                        <div class="alert alert-info py-2 px-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div>
                                <strong>Pasajero:</strong> <span id="vu_nombre_lbl"></span> (<span id="vu_correo_lbl"></span>)
                                <div class="small text-muted" id="vu_ruta_lbl"></div>
                            </div>
                            <span class="badge bg-primary px-3 py-2" id="vu_badge_lbl"></span>
                        </div>

                        <div class="mb-3">
                            <label for="vu_asunto" class="form-label fw-semibold">Asunto del correo</label>
                            <input type="text" class="form-control" id="vu_asunto" name="asunto" required>
                        </div>

                        <div class="mb-3">
                            <label for="vu_mensaje" class="form-label fw-semibold">Mensaje / Cotización (editable antes de enviar)</label>
                            <textarea class="form-control" id="vu_mensaje" name="mensaje" rows="6" required></textarea>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary px-4" id="btnGuardarEstadoVuelo">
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
    let selectVueloActivo = null;
    let vueloConfirmado = false;

    const plantillasVuelo = {
        'Contactar': {
            asunto: 'Solicitud de vuelo en revisión — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\nHemos recibido tu solicitud de vuelo (${d.desde} → ${d.hacia}) y un asesor de Brisa & Destino se pondrá en contacto contigo muy pronto con las mejores opciones disponibles.`
        },
        'Cotizado': {
            asunto: 'Cotización de tu vuelo disponible — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\nYa tenemos lista la cotización para tu vuelo ${d.desde} → ${d.hacia} (Ida: ${d.ida} | Regreso: ${d.regreso} | ${d.pasajeros} pasajero(s)).\n\nDetalles de la cotización:\n- Aerolínea / Horario: [Escribe aquí la opción]\n- Tarifa estimada: [Escribe aquí el valor]\n\nResponde a este correo o escríbenos por WhatsApp para reservar tus tiquetes.`
        },
        'Contactado': {
            asunto: 'Seguimiento a tu solicitud de vuelo — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\nGracias por atendernos. Dejamos constancia de nuestro contacto respecto a tu vuelo ${d.desde} → ${d.hacia}. Quedamos atentos a tu confirmación para continuar con la reserva.`
        },
        'Confirmado': {
            asunto: '¡Tu solicitud de vuelo ha sido Confirmada! — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\n¡Excelentes noticias! Tu vuelo ${d.desde} → ${d.hacia} ha sido CONFIRMADO por nuestro equipo de Brisa & Destino.\n\nPronto recibirás tu itinerario y recomendaciones de viaje. ¡Gracias por volar con nosotros!`
        },
        'Cancelado': {
            asunto: 'Actualización de tu solicitud de vuelo — Brisa & Destino',
            mensaje: (d) => `Hola ${d.nombre},\n\nTe informamos que tu solicitud de vuelo ${d.desde} → ${d.hacia} ha sido marcada como Cancelada. Si deseas cotizar en otra fecha o destino, estaremos encantados de ayudarte.`
        }
    };

    window.abrirModalEstadoVuelo = function(selectEl) {
        selectVueloActivo = selectEl;
        vueloConfirmado = false;

        const d = {
            id: selectEl.getAttribute('data-id'),
            nombre: selectEl.getAttribute('data-nombre') || 'Pasajero',
            correo: selectEl.getAttribute('data-correo') || '',
            desde: selectEl.getAttribute('data-desde') || '',
            hacia: selectEl.getAttribute('data-hacia') || '',
            ida: selectEl.getAttribute('data-ida') || '',
            regreso: selectEl.getAttribute('data-regreso') || 'Solo ida',
            pasajeros: selectEl.getAttribute('data-pasajeros') || '1',
            estado: selectEl.value
        };

        const tpl = plantillasVuelo[d.estado] || plantillasVuelo['Contactado'];
        document.getElementById('vu_id').value = d.id;
        document.getElementById('vu_estado').value = d.estado;
        document.getElementById('vu_nombre_lbl').textContent = d.nombre;
        document.getElementById('vu_correo_lbl').textContent = d.correo;
        document.getElementById('vu_ruta_lbl').textContent = `${d.desde.toUpperCase()} ✈ ${d.hacia.toUpperCase()} • Ida: ${d.ida} • Regreso: ${d.regreso} • ${d.pasajeros} pasajero(s)`;
        document.getElementById('vu_badge_lbl').textContent = 'Nuevo estado: ' + d.estado;
        document.getElementById('vu_asunto').value = tpl.asunto;
        document.getElementById('vu_mensaje').value = tpl.mensaje(d);

        const modalEl = document.getElementById('modalEstadoVuelo');
        new bootstrap.Modal(modalEl).show();
    };

    window.openDetailsModal = function(id) {
        let base_url = "<?= base_url() ?>";
        $.ajax({
            url: base_url + 'vuelos/getSolicitudDetails/' + id,
            type: 'get',
            dataType: 'json',
            success: function(r) {
                if (r.error) {
                    swal("Error", r.error, "error");
                    return;
                }
                const regreso = (r.fecha_regreso && r.fecha_regreso !== '0000-00-00') ? r.fecha_regreso : 'Solo ida';
                const nombre = ((r.nombre || '') + ' ' + (r.apellido || '')).trim();
                const telLimpio = String(r.telefono || '').replace(/\D+/g, '');
                const waUrl = telLimpio ? 'https://wa.me/57' + telLimpio + '?text=' + encodeURIComponent(`Hola ${nombre}, te contactamos de Brisa & Destino por tu solicitud de vuelo ${r.desde} -> ${r.hacia}.`) : '';

                const detailsHtml = `
                    <div class="p-4 rounded mb-3 text-white" style="background:linear-gradient(135deg,#083344 0%,#0E7490 100%);">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <small class="text-white-50 text-uppercase">Origen</small>
                                <h4 class="mb-0 fw-bold text-uppercase">${r.desde || ''}</h4>
                            </div>
                            <div class="text-center px-3">
                                <i class="fas fa-plane fa-2x text-info"></i>
                                <div class="small text-white-50">${r.cantidad_pasajeros || 1} pasajero(s)</div>
                            </div>
                            <div class="text-end">
                                <small class="text-white-50 text-uppercase">Destino</small>
                                <h4 class="mb-0 fw-bold text-uppercase">${r.hacia || ''}</h4>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="p-3 rounded border bg-light h-100">
                                <div class="small text-muted fw-semibold mb-2">FECHAS Y ESTADO</div>
                                <p class="mb-1"><strong>Fecha de ida:</strong> ${r.fecha_ida || '-'}</p>
                                <p class="mb-1"><strong>Fecha de regreso:</strong> ${regreso}</p>
                                <p class="mb-0"><strong>Estado actual:</strong> <span class="badge bg-primary">${r.estado || 'Contactar'}</span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded border bg-light h-100">
                                <div class="small text-muted fw-semibold mb-2">DATOS DEL PASAJERO</div>
                                <p class="mb-1"><strong>Nombre:</strong> ${nombre || '-'}</p>
                                <p class="mb-1"><strong>Cédula:</strong> ${r.cedula || '-'}</p>
                                <p class="mb-1"><strong>Teléfono:</strong> ${r.telefono || '-'}</p>
                                <p class="mb-0"><strong>Correo:</strong> ${r.correo || '-'}</p>
                            </div>
                        </div>
                    </div>
                    ${waUrl ? `<div class="mt-3 text-end"><a href="${waUrl}" target="_blank" rel="noopener noreferrer" class="btn btn-success"><i class="fab fa-whatsapp me-1"></i> Contactar por WhatsApp</a></div>` : ''}
                `;

                document.getElementById('modal-body-content').innerHTML = detailsHtml;
                $('#detailsModal').modal('show');
            },
            error: function() {
                swal("Error", "Error al cargar los detalles de la solicitud.", "error");
            }
        });
    };

    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('modalEstadoVuelo');
        if (!modalEl) return;

        modalEl.addEventListener('hidden.bs.modal', function() {
            if (!vueloConfirmado && selectVueloActivo) {
                selectVueloActivo.value = selectVueloActivo.getAttribute('data-prev');
            }
        });

        document.getElementById('frmEstadoVuelo').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnGuardarEstadoVuelo');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando...';

            const fd = new FormData(this);
            fetch('<?= base_url('vuelos/solicitud_update') ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    vueloConfirmado = true;
                    if (selectVueloActivo) {
                        selectVueloActivo.setAttribute('data-prev', document.getElementById('vu_estado').value);
                    }
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    swal(
                        res.email_sent ? 'Solicitud actualizada y correo enviado' : 'Solicitud actualizada',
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
