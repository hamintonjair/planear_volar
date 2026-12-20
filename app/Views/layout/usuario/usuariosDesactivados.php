<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4" style="background-color: #0B4F6C; height: auto;">
            <div class="content-container py-3">
                <h1 style="color: white;">Usuarios</h1>
                <h6 style="color: white;">Administración de los usuarios desactivados</h6>
            </div>
        </div>
        <div class="container-fluid px-4 mt-4">
            <div class="d-flex justify-content-start mb-3">
                <button type="button" class="btn btn-success me-2" onclick="volverModalUsuarios();" data-toggle="modal">Volver atras</button>
            </div>
        </div>
        <div class="container-fluid px-4 dataTable-container">
            <table id="TableUsuariosEliminados" class="table table-striped table-bordered" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th class="text-center">#</th>
                        <th class="text-center">Nombre y apellidos</th>
                        <th class="text-center">Cédula</th>
                        <th class="text-center">Teléfono</th>
                        <th class="text-center">Dirección</th>
                        <th class="text-center">Correo</th>
                        <th class="text-center">Rol</th>
                        <th class="text-center">Estado</th>
                        <th class="text-center">Acción</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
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