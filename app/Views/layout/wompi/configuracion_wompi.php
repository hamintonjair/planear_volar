<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3">
                <h1 class="text-white mb-1"><i class="fas fa-credit-card me-2"></i>Pasarela de Pagos Wompi</h1>
                <h6 class="text-white-50 mb-0">Configura tus llaves de Wompi (Pruebas o Producción) con cifrado AES-256 en base de datos</h6>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4 mb-5">
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card shadow-sm border-0">
                        <div class="card-header pv-card-header text-white">
                            <i class="fas fa-key me-2"></i>Llaves y Secretos de Integración Wompi
                        </div>
                        <div class="card-body">
                            <div class="alert alert-info small">
                                <i class="fas fa-lock me-1"></i>
                                La <strong>Llave privada</strong>, el <strong>Secreto de Eventos</strong> y el <strong>Secreto de Integridad</strong> se almacenan <strong>cifrados con AES-256-CBC</strong> en la base de datos y nunca se muestran en el navegador.
                            </div>

                            <form id="frmWompiConfig">
                                <div class="form-check form-switch mb-3">
                                    <input class="form-check-input" type="checkbox" id="wompi_activo" name="activo" value="1">
                                    <label class="form-check-label fw-semibold" for="wompi_activo">Activar pagos en línea con Wompi</label>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Ambiente</label>
                                    <select class="form-control" name="modo" id="wompi_modo">
                                        <option value="sandbox">Modo Pruebas (Sandbox — pub_test_ / prv_test_)</option>
                                        <option value="production">Modo Producción (Dinero real — pub_prod_ / prv_prod_)</option>
                                    </select>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Llave Pública (Public Key) *</label>
                                    <input type="text" class="form-control" name="public_key" id="wompi_public_key" placeholder="pub_test_... o pub_prod_..." required>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Llave Privada (Private Key — secreta)</label>
                                    <input type="password" class="form-control" name="private_key" id="wompi_private_key" placeholder="prv_test_... o prv_prod_...">
                                    <small class="text-muted" id="hintPrivate"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Secreto de Eventos (Events Secret — para Webhook)</label>
                                    <input type="password" class="form-control" name="events_secret" id="wompi_events_secret" placeholder="test_events_... o prod_events_...">
                                    <small class="text-muted" id="hintEvents"></small>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Secreto de Integridad (Integrity Secret — secreto) *</label>
                                    <input type="password" class="form-control" name="integrity_secret" id="wompi_integrity_secret" placeholder="test_integrity_... o prod_integrity_...">
                                    <small class="text-muted" id="hintIntegrity"></small>
                                </div>

                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="fas fa-shield-alt me-1"></i> Guardar Claves Cifradas
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-light fw-semibold">
                            <i class="fas fa-link me-2 text-primary"></i>URL de Eventos (Webhook) para Wompi
                        </div>
                        <div class="card-body">
                            <p class="small text-muted mb-2">
                                Copia esta URL y pégala en el panel de Wompi en <strong>Desarrollo: Programadores → Seguimiento de transacciones → URL de Eventos</strong>:
                            </p>
                            <div class="input-group mb-2">
                                <input type="text" class="form-control font-monospace small" id="wompiWebhookUrl" value="<?= base_url('wompi/webhook') ?>" readonly>
                                <button class="btn btn-outline-primary" type="button" id="btnCopiarWebhook">
                                    <i class="fas fa-copy"></i> Copiar
                                </button>
                            </div>
                            <small class="text-muted">Cuando un cliente realice el pago, Wompi notificará automáticamente a esta URL y tu módulo <strong>Facturar Reservas</strong> acreditará el depósito al instante.</small>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light fw-semibold">
                            <i class="fas fa-route me-2 text-primary"></i>Cómo funciona el flujo de cobro
                        </div>
                        <div class="card-body small text-muted">
                            <ol class="ps-3 mb-0">
                                <li class="mb-2">En <strong>Reservas</strong>, cuando confirmas la solicitud de un cliente, puedes crear su cliente y factura con 1 clic.</li>
                                <li class="mb-2">En <strong>Facturar Reservas</strong>, haces clic en el botón de <strong>Wompi</strong> para enviar al correo del cliente el enlace seguro de pago.</li>
                                <li class="mb-2">El cliente paga con PSE, Nequi, Bancolombia o Tarjeta desde su navegador.</li>
                                <li>Al aprobarse el pago, el abono se acredita automáticamente en <strong>Facturar Reservas</strong> mostrando el estado <strong>Aprobado</strong> y el ID de transacción.</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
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
document.addEventListener('DOMContentLoaded', function() {
    const baseUrl = '<?= rtrim(base_url(), '/') ?>/';

    function cargarWompi() {
        fetch(baseUrl + 'pagos/wompi/obtener')
            .then(r => r.json())
            .then(res => {
                if (!res.ok || !res.data) return;
                const d = res.data;
                document.getElementById('wompi_activo').checked = Number(d.activo) === 1;
                document.getElementById('wompi_modo').value = d.modo || 'sandbox';
                document.getElementById('wompi_public_key').value = d.public_key || '';
                document.getElementById('hintPrivate').innerHTML = d.has_private_key
                    ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Guardada y cifrada (' + (d.private_prefix || '') + '). Déjala vacía para conservarla.</span>'
                    : 'Pendiente por configurar.';
                document.getElementById('hintIntegrity').innerHTML = d.has_integrity_secret
                    ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Guardado y cifrado (' + (d.integrity_prefix || '') + '). Déjalo vacío para conservarlo.</span>'
                    : 'Requerido para firmar los cobros de Wompi Checkout (empieza por test_integrity_ o prod_integrity_).';
                document.getElementById('hintEvents').innerHTML = d.has_events_secret
                    ? '<span class="text-success"><i class="fas fa-check-circle me-1"></i>Guardado y cifrado (' + (d.events_prefix || '') + '). Déjalo vacío para conservarlo.</span>'
                    : 'Usado para validar la firma del Webhook (empieza por test_events_ o prod_events_).';
            });
    }

    document.getElementById('frmWompiConfig').addEventListener('submit', function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        fetch(baseUrl + 'pagos/wompi/guardar', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                swal(res.ok ? 'Guardado' : 'Error', res.message, res.ok ? 'success' : 'error');
                if (res.ok) {
                    document.getElementById('wompi_private_key').value = '';
                    document.getElementById('wompi_integrity_secret').value = '';
                    document.getElementById('wompi_events_secret').value = '';
                    cargarWompi();
                }
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'));
    });

    document.getElementById('btnCopiarWebhook').addEventListener('click', function() {
        const inp = document.getElementById('wompiWebhookUrl');
        navigator.clipboard.writeText(inp.value).then(() => {
            swal('Copiado', 'URL de Webhook copiada al portapapeles.', 'success');
        });
    });

    cargarWompi();
});
</script>
