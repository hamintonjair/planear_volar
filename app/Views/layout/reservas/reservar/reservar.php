<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h1 class="text-white mb-1"><i class="fas fa-calendar-plus me-2"></i>Crear Reserva Presencial / Telefónica</h1>
                    <h6 class="text-white-50 mb-0">Registra la reserva de contado o con abono, recibe el pago en oficina o envía el enlace de pago Wompi al correo</h6>
                </div>
                <div>
                    <a class="btn btn-light fw-semibold" href="<?= base_url('reservas/hotel') ?>">
                        <i class="fas fa-arrow-left me-1"></i> Volver a Facturar Reservas
                    </a>
                </div>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4 mb-5">
            <form id="crearReservaForm">
                <input type="hidden" id="valor" name="valor" value="0">

                <div class="row g-4">
                    <!-- Columna izquierda: Datos de la reserva -->
                    <div class="col-lg-7">
                        <div class="card border-0 shadow-sm" style="border-radius:14px;">
                            <div class="card-header bg-white py-3 border-bottom">
                                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-suitcase-rolling me-2 text-primary"></i>Datos de la Reserva</h5>
                            </div>
                            <div class="card-body p-4">
                                <p class="small text-muted mb-3">Todos los campos marcados con (<span class="text-danger">*</span>) son obligatorios.</p>

                                <div class="mb-3">
                                    <label for="cliente_id" class="form-label fw-semibold">Cliente <span class="text-danger">*</span></label>
                                    <select class="form-control" id="cliente_id" name="cliente_id" required>
                                        <option value="0">Seleccionar cliente...</option>
                                        <?php foreach ($clientes as $cliente) : ?>
                                            <option value="<?= (int) $cliente['id']; ?>">
                                                <?= esc(trim(($cliente['nombre'] ?? '') . ' ' . ($cliente['apellidos'] ?? ''))); ?>
                                                <?= !empty($cliente['cedula']) ? ' — CC ' . esc($cliente['cedula']) : ''; ?>
                                                <?= !empty($cliente['correo']) ? ' (' . esc($cliente['correo']) . ')' : ''; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="paquete_id" class="form-label fw-semibold">Paquete Turístico <span class="text-danger">*</span></label>
                                    <select class="form-control" id="paquete_id" name="paquete_id" required>
                                        <option value="0">Seleccionar paquete...</option>
                                        <?php foreach ($paquetes as $paquete) : ?>
                                            <option value="<?= (int) $paquete['id']; ?>" data-costo="<?= (float) ($paquete['costo'] ?? 0); ?>">
                                                <?= esc($paquete['nombre_paquete']); ?> — $<?= number_format((float) ($paquete['costo'] ?? 0), 0, ',', '.'); ?> COP
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label fw-semibold">Descripción del paquete</label>
                                    <textarea name="descripcion" id="descripcion" class="form-control bg-light" rows="4" placeholder="Al seleccionar un paquete aparecerá su descripción..." readonly></textarea>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="guia_id" class="form-label fw-semibold">Guía Turístico</label>
                                        <select class="form-control" id="guia_id" name="guia_id">
                                            <option value="0">Sin Guía</option>
                                            <?php foreach ($guias as $guia) : ?>
                                                <option value="<?= (int) $guia['id']; ?>"><?= esc($guia['nombre']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="fecha_reserva" class="form-label fw-semibold">Fecha de Reserva <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" id="fecha_reserva" name="fecha_reserva" value="<?= date('Y-m-d'); ?>" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Columna derecha: Pago, Abono y Modalidad de Cobro -->
                    <div class="col-lg-5">
                        <div class="card border-0 shadow-sm" style="border-radius:14px;">
                            <div class="card-header bg-white py-3 border-bottom">
                                <h5 class="mb-0 fw-bold text-dark"><i class="fas fa-cash-register me-2 text-success"></i>Pago y Facturación</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="mb-3">
                                    <label for="costo" class="form-label fw-semibold">Costo Total del Paquete (COP)</label>
                                    <input type="text" class="form-control form-control-lg fw-bold text-primary bg-light" id="costo" name="costo" placeholder="$0" readonly>
                                </div>

                                <div class="mb-3">
                                    <label for="tipo_pago" class="form-label fw-semibold">Tipo de pago <span class="text-danger">*</span></label>
                                    <select class="form-control" id="tipo_pago" name="tipo_pago" required onchange="actualizarResumenReserva()">
                                        <option value="">Seleccionar...</option>
                                        <option value="contado">Contado (Pago del 100%)</option>
                                        <option value="abono">Abono (Pago parcial y saldo pendiente)</option>
                                    </select>
                                </div>

                                <div class="mb-3" id="abono_container" style="display: none;">
                                    <label for="abono" class="form-label fw-semibold">Valor del abono inicial (COP) <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="abono" name="abono" min="1500" step="100" placeholder="Ej: 500000" oninput="actualizarResumenReserva()">
                                    <small class="text-muted">El valor restante quedará como saldo pendiente para futuros abonos o pago final.</small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">¿Cómo realizará el pago el cliente? <span class="text-danger">*</span></label>
                                    <div class="d-grid gap-2">
                                        <label class="border rounded-3 p-3 d-flex align-items-start gap-2" style="cursor:pointer;background:#f0f9ff;border-color:#bae6fd !important;">
                                            <input class="form-check-input mt-1" type="radio" name="modalidad_cobro" id="mod_wompi" value="wompi" <?= !empty($wompi_activo) ? 'checked' : ''; ?> onchange="toggleModalidadCobro()">
                                            <div>
                                                <div class="fw-bold text-primary"><i class="fas fa-credit-card me-1"></i> Enviar link de pago Wompi al correo</div>
                                                <div class="small text-muted">Ideal si el cliente llamó o quiere pagar en línea. Se genera el link por el valor exacto (contado o abono) y al pagar recibe su factura PDF.</div>
                                            </div>
                                        </label>
                                        <label class="border rounded-3 p-3 d-flex align-items-start gap-2" style="cursor:pointer;background:#f8fafc;">
                                            <input class="form-check-input mt-1" type="radio" name="modalidad_cobro" id="mod_presencial" value="presencial" <?= empty($wompi_activo) ? 'checked' : ''; ?> onchange="toggleModalidadCobro()">
                                            <div>
                                                <div class="fw-bold text-success"><i class="fas fa-hand-holding-usd me-1"></i> Pago recibido ahora en oficina (Presencial)</div>
                                                <div class="small text-muted">Acredita el pago de inmediato (Efectivo, Transferencia o Datáfono) y genera la factura PDF.</div>
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div id="bloque_presencial" style="display: <?= empty($wompi_activo) ? 'block' : 'none'; ?>;">
                                    <div class="mb-3">
                                        <label for="metodo_presencial" class="form-label fw-semibold">Medio de pago recibido</label>
                                        <select class="form-control" id="metodo_presencial" name="metodo_presencial">
                                            <option value="Efectivo">Efectivo en oficina</option>
                                            <option value="Transferencia Bancaria">Transferencia Bancaria / Nequi / Daviplata</option>
                                            <option value="Datáfono / Tarjeta">Datáfono / Tarjeta</option>
                                        </select>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="enviar_factura" name="enviar_factura" value="1" checked>
                                        <label class="form-check-label small" for="enviar_factura">Enviar Factura PDF al correo del cliente automáticamente</label>
                                    </div>
                                </div>

                                <!-- Resumen en vivo -->
                                <div class="rounded-3 p-3 mb-3" style="background:#f8fafc;border:1px solid #e2e8f0;">
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-muted">Total paquete:</span>
                                        <strong id="res_total">$0</strong>
                                    </div>
                                    <div class="d-flex justify-content-between small mb-1">
                                        <span class="text-muted" id="res_ahora_lbl">Valor a cobrar ahora:</span>
                                        <strong class="text-primary" id="res_ahora">$0</strong>
                                    </div>
                                    <div class="d-flex justify-content-between small pt-1 border-top">
                                        <span class="text-muted">Saldo pendiente:</span>
                                        <strong class="text-danger" id="res_saldo">$0</strong>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-success btn-lg w-100 fw-semibold" id="btnRegistrarReserva">
                                    <i class="fas fa-check-circle me-1"></i> Registrar Reserva
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </main>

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
    function fmtCop(v) {
        return '$' + Math.round(Number(v) || 0).toLocaleString('es-CO') + ' COP';
    }

    function toggleModalidadCobro() {
        const esPresencial = document.getElementById('mod_presencial').checked;
        document.getElementById('bloque_presencial').style.display = esPresencial ? 'block' : 'none';
        const btn = document.getElementById('btnRegistrarReserva');
        if (esPresencial) {
            btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Registrar Reserva y Facturar';
        } else {
            btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Crear Reserva y Enviar Link Wompi';
        }
        actualizarResumenReserva();
    }

    function actualizarResumenReserva() {
        const total = parseFloat(document.getElementById('valor').value) || 0;
        const tipo = document.getElementById('tipo_pago').value;
        const abonoCont = document.getElementById('abono_container');
        const abonoInput = document.getElementById('abono');

        let ahora = 0;
        if (tipo === 'abono') {
            abonoCont.style.display = 'block';
            abonoInput.required = true;
            ahora = parseFloat(abonoInput.value) || 0;
        } else if (tipo === 'contado') {
            abonoCont.style.display = 'none';
            abonoInput.required = false;
            ahora = total;
        } else {
            abonoCont.style.display = 'none';
            abonoInput.required = false;
            ahora = 0;
        }

        const saldo = Math.max(0, total - ahora);
        document.getElementById('res_total').textContent = fmtCop(total);
        document.getElementById('res_ahora').textContent = fmtCop(ahora);
        document.getElementById('res_saldo').textContent = saldo > 0 ? fmtCop(saldo) : 'Pagado 100%';
    }

    document.addEventListener('DOMContentLoaded', function () {
        toggleModalidadCobro();
    });
</script>
