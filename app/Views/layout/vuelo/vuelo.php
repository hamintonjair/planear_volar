<?php
$ciudadesVuelo = [
    'Armenia', 'Barranquilla', 'Bogotá', 'Bucaramanga', 'Cali', 'Cartagena',
    'Cúcuta', 'Leticia', 'Manizales', 'Medellín', 'Montería', 'Neiva',
    'Nuquí', 'Pasto', 'Pereira', 'Quibdó', 'San Andrés', 'Santa Marta', 'Villavicencio',
];
$mostrarVuelos = !empty($mostrar_vuelos);
?>
<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h1 class="text-white mb-1"><i class="fas fa-plane-departure me-2"></i>Promociones y Rutas de Vuelos</h1>
                    <h6 class="text-white-50 mb-0">Publica rutas destacadas de aerolíneas aliadas y controla si la sección "Vuelos" se muestra en el menú web</h6>
                </div>
                <div class="d-flex align-items-center gap-3 bg-white bg-opacity-10 rounded-3 px-3 py-2 border border-white border-opacity-25">
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="switchMostrarVuelos" <?= $mostrarVuelos ? 'checked' : ''; ?> style="width:2.8em;height:1.4em;cursor:pointer;">
                        <label class="form-check-label text-white fw-semibold ms-2" for="switchMostrarVuelos" style="cursor:pointer;">
                            <span id="lblVisibilidadVuelos"><?= $mostrarVuelos ? 'Botón "Vuelos" VISIBLE en la web' : 'Botón "Vuelos" OCULTO en la web'; ?></span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid px-4 mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <button type="button" class="btn btn-success fw-semibold" onclick="abrirModalNuevaPromo()">
                    <i class="fas fa-plus me-1"></i> Nueva Promoción de Vuelo
                </button>
                <span class="badge <?= $mostrarVuelos ? 'bg-success' : 'bg-secondary'; ?> px-3 py-2" id="badgeVisibilidadVuelos">
                    <i class="fas <?= $mostrarVuelos ? 'fa-eye' : 'fa-eye-slash'; ?> me-1"></i>
                    <?= $mostrarVuelos ? 'Visible para clientes en el menú principal' : 'Oculto en el menú principal y pie de página'; ?>
                </span>
            </div>
        </div>

        <div class="container-fluid px-4 dataTable-container mb-5">
            <table id="tableReservas" class="table table-striped table-bordered align-middle" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Imagen</th>
                        <th>Ruta (Origen &rarr; Destino)</th>
                        <th>Aerolínea / Etiqueta</th>
                        <th>Precio Desde</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vuelos as $vuelo) :
                        $imgSrc = \App\Models\VuelosModel::obtenerImagenSrc($vuelo);
                        $origen = trim((string) ($vuelo['origen'] ?? ''));
                        $destino = trim((string) ($vuelo['destino'] ?? ''));
                        $aerolinea = trim((string) ($vuelo['aerolinea'] ?? 'Aerolínea Aliada'));
                        $etiqueta = trim((string) ($vuelo['etiqueta'] ?? 'Vuelo Destacado'));
                        $precio = (float) ($vuelo['precio_desde'] ?? 0);
                        $activo = (int) ($vuelo['estado'] ?? 1) === 1;
                    ?>
                        <tr>
                            <td class="fw-semibold"><?= (int) $vuelo['id']; ?></td>
                            <td>
                                <img src="<?= esc($imgSrc); ?>" alt="Vuelo" style="width:92px;height:56px;object-fit:cover;border-radius:8px;border:1px solid #e2e8f0;">
                            </td>
                            <td>
                                <?php if ($origen !== '' || $destino !== ''): ?>
                                    <div class="fw-bold text-primary">
                                        <?= esc($origen ?: 'Por definir'); ?> <i class="fas fa-plane mx-1 text-info"></i> <?= esc($destino ?: 'Por definir'); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="text-muted small">Banner general</div>
                                <?php endif; ?>
                                <?php if (!empty($vuelo['descripcion'])): ?>
                                    <small class="text-muted d-block" style="max-width:260px;white-space:normal;"><?= esc(mb_strimwidth((string) $vuelo['descripcion'], 0, 90, '...')); ?></small>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="fw-semibold"><?= esc($aerolinea); ?></div>
                                <span class="badge bg-info text-dark"><?= esc($etiqueta); ?></span>
                            </td>
                            <td class="text-nowrap fw-semibold">
                                <?= $precio > 0 ? ('$' . number_format($precio, 0, ',', '.') . ' COP') : '<span class="text-muted">Consultar</span>'; ?>
                            </td>
                            <td>
                                <button type="button" class="btn btn-sm <?= $activo ? 'btn-success' : 'btn-secondary'; ?>" onclick="toggleEstadoPromo(<?= (int) $vuelo['id']; ?>)">
                                    <i class="fas <?= $activo ? 'fa-check-circle' : 'fa-pause-circle'; ?> me-1"></i>
                                    <?= $activo ? 'Activa' : 'Pausada'; ?>
                                </button>
                            </td>
                            <td class="text-nowrap">
                                <button type="button" class="btn btn-primary btn-sm"
                                    onclick='abrirModalEditarPromo(<?= json_encode([
                                        "id" => (int) $vuelo["id"],
                                        "aerolinea" => (string) ($vuelo["aerolinea"] ?? ""),
                                        "origen" => (string) ($vuelo["origen"] ?? ""),
                                        "destino" => (string) ($vuelo["destino"] ?? ""),
                                        "precio_desde" => (float) ($vuelo["precio_desde"] ?? 0),
                                        "etiqueta" => (string) ($vuelo["etiqueta"] ?? ""),
                                        "descripcion" => (string) ($vuelo["descripcion"] ?? ""),
                                        "estado" => (int) ($vuelo["estado"] ?? 1),
                                        "img" => $imgSrc,
                                    ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                                    title="Editar promoción">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="<?= base_url('vuelos/delete/' . $vuelo['id']); ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar esta promoción de vuelo?');" title="Eliminar">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </main>

    <!-- Modal Crear / Editar Promoción de Vuelo -->
    <div class="modal fade" id="ModalVueloPromo" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
                <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                    <h5 class="modal-title fw-bold" id="vp_titulo_modal"><i class="fas fa-plane me-2"></i>Nueva Promoción de Vuelo</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="frmVueloPromo" enctype="multipart/form-data">
                        <input type="hidden" id="vp_id" name="id" value="0">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="vp_origen" class="form-label fw-semibold">Ciudad de Origen <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="vp_origen" name="origen" list="listaCiudadesVuelo" placeholder="Ej: Quibdó" required>
                            </div>
                            <div class="col-md-6">
                                <label for="vp_destino" class="form-label fw-semibold">Ciudad de Destino <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="vp_destino" name="destino" list="listaCiudadesVuelo" placeholder="Ej: Medellín" required>
                            </div>
                        </div>
                        <datalist id="listaCiudadesVuelo">
                            <?php foreach ($ciudadesVuelo as $c): ?>
                                <option value="<?= esc($c); ?>">
                            <?php endforeach; ?>
                        </datalist>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label for="vp_aerolinea" class="form-label fw-semibold">Aerolínea</label>
                                <input type="text" class="form-control" id="vp_aerolinea" name="aerolinea" placeholder="Ej: Satena, Avianca, LATAM">
                            </div>
                            <div class="col-md-4">
                                <label for="vp_precio" class="form-label fw-semibold">Precio desde (COP)</label>
                                <input type="number" class="form-control" id="vp_precio" name="precio_desde" min="0" step="1000" placeholder="Ej: 189000">
                            </div>
                            <div class="col-md-4">
                                <label for="vp_etiqueta" class="form-label fw-semibold">Etiqueta / Badge</label>
                                <input type="text" class="form-control" id="vp_etiqueta" name="etiqueta" placeholder="Ej: Vuelo Directo, Oferta">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="vp_descripcion" class="form-label fw-semibold">Descripción breve (opcional)</label>
                            <textarea class="form-control" id="vp_descripcion" name="descripcion" rows="2" placeholder="Ej: Incluye equipaje de mano, salidas diarias desde el aeropuerto El Caraño."></textarea>
                        </div>

                        <div class="row g-3 mb-3 align-items-center">
                            <div class="col-md-8">
                                <label for="vp_imagen" class="form-label fw-semibold">Imagen del destino / aerolínea (JPG, PNG, WEBP, máx. 4 MB)</label>
                                <input type="file" class="form-control" id="vp_imagen" name="imagen" accept="image/jpeg,image/png,image/webp">
                                <small class="text-muted">Se guarda de forma persistente en la base de datos.</small>
                            </div>
                            <div class="col-md-4 text-center">
                                <img id="vp_preview" src="" alt="Vista previa" style="display:none;max-height:76px;max-width:100%;border-radius:8px;border:1px solid #cbd5e1;">
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-success px-4" id="btnGuardarPromoVuelo">
                                <i class="fas fa-save me-1"></i> Guardar Promoción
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
    function abrirModalNuevaPromo() {
        document.getElementById('vp_id').value = '0';
        document.getElementById('vp_titulo_modal').innerHTML = '<i class="fas fa-plane me-2"></i>Nueva Promoción de Vuelo';
        document.getElementById('frmVueloPromo').reset();
        document.getElementById('vp_preview').style.display = 'none';
        new bootstrap.Modal(document.getElementById('ModalVueloPromo')).show();
    }

    function abrirModalEditarPromo(data) {
        document.getElementById('vp_id').value = data.id;
        document.getElementById('vp_titulo_modal').innerHTML = '<i class="fas fa-edit me-2"></i>Editar Promoción de Vuelo #' + data.id;
        document.getElementById('vp_origen').value = data.origen || '';
        document.getElementById('vp_destino').value = data.destino || '';
        document.getElementById('vp_aerolinea').value = data.aerolinea || '';
        document.getElementById('vp_precio').value = data.precio_desde > 0 ? Math.round(data.precio_desde) : '';
        document.getElementById('vp_etiqueta').value = data.etiqueta || '';
        document.getElementById('vp_descripcion').value = data.descripcion || '';
        document.getElementById('vp_imagen').value = '';
        const prev = document.getElementById('vp_preview');
        if (data.img) {
            prev.src = data.img;
            prev.style.display = 'inline-block';
        } else {
            prev.style.display = 'none';
        }
        new bootstrap.Modal(document.getElementById('ModalVueloPromo')).show();
    }

    function toggleEstadoPromo(id) {
        fetch('<?= base_url('vuelos/toggle-estado/') ?>' + id, { method: 'POST' })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    location.reload();
                } else {
                    swal('Error', res.message || 'No se pudo cambiar el estado.', 'error');
                }
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'));
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.getElementById('switchMostrarVuelos').addEventListener('change', function () {
            const visible = this.checked ? '1' : '0';
            const fd = new FormData();
            fd.append('mostrar_vuelos', visible);
            fetch('<?= base_url('vuelos/toggle-visibilidad') ?>', { method: 'POST', body: fd })
                .then(r => r.json())
                .then(res => {
                    if (res.ok) {
                        const lbl = document.getElementById('lblVisibilidadVuelos');
                        const badge = document.getElementById('badgeVisibilidadVuelos');
                        if (res.mostrar_vuelos === 1) {
                            lbl.textContent = 'Botón "Vuelos" VISIBLE en la web';
                            badge.className = 'badge bg-success px-3 py-2';
                            badge.innerHTML = '<i class="fas fa-eye me-1"></i> Visible para clientes en el menú principal';
                        } else {
                            lbl.textContent = 'Botón "Vuelos" OCULTO en la web';
                            badge.className = 'badge bg-secondary px-3 py-2';
                            badge.innerHTML = '<i class="fas fa-eye-slash me-1"></i> Oculto en el menú principal y pie de página';
                        }
                        swal('Visibilidad actualizada', res.message, 'success');
                    } else {
                        swal('Error', res.message || 'No se pudo actualizar.', 'error');
                    }
                })
                .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'));
        });

        document.getElementById('vp_imagen').addEventListener('change', function () {
            const f = this.files && this.files[0];
            if (f) {
                const reader = new FileReader();
                reader.onload = function (ev) {
                    const prev = document.getElementById('vp_preview');
                    prev.src = ev.target.result;
                    prev.style.display = 'inline-block';
                };
                reader.readAsDataURL(f);
            }
        });

        document.getElementById('frmVueloPromo').addEventListener('submit', function (e) {
            e.preventDefault();
            const btn = document.getElementById('btnGuardarPromoVuelo');
            const orig = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando...';

            fetch('<?= base_url('vuelos/save') ?>', {
                method: 'POST',
                body: new FormData(this)
            })
            .then(r => r.json())
            .then(res => {
                if (res.ok) {
                    const m = bootstrap.Modal.getInstance(document.getElementById('ModalVueloPromo'));
                    if (m) m.hide();
                    swal('¡Guardado!', res.message, 'success').then(() => location.reload());
                } else {
                    swal('Atención', res.message || 'No se pudo guardar.', 'warning');
                }
            })
            .catch(() => swal('Error', 'No se pudo conectar con el servidor.', 'error'))
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = orig;
            });
        });
    });
</script>
