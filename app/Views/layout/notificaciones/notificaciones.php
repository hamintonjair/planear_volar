<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3">
                <h1 class="text-white mb-1"><i class="fas fa-envelope-open-text me-2"></i>Configuración de Correo Electrónico</h1>
                <h6 class="text-white-50 mb-0">Administra tus cuentas de envío automático (Brevo API, Resend API o SMTP)</h6>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4 mb-5">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="card shadow-sm border-0">
                        <div class="card-header pv-card-header text-white d-flex justify-content-between align-items-center">
                            <span id="formCorreoTitle"><i class="fas fa-plus-circle me-2"></i>Nueva Cuenta de Correo</span>
                            <button type="button" class="btn btn-sm btn-light" id="btnLimpiarCorreo" style="display:none;">Cancelar edición</button>
                        </div>
                        <div class="card-body">
                            <form id="frmCorreoConfig">
                                <input type="hidden" name="id" id="correo_id">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nombre / Etiqueta</label>
                                    <input type="text" class="form-control" name="etiqueta" id="correo_etiqueta" placeholder="Ej: Brevo Producción" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Proveedor</label>
                                    <select class="form-control" name="proveedor" id="correo_proveedor">
                                        <option value="brevo">Brevo API (Recomendado en la nube)</option>
                                        <option value="resend">Resend API (Recomendado en la nube)</option>
                                        <option value="smtp">SMTP Tradicional</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Correo Remitente *</label>
                                    <input type="email" class="form-control" name="remitente_correo" id="correo_remitente" placeholder="notificaciones@tudominio.com" required>
                                    <small class="text-muted">En Brevo/Resend debe ser un remitente verificado en tu cuenta.</small>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Nombre Remitente</label>
                                    <input type="text" class="form-control" name="remitente_nombre" id="correo_nombre" value="Brisa & Destino">
                                </div>

                                <div id="bloqueApiKey" class="mb-3">
                                    <label class="form-label fw-semibold">API Key</label>
                                    <input type="password" class="form-control" name="api_key" id="correo_api_key" placeholder="xkeysib-... o re_...">
                                    <small class="text-muted" id="apiKeyHint">Deja vacío al editar si deseas conservar la clave actual.</small>
                                </div>

                                <div id="bloqueSmtp" style="display:none;">
                                    <div class="row">
                                        <div class="col-md-8 mb-3">
                                            <label class="form-label fw-semibold">Servidor SMTP (Host)</label>
                                            <input type="text" class="form-control" name="smtp_host" id="correo_smtp_host" placeholder="smtp.gmail.com">
                                        </div>
                                        <div class="col-md-4 mb-3">
                                            <label class="form-label fw-semibold">Puerto</label>
                                            <input type="number" class="form-control" name="smtp_port" id="correo_smtp_port" value="587">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Usuario SMTP</label>
                                            <input type="text" class="form-control" name="smtp_user" id="correo_smtp_user">
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label fw-semibold">Contraseña SMTP</label>
                                            <input type="password" class="form-control" name="smtp_pass" id="correo_smtp_pass" placeholder="App Password">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Cifrado</label>
                                        <select class="form-control" name="smtp_crypto" id="correo_smtp_crypto">
                                            <option value="tls">TLS (587)</option>
                                            <option value="ssl">SSL (465)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-check mb-3">
                                    <input class="form-check-input" type="checkbox" id="correo_predeterminada" name="es_predeterminada" value="1" checked>
                                    <label class="form-check-label" for="correo_predeterminada">Usar como cuenta predeterminada</label>
                                </div>

                                <button type="submit" class="btn btn-primary w-100">
                                    <i class="fas fa-save me-1"></i> Guardar Cuenta de Correo
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header pv-card-header text-white">
                            <i class="fas fa-list me-2"></i>Cuentas Configuradas
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="tablaCorreos">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Etiqueta</th>
                                            <th>Proveedor</th>
                                            <th>Remitente</th>
                                            <th>Estado</th>
                                            <th class="text-end">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody id="tbodyCorreos">
                                        <tr><td colspan="5" class="text-center py-4 text-muted">Cargando cuentas...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm border-0">
                        <div class="card-header bg-light fw-semibold">
                            <i class="fas fa-paper-plane me-2 text-primary"></i>Enviar Correo de Prueba
                        </div>
                        <div class="card-body">
                            <form id="frmProbarCorreo" class="row g-2 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold">Cuenta a probar</label>
                                    <select class="form-control" id="prueba_cuenta_id" name="cuenta_id">
                                        <option value="">Cuenta predeterminada</option>
                                    </select>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold">Correo destino</label>
                                    <input type="email" class="form-control" id="prueba_correo_destino" name="correo_prueba" placeholder="tu@correo.com" required>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-success w-100" id="btnProbarCorreo">
                                        <i class="fas fa-paper-plane"></i> Probar
                                    </button>
                                </div>
                            </form>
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
    let cuentasCache = [];

    function toggleProveedorFields() {
        const prov = document.getElementById('correo_proveedor').value;
        document.getElementById('bloqueApiKey').style.display = (prov === 'smtp') ? 'none' : 'block';
        document.getElementById('bloqueSmtp').style.display = (prov === 'smtp') ? 'block' : 'none';
    }
    document.getElementById('correo_proveedor').addEventListener('change', toggleProveedorFields);
    toggleProveedorFields();

    function cargarCorreos() {
        fetch(baseUrl + 'notificaciones/correos')
            .then(r => r.json())
            .then(res => {
                cuentasCache = res.data || [];
                const tbody = document.getElementById('tbodyCorreos');
                const selPrueba = document.getElementById('prueba_cuenta_id');
                selPrueba.innerHTML = '<option value="">Cuenta predeterminada</option>';

                if (!cuentasCache.length) {
                    tbody.innerHTML = '<tr><td colspan="5" class="text-center py-4 text-muted">No hay cuentas configuradas. Agrega tu cuenta Brevo, Resend o SMTP a la izquierda.</td></tr>';
                    return;
                }

                tbody.innerHTML = cuentasCache.map(c => {
                    const isDef = Number(c.es_predeterminada) === 1;
                    const badge = isDef
                        ? '<span class="badge bg-success"><i class="fas fa-star me-1"></i>Predeterminada</span>'
                        : '<span class="badge bg-secondary">Secundaria</span>';
                    selPrueba.innerHTML += `<option value="${c.id}">${c.etiqueta} (${c.proveedor.toUpperCase()})</option>`;
                    return `<tr>
                        <td class="fw-semibold">${c.etiqueta}</td>
                        <td><span class="badge bg-info text-dark text-uppercase">${c.proveedor}</span></td>
                        <td><small>${c.remitente_correo}</small></td>
                        <td>${badge}</td>
                        <td class="text-end text-nowrap">
                            ${!isDef ? `<button class="btn btn-sm btn-outline-success me-1" title="Marcar predeterminada" onclick="marcarPredet(${c.id})"><i class="fas fa-star"></i></button>` : ''}
                            <button class="btn btn-sm btn-outline-primary me-1" title="Editar" onclick="editarCorreo(${c.id})"><i class="fas fa-edit"></i></button>
                            <button class="btn btn-sm btn-outline-danger" title="Eliminar" onclick="eliminarCorreo(${c.id})"><i class="fas fa-trash"></i></button>
                        </td>
                    </tr>`;
                }).join('');
            });
    }

    window.editarCorreo = function(id) {
        const c = cuentasCache.find(x => Number(x.id) === Number(id));
        if (!c) return;
        document.getElementById('correo_id').value = c.id;
        document.getElementById('correo_etiqueta').value = c.etiqueta || '';
        document.getElementById('correo_proveedor').value = c.proveedor || 'brevo';
        document.getElementById('correo_remitente').value = c.remitente_correo || '';
        document.getElementById('correo_nombre').value = c.remitente_nombre || '';
        document.getElementById('correo_api_key').value = '';
        document.getElementById('correo_smtp_host').value = c.smtp_host || '';
        document.getElementById('correo_smtp_port').value = c.smtp_port || 587;
        document.getElementById('correo_smtp_user').value = c.smtp_user || '';
        document.getElementById('correo_smtp_pass').value = '';
        document.getElementById('correo_smtp_crypto').value = c.smtp_crypto || 'tls';
        document.getElementById('correo_predeterminada').checked = Number(c.es_predeterminada) === 1;
        document.getElementById('formCorreoTitle').innerHTML = '<i class="fas fa-edit me-2"></i>Editar Cuenta de Correo';
        document.getElementById('btnLimpiarCorreo').style.display = 'inline-block';
        toggleProveedorFields();
    };

    function limpiarFormCorreo() {
        document.getElementById('frmCorreoConfig').reset();
        document.getElementById('correo_id').value = '';
        document.getElementById('correo_nombre').value = 'Brisa & Destino';
        document.getElementById('formCorreoTitle').innerHTML = '<i class="fas fa-plus-circle me-2"></i>Nueva Cuenta de Correo';
        document.getElementById('btnLimpiarCorreo').style.display = 'none';
        toggleProveedorFields();
    }
    document.getElementById('btnLimpiarCorreo').addEventListener('click', limpiarFormCorreo);

    window.marcarPredet = function(id) {
        fetch(baseUrl + 'notificaciones/correos/predeterminada/' + id, { method: 'POST' })
            .then(r => r.json())
            .then(res => {
                swal(res.ok ? 'Listo' : 'Error', res.message, res.ok ? 'success' : 'error');
                cargarCorreos();
            });
    };

    window.eliminarCorreo = function(id) {
        swal({
            title: '¿Eliminar cuenta?',
            text: 'Esta cuenta de correo se eliminará permanentemente.',
            icon: 'warning',
            buttons: ['Cancelar', 'Sí, eliminar'],
            dangerMode: true
        }).then(ok => {
            if (!ok) return;
            fetch(baseUrl + 'notificaciones/correos/eliminar/' + id, { method: 'POST' })
                .then(r => r.json())
                .then(res => {
                    swal(res.ok ? 'Eliminada' : 'Error', res.message, res.ok ? 'success' : 'error');
                    cargarCorreos();
                });
        });
    };

    document.getElementById('frmCorreoConfig').addEventListener('submit', function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        fetch(baseUrl + 'notificaciones/correos/guardar', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                swal(res.ok ? 'Guardado' : 'Error', res.message, res.ok ? 'success' : 'error');
                if (res.ok) {
                    limpiarFormCorreo();
                    cargarCorreos();
                }
            });
    });

    document.getElementById('frmProbarCorreo').addEventListener('submit', function(e) {
        e.preventDefault();
        const btn = document.getElementById('btnProbarCorreo');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        const fd = new FormData(this);
        fetch(baseUrl + 'notificaciones/correos/probar', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(res => {
                swal(res.ok ? 'Correo enviado' : 'No se pudo enviar', res.message, res.ok ? 'success' : 'error');
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-paper-plane"></i> Probar';
            });
    });

    cargarCorreos();
});
</script>
