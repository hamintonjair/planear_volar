<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4" style="background-color: #0B4F6C; height: auto;">
            <div class="content-container py-3">
                <h1 style="color: white;">Configuración</h1>
                <h6 style="color: white;">Administrar información de la empresa</h6>
            </div>
        </div>

        <div class="container-fluid px-4 dataTable-container">
            <div class="card-body">
                <form id="frmConfiguracion" enctype="multipart/form-data">
                    <input type="hidden" id="idempresa" name="idempresa">
                    <input type="hidden" id="restaurar_logo" name="restaurar_logo" value="0">

                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header pv-card-header text-white">
                            <i class="fas fa-image me-2"></i>Logotipo de la Empresa
                        </div>
                        <div class="card-body d-flex flex-wrap align-items-center gap-4">
                            <div class="border rounded p-2 bg-white text-center" style="min-width: 220px;">
                                <img id="previewLogo" src="<?= \App\Models\ConfiguracionModel::obtenerLogoUrl(); ?>" alt="Logo empresa" style="max-height: 76px; max-width: 240px; object-fit: contain;">
                            </div>
                            <div class="flex-grow-1">
                                <label for="logo" class="form-label fw-semibold">Subir nuevo logo (PNG, JPG, WEBP o SVG, máx. 2 MB)</label>
                                <input type="file" id="logo" name="logo" class="form-control" accept="image/png,image/jpeg,image/webp,image/svg+xml" disabled>
                                <small class="text-muted d-block mt-1">Se guarda de forma persistente en la base de datos y se refleja automáticamente en el sitio web, el login y el pie de página.</small>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            
                    <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre_empresa">Nombre de la Empresa</label>
                                    <input type="text" id="nombre_empresa" name="nombre_empresa" class="form-control valid validText" disabled>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nit">Nit</label>
                                    <input type="number" id="nit" name="nit" class="form-control valid validNumber" disabled>
                                </div>
                            </div>
                            </div>
                            <div class="form-group">
                                <label for="correo">Correo</label>
                                <input type="email" id="correo" name="correo" class="form-control valid validEmail" disabled>
                            </div>
                            <div class="form-group">
                                <label for="telefono">Teléfonos</label>
                                <input type="number" id="telefono" name="telefono" class="form-control valid validNumber" maxlength="10" disabled>
                            </div>
                            <div class="form-group">
                                <label for="ciudad">Ciudad</label>
                                <input type="text" id="ciudad" name="ciudad" class="form-control valid validText" disabled>
                            </div>
                            <div class="form-group">
                                <label for="direccion">Dirección</label>
                                <input type="text" id="direccion" name="direccion" class="form-control valid validText" disabled>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="facebook">Facebook</label>
                                <input type="text" id="facebook" name="facebook" class="form-control" disabled>
                            </div>
                            <div class="form-group">
                                <label for="instagram">Instagram</label>
                                <input type="text" id="instagram" name="instagram" class="form-control" disabled>
                            </div>
                            <div class="form-group">
                                <label for="twitter">Twitter</label>
                                <input type="text" id="twitter" name="twitter" class="form-control" disabled>
                            </div>
                            <div class="form-group">
                                <label for="linkedin">LinkedIn</label>
                                <input type="text" id="linkedin" name="linkedin" class="form-control" disabled>
                            </div>
                            <div class="form-group">
                                <label for="youtube">YouTube</label>
                                <input type="text" id="youtube" name="youtube" class="form-control" disabled>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="btnHabilitar" class="btn btn-secondary">Habilitar Edición</button>
                    <button type="submit" class="btn btn-success" id="btnGuardar" disabled>Actualizar</button>
                </form>
            </div>
        </div>
    </main>

    <footer class="py-4 bg-light mt-auto">
        <div class="container-fluid px-4">
            <div class="d-flex align-items-center justify-content-between small">
                <div class="text-muted">Copyright &copy; 2026 Brisa &amp; Destino — Todos los derechos reservados</div>
                <div>
                    <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" class="text-muted fw-semibold">Developer Jojama — Visite mi página web</a>
                </div>
            </div>
        </div>
    </footer>
</div>
<style>
    .dataTable-container {
        margin-top: 20px;
    }

    @media (max-width: 768px) {
        .dataTable-container {
            overflow-x: auto;
        }
    }
</style>