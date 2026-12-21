<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h1 class="text-white mb-1"><i class="fas fa-file-invoice-dollar me-2"></i>Facturar Reservas y Pagos Wompi</h1>
                    <h6 class="text-white-50 mb-0">Gestiona facturas PDF, abonos, cobros en línea por Wompi y validación de depósitos</h6>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-light fw-semibold" href="<?= base_url('pagos/wompi') ?>">
                        <i class="fas fa-cog me-1"></i> Configurar Wompi
                    </a>
                </div>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4">
            <div class="d-flex flex-wrap justify-content-start gap-2 mb-3">
                <a class="btn btn-success" href="<?php echo base_url('reservas/crear') ?>" role="button">
                    <i class="fas fa-plus me-1"></i> Crear Reserva
                </a>
                <button class="btn btn-primary" onclick="abonar();" data-toggle="modal">
                    <i class="fas fa-hand-holding-usd me-1"></i> Abonar Manual
                </button>
            </div>
        </div>

        <div class="container-fluid px-4 dataTable-container mb-5">
            <table class="table table-striped table-bordered align-middle" style="width:100%" id="TableReservaTuristica">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Paquete</th>
                        <th>Fecha</th>
                        <th>Costo / Pagado</th>
                        <th>Pago Wompi</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservas as $reserva) :
                        $costo = (float) ($reserva['costo'] ?? 0);
                        $abono = (float) ($reserva['abono'] ?? 0);
                        $saldo = max(0, $costo - $abono);
                        $pagoW = $reserva['pago_wompi'] ?? null;
                        $estW = $pagoW ? strtoupper((string) $pagoW['estado']) : '';
                    ?>
                        <tr>
                            <td class="fw-semibold"><?= (int) $reserva['id']; ?></td>
                            <td>
                                <div class="fw-semibold"><?= esc($reserva['cliente_nombre']); ?></div>
                                <?php if (!empty($reserva['cliente_correo'])): ?>
                                    <small class="text-muted"><?= esc($reserva['cliente_correo']); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div><?= esc($reserva['paquete_nombre']); ?></div>
                                <small class="text-muted">Guía: <?= esc($reserva['guia_nombre']); ?></small>
                            </td>
                            <td class="text-nowrap"><?= esc($reserva['fecha_reserva']); ?></td>
                            <td class="text-nowrap">
                                <div><strong>Total:</strong> $<?= number_format($costo, 0, ',', '.'); ?></div>
                                <div class="small text-success"><strong>Pagado:</strong> $<?= number_format($abono, 0, ',', '.'); ?></div>
                                <?php if ($saldo > 0): ?>
                                    <div class="small text-danger"><strong>Saldo:</strong> $<?= number_format($saldo, 0, ',', '.'); ?></div>
                                <?php else: ?>
                                    <span class="badge bg-success">Pagado 100%</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($estW === 'APPROVED'): ?>
                                    <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i>Depositado (Wompi)</span>
                                    <div class="small text-muted mt-1">
                                        Tx: <code><?= esc($pagoW['wompi_tx_id'] ?? '') ?></code><br>
                                        <?= esc($pagoW['metodo_pago'] ?? '') ?> &bull; $<?= number_format((float) ($pagoW['monto_cop'] ?? 0), 0, ',', '.') ?>
                                    </div>
                                <?php elseif ($estW === 'PENDING'): ?>
                                    <span class="badge bg-warning text-dark"><i class="fas fa-clock me-1"></i>Enlace enviado (Pendiente)</span>
                                    <div class="small mt-1">
                                        <a href="<?= base_url('pagar/' . esc($pagoW['referencia'])) ?>" target="_blank" class="text-decoration-none">Ver link</a>
                                    </div>
                                <?php elseif ($estW === 'DECLINED' || $estW === 'VOIDED' || $estW === 'ERROR'): ?>
                                    <span class="badge bg-danger"><?= esc($estW) ?></span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Sin cobro online</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($reserva['estado'] == 'Reservado'): ?>
                                    <span class="badge bg-success"><?= esc($reserva['estado']); ?></span>
                                <?php else: ?>
                                    <span class="badge bg-danger"><?= esc($reserva['estado']); ?></span>
                                <?php endif; ?>
                            </td>
                            <td class="text-nowrap">
                                <a href="<?= base_url('reservas/generarFactura/' . $reserva['id']); ?>" class="btn btn-danger btn-sm" target="_blank" title="Ver / Descargar Factura PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                                <button type="button" class="btn btn-success btn-sm"
                                    onclick="abrirModalEnviarFactura(<?= (int) $reserva['id'] ?>, '<?= esc($reserva['cliente_nombre'], 'js') ?>', '<?= esc($reserva['cliente_correo'], 'js') ?>', '<?= esc($reserva['paquete_nombre'], 'js') ?>', <?= $costo ?>, <?= $abono ?>)"
                                    title="Enviar Factura PDF al correo del cliente">
                                    <i class="fas fa-envelope"></i>
                                </button>
                                <?php if ($reserva['estado'] == 'Reservado'): ?>
                                    <button type="button" class="btn btn-secondary btn-sm"
                                        onclick="abrirModalAsignarGuia(<?= (int) $reserva['id'] ?>, '<?= esc($reserva['cliente_nombre'], 'js') ?>', <?= (int) ($reserva['guia_id'] ?? 0) ?>)"
                                        title="Asignar o cambiar guía turístico">
                                        <i class="fas fa-user-tie"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if ($reserva['estado'] == 'Reservado' && $saldo > 0): ?>
                                    <button type="button" class="btn btn-primary btn-sm"
                                        onclick="abrirModalCobroWompi(<?= (int) $reserva['id'] ?>, '<?= esc($reserva['cliente_nombre'], 'js') ?>', '<?= esc($reserva['cliente_correo'], 'js') ?>', <?= $saldo ?>)"
                                        title="Generar y enviar enlace de pago Wompi">
                                        <i class="fas fa-credit-card"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if ($pagoW && $estW !== 'APPROVED'): ?>
                                    <button type="button" class="btn btn-info btn-sm text-white"
                                        onclick="verificarPagoWompi(<?= (int) $reserva['id'] ?>)"
                                        title="Verificar estado de pago en Wompi">
                                        <i class="fas fa-sync-alt"></i>
                                    </button>
                                <?php endif; ?>
                                <?php if ($reserva['estado'] == 'Reservado'): ?>
                                    <a href="<?= base_url('reservas/anular/' . $reserva['id']); ?>" class="btn btn-warning btn-sm" title="Anular reserva">
                                        <i class="fas fa-times"></i>
                                    </a>
                                <?php else: ?>
                                    <a href="<?= base_url('reservas/restaurar/' . $reserva['id']); ?>" class="btn btn-success btn-sm" title="Restaurar reserva">
                                        <i class="fas fa-redo"></i>
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Asignar / Cambiar Guía Turístico -->
    <div class="modal fade" id="ModalAsignarGuia" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-user-tie me-2"></i>Asignar / Cambiar Guía Turístico</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="frmAsignarGuia">
                        <input type="hidden" id="ag_reserva_id" name="reserva_id">
                        <div class="alert alert-info small py-2 mb-3">
                            <strong>Reserva #<span id="ag_reserva_lbl"></span></strong> &mdash; Cliente: <span id="ag_cliente_lbl"></span>
                        </div>
                        <div class="mb-3">
                            <label for="ag_guia_id" class="form-label fw-semibold">Selecciona el guía turístico</label>
                            <select class="form-control" id="ag_guia_id" name="guia_id">
                                <option value="0">Sin Guía</option>
                                <?php foreach (($guias ?? []) as $g): ?>
                                    <option value="<?= (int) $g['id'] ?>"><?= esc($g['nombre']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="ag_notificar" name="notificar_cliente" value="1" checked>
                            <label class="form-check-label" for="ag_notificar">Enviar correo al cliente con la factura PDF actualizada</label>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" id="btnGuardarGuia">
                                <i class="fas fa-save me-1"></i> Guardar Guía
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Enviar Factura PDF por Correo -->
    <div class="modal fade" id="ModalEnviarFactura" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-file-pdf me-2"></i>Enviar Factura PDF al Correo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="frmEnviarFactura">
                        <input type="hidden" id="ef_reserva_id" name="reserva_id">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="ef_correo" class="form-label fw-semibold">Correo destino *</label>
                                <input type="email" class="form-control" id="ef_correo" name="correo" required>
                            </div>
                            <div class="col-md-6">
                                <label for="ef_asunto" class="form-label fw-semibold">Asunto del correo *</label>
                                <input type="text" class="form-control" id="ef_asunto" name="asunto" required>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="ef_mensaje" class="form-label fw-semibold">Mensaje personalizado (editable antes de enviar)</label>
                            <textarea class="form-control" id="ef_mensaje" name="mensaje" rows="6" required></textarea>
                            <small class="text-muted">La factura en formato PDF se adjuntará automáticamente a este correo.</small>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success px-4" id="btnEnviarFacturaPdf">
                                <i class="fas fa-paper-plane me-1"></i> Enviar Factura PDF
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Enviar Cobro Wompi -->
    <div class="modal fade" id="ModalWompiCobro" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold"><i class="fas fa-credit-card me-2"></i>Enviar Enlace de Pago Wompi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="frmCobroWompi">
                        <input type="hidden" id="cw_reserva_id" name="reserva_id">
                        <div class="alert alert-info small py-2 mb-3">
                            <strong>Cliente:</strong> <span id="cw_cliente_lbl"></span><br>
                            <strong>Correo:</strong> <span id="cw_correo_lbl"></span>
                        </div>
                        <div class="mb-3">
                            <label for="cw_monto" class="form-label fw-semibold">Valor a cobrar ahora (COP)</label>
                            <input type="number" class="form-control" id="cw_monto" name="monto" min="1500" step="100" required>
                            <small class="text-muted">Puedes cobrar el saldo total o un abono parcial (mínimo $1.500 COP en Wompi).</small>
                        </div>
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" id="cw_enviar_correo" name="enviar_correo" value="1" checked>
                            <label class="form-check-label" for="cw_enviar_correo">Enviar enlace automáticamente al correo del cliente</label>
                        </div>
                        <div id="cw_resultado_link" style="display:none;" class="mb-3">
                            <label class="form-label small fw-semibold text-success">Enlace generado (listo para copiar):</label>
                            <div class="input-group">
                                <input type="text" class="form-control form-control-sm" id="cw_link_input" readonly>
                                <button type="button" class="btn btn-sm btn-outline-success" id="btnCopiarLinkWompi"><i class="fas fa-copy"></i></button>
                            </div>
                        </div>
                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                            <button type="submit" class="btn btn-primary" id="btnGenerarLinkWompi">
                                <i class="fas fa-paper-plane me-1"></i> Generar y Enviar Link
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal para abonar manual -->
    <div class="modal fade" id="ModalAbono" tabindex="-1" role="dialog" aria-labelledby="modalAbonoLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header" style="background-color: #0B4F6C; color:white">
                    <h5 class="modal-title" id="modalAbonoLabel">Abonar a Deuda (Manual)</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="frmAbono" autocomplete="off" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="clienteConDeuda">Selecciona un cliente con deuda</label>
                            <select name="clienteConDeuda" id="clienteConDeuda" class="form-control" required onchange="abonos()">
                                <option value="0">Seleccionar..</option>
                                <?php foreach ($reservas as $reserva) : ?>
                                    <?php if ($reserva['estado'] == "Reservado" && $reserva['costo'] > $reserva['abono']) : ?>
                                        <option value="<?= $reserva['id']; ?>" data-deuda="<?= $reserva['costo'] - $reserva['abono']; ?>">
                                            #<?= $reserva['id']; ?> - <?= esc($reserva['cliente_nombre']); ?> - Saldo: $<?= number_format($reserva['costo'] - $reserva['abono'], 0, ',', '.'); ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group mt-3">
                            <label for="valorAbono">Valor del abono</label>
                            <input type="number" name="valorAbono" id="valorAbono" class="form-control" placeholder="Ingresa el valor del abono">
                        </div>
                        <div id="errorMensaje" class="alert alert-danger mt-2" style="display:none;">
                            El abono no puede ser mayor a la deuda.
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">Guardar Abono</button>
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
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
    function abonar() {
        $("#ModalAbono").modal("show");
    }

    function abonos() {
        let deuda = parseFloat($('#clienteConDeuda option:selected').data('deuda'));
        document.getElementById('valorAbono').value = deuda || '';
    }

    function abrirModalAsignarGuia(reservaId, cliente, guiaActualId) {
        document.getElementById('ag_reserva_id').value = reservaId;
        document.getElementById('ag_reserva_lbl').textContent = reservaId;
        document.getElementById('ag_cliente_lbl').textContent = cliente;
        document.getElementById('ag_guia_id').value = String(guiaActualId || 0);
        new bootstrap.Modal(document.getElementById('ModalAsignarGuia')).show();
    }

    function abrirModalEnviarFactura(reservaId, cliente, correo, paquete, costo, abono) {
        const saldo = Math.max(0, costo - abono);
        const fmt = (v) => '$' + Math.round(v).toLocaleString('es-CO') + ' COP';
        document.getElementById('ef_reserva_id').value = reservaId;
        document.getElementById('ef_correo').value = correo || '';
        document.getElementById('ef_asunto').value = 'Factura de tu reserva #' + reservaId + ' (' + paquete + ') — Brisa & Destino';
        const textoSaldo = saldo <= 0
            ? `Te confirmamos que tu reserva se encuentra PAGADA AL 100% (${fmt(abono)}).`
            : `Valor total: ${fmt(costo)}\nValor abonado: ${fmt(abono)}\nSaldo pendiente: ${fmt(saldo)}`;
        document.getElementById('ef_mensaje').value =
            `Hola ${cliente},\n\nAdjunto encontrarás la factura en PDF correspondiente a tu reserva #${reservaId} del paquete turístico "${paquete}" en Brisa & Destino.\n\n${textoSaldo}\n\n¡Gracias por viajar con nosotros! Quedamos atentos ante cualquier inquietud.`;
        new bootstrap.Modal(document.getElementById('ModalEnviarFactura')).show();
    }

    function abrirModalCobroWompi(reservaId, cliente, correo, saldo) {
        document.getElementById('cw_reserva_id').value = reservaId;
        document.getElementById('cw_cliente_lbl').textContent = cliente;
        document.getElementById('cw_correo_lbl').textContent = correo || 'Sin correo registrado';
        document.getElementById('cw_monto').value = Math.round(saldo);
        document.getElementById('cw_resultado_link').style.display = 'none';
        new bootstrap.Modal(document.getElementById('ModalWompiCobro')).show();
    }

    function verificarPagoWompi(reservaId) {
        fetch('<?= base_url('pagos/wompi/verificar/') ?>' + reservaId, { method: 'POST' })
            .then(r => r.json())
            .then(res => {
                swal(res.ok ? 'Estado Wompi' : 'Aviso', res.message, res.ok ? 'info' : 'warning')
                    .then(() => { if (res.ok) location.reload(); });
            })
            .catch(() => swal('Error', 'No se pudo consultar Wompi.', 'error'));
    }

    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('frmAsignarGuia').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnGuardarGuia');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando...';

            const fd = new FormData(this);
            if (!document.getElementById('ag_notificar').checked) {
                fd.set('notificar_cliente', '0');
            }
            fetch('<?= base_url('reservas/asignarGuia') ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    const m = bootstrap.Modal.getInstance(document.getElementById('ModalAsignarGuia'));
                    if (m) m.hide();
                    swal('¡Guía actualizado!', res.message, 'success').then(() => location.reload());
                } else {
                    swal('Error', res.message || 'No se pudo actualizar el guía.', 'error');
                }
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = orig;
            });
        });

        document.getElementById('frmEnviarFactura').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnEnviarFacturaPdf');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Generando y enviando...';

            const fd = new FormData(this);
            fetch('<?= base_url('reservas/enviarFactura') ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    const m = bootstrap.Modal.getInstance(document.getElementById('ModalEnviarFactura'));
                    if (m) m.hide();
                    swal('¡Factura enviada!', res.message, 'success');
                } else {
                    swal('No se pudo enviar', res.message || 'Verifica la configuración de correo.', 'warning');
                }
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = orig;
            });
        });

        document.getElementById('frmCobroWompi').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnGenerarLinkWompi');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Generando...';

            const fd = new FormData(this);
            if (!document.getElementById('cw_enviar_correo').checked) {
                fd.set('enviar_correo', '0');
            }

            fetch('<?= base_url('pagos/wompi/enviar-enlace') ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    document.getElementById('cw_link_input').value = res.link_pago;
                    document.getElementById('cw_resultado_link').style.display = 'block';
                    swal(res.email_sent ? 'Enlace enviado' : 'Enlace generado', res.message, 'success');
                } else {
                    swal('Configura Wompi', res.message, 'warning');
                }
            })
            .catch(() => swal('Error', 'No se pudo generar el enlace Wompi.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = orig;
            });
        });

        document.getElementById('btnCopiarLinkWompi').addEventListener('click', function() {
            const val = document.getElementById('cw_link_input').value;
            navigator.clipboard.writeText(val).then(() => swal('Copiado', 'Enlace de pago copiado.', 'success'));
        });

        $('#frmAbono').submit(function(e) {
            e.preventDefault();
            let reservaId = $('#clienteConDeuda').val();
            let valorAbono = parseFloat($('#valorAbono').val());
            let deuda = parseFloat($('#clienteConDeuda option:selected').data('deuda'));

            if (valorAbono > deuda) {
                $('#errorMensaje').show();
                return;
            } else {
                $('#errorMensaje').hide();
            }

            $.ajax({
                url: '<?php echo base_url('reservas/abonar'); ?>',
                method: 'POST',
                data: { reserva_id: reservaId, abono: valorAbono },
                success: function(response) {
                    if (response.success) {
                        swal({ title: "Abono registrado", text: "Abono registrado correctamente", icon: "success", button: "OK" })
                            .then(() => location.reload());
                    } else {
                        swal({ title: "Error", text: "Ocurrió un error al registrar el abono", icon: "error", button: "OK" });
                    }
                },
                error: function() {
                    swal({ title: "Error", text: "Ocurrió un error al registrar el abono", icon: "error", button: "OK" });
                }
            });
        });
    });
</script>
