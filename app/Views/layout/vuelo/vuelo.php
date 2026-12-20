<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4" style="background-color: #0B4F6C; height: auto;">
            <div class="content-container py-3">
                <h1 style="color: white;">Vuelos</h1>
                <h6 style="color: white;">Administración de los Vuelos</h6>
            </div>
        </div>
        <div class="container-fluid px-4 mt-4">
            <div class="d-flex justify-content-start mb-3">
                <a href="<?= base_url('vuelos/create') ?>" class="btn btn-success mb-3">Agregar Vuelo</a>
            </div>
        </div>
        <div class="container-fluid px-4 dataTable-container">

            <table id="tableReservas" class="table table-striped table-bordered" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Imagen</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($vuelos as $vuelo) : ?>
                        <tr>
                            <td><?= $vuelo['id']; ?></td>
                            <td><img src="<?= base_url('uploads/' . $vuelo['nombre']); ?>" alt="Imagen" width="60"></td>
                            <td>
                                <a href="<?= base_url('vuelos/delete/' . $vuelo['id']); ?>" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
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