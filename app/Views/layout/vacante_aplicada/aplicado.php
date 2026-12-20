<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4 pv-admin-banner">
            <div class="content-container py-3">
                <h1 class="text-white mb-1"><i class="fas fa-user-tie me-2"></i>Aplicados a vacantes</h1>
                <h6 class="text-white-50 mb-0">Gestiona el estado de los candidatos y envía notificaciones personalizadas por correo</h6>
            </div>
        </div>
        <br>
        <div class="container-fluid px-4 dataTable-container">
            <table id="tableAplicado" class="table table-striped table-bordered" style="width:100%">
                <thead class="thead-dark">
                    <tr>
                        <th>#</th>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Correo</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($aplicaciones as $aplicacion) : ?>
                        <tr>
                            <td class="text-center"><?= $aplicacion['id']; ?></td>
                            <td><?= esc($aplicacion['nombre']); ?></td>
                            <td><?= esc($aplicacion['apellidos']); ?></td>
                            <td><?= esc($aplicacion['correo']); ?></td>
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-between align-items-center gap-1">
                                    <select class="form-control select-estado-candidato"
                                        data-id="<?= (int) $aplicacion['id'] ?>"
                                        data-prev="<?= esc($aplicacion['estado']) ?>"
                                        data-nombre="<?= esc(trim($aplicacion['nombre'] . ' ' . $aplicacion['apellidos'])) ?>"
                                        data-correo="<?= esc($aplicacion['correo']) ?>"
                                        onchange="abrirModalEstadoCandidato(this)">
                                        <option value="Aplicado" <?= $aplicacion['estado'] == 'Aplicado' ? 'selected' : '' ?>>Aplicado</option>
                                        <option value="No continua" <?= $aplicacion['estado'] == 'No continua' ? 'selected' : '' ?>>No continua</option>
                                        <option value="En proceso" <?= $aplicacion['estado'] == 'En proceso' ? 'selected' : '' ?>>En proceso</option>
                                        <option value="Finalista" <?= $aplicacion['estado'] == 'Finalista' ? 'selected' : '' ?>>Finalista</option>
                                        <option value="Contratado" <?= $aplicacion['estado'] == 'Contratado' ? 'selected' : '' ?>>Contratado</option>
                                    </select>
                                    <a href="<?php echo base_url('vacantes/ver_mas/') ?><?= $aplicacion['id']; ?>" class="btn btn-info ml-2" title="Ver detalles y currículum"><i class="fas fa-eye"></i></a>
                                    <a onclick="eliminarVacanteAplicado(<?= $aplicacion['id'] ?>)" class="btn btn-danger ml-2" title="Eliminar postulación"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Modal de Mensaje Personalizado por Cambio de Estado -->
        <div class="modal fade" id="modalEstadoCandidato" tabindex="-1" aria-labelledby="modalEstadoLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg" style="border-radius:14px;overflow:hidden;">
                    <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);color:#fff;">
                        <h5 class="modal-title fw-bold" id="modalEstadoLabel">
                            <i class="fas fa-envelope-open-text me-2"></i>Notificar cambio de estado al candidato
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body p-4">
                        <form id="frmEstadoCandidato">
                            <input type="hidden" id="est_id" name="id">
                            <input type="hidden" id="est_estado" name="estado">

                            <div class="alert alert-info py-2 px-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <div>
                                    <strong>Candidato:</strong> <span id="est_nombre_lbl"></span>
                                    (<span id="est_correo_lbl"></span>)
                                </div>
                                <span class="badge bg-primary px-3 py-2" id="est_badge_lbl"></span>
                            </div>

                            <div class="mb-3">
                                <label for="est_asunto" class="form-label fw-semibold">Asunto del correo</label>
                                <input type="text" class="form-control" id="est_asunto" name="asunto" required>
                            </div>

                            <div class="mb-3">
                                <label for="est_mensaje" class="form-label fw-semibold">Mensaje personalizado (puedes editarlo antes de enviar)</label>
                                <textarea class="form-control" id="est_mensaje" name="mensaje" rows="6" required></textarea>
                                <small class="text-muted">Este mensaje se enviará directamente al correo del candidato con la plantilla oficial de Brisa &amp; Destino.</small>
                            </div>

                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                                <button type="submit" class="btn btn-primary px-4" id="btnGuardarEstadoEmail">
                                    <i class="fas fa-paper-plane me-1"></i> Guardar estado y enviar correo
                                </button>
                            </div>
                        </form>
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
(function() {
    let selectActivo = null;
    let cambioConfirmado = false;

    const plantillasEstado = {
        'Aplicado': {
            asunto: 'Confirmación de postulación — Brisa & Destino',
            mensaje: function(nombre) {
                return 'Hola ' + nombre + ',\n\nHemos registrado tu postulación en Brisa & Destino. Nuestro equipo de talento humano revisará tu perfil y hoja de vida, y te mantendremos informado(a) por este medio sobre las próximas etapas del proceso.\n\n¡Gracias por postularte con nosotros!';
            }
        },
        'En proceso': {
            asunto: '¡Tu postulación avanzó a En proceso! — Brisa & Destino',
            mensaje: function(nombre) {
                return 'Hola ' + nombre + ',\n\n¡Buenas noticias! Tu perfil ha avanzado a la etapa "En proceso" en nuestra convocatoria de Brisa & Destino.\n\nMuy pronto uno de nuestros encargados se comunicará contigo para coordinar la entrevista y los siguientes pasos.\n\nTe deseamos mucho éxito.';
            }
        },
        'Finalista': {
            asunto: '¡Felicitaciones! Eres Finalista — Brisa & Destino',
            mensaje: function(nombre) {
                return 'Hola ' + nombre + ',\n\n¡Felicitaciones! Nos complace informarte que has sido seleccionado(a) como FINALISTA en nuestro proceso de selección en Brisa & Destino.\n\nPronto recibirás información detallada sobre la fase final del proceso.\n\n¡Mucho éxito!';
            }
        },
        'Contratado': {
            asunto: '¡Bienvenido(a) a Brisa & Destino! Has sido Contratado(a)',
            mensaje: function(nombre) {
                return 'Hola ' + nombre + ',\n\n¡Felicitaciones y bienvenido(a) al equipo de Brisa & Destino!\n\nNos complace informarte que has sido seleccionado(a) y CONTRATADO(A) para la vacante a la que aplicaste. Nuestro equipo administrativo se pondrá en contacto contigo muy pronto para coordinar tu vinculación y fecha de ingreso.\n\n¡Estamos muy contentos de contar contigo!';
            }
        },
        'No continua': {
            asunto: 'Actualización sobre tu proceso de selección — Brisa & Destino',
            mensaje: function(nombre) {
                return 'Hola ' + nombre + ',\n\nAgradecemos sinceramente tu interés en formar parte de Brisa & Destino y el tiempo que dedicaste a tu postulación.\n\nEn esta oportunidad hemos decidido continuar el proceso con otros perfiles que se ajustan de manera más específica a los requerimientos actuales de la vacante. Conservaremos tu hoja de vida en nuestra base de datos para futuras convocatorias.\n\nTe deseamos muchos éxitos en tu trayectoria profesional.';
            }
        }
    };

    window.abrirModalEstadoCandidato = function(selectEl) {
        selectActivo = selectEl;
        cambioConfirmado = false;

        const id = selectEl.getAttribute('data-id');
        const nombre = selectEl.getAttribute('data-nombre') || 'Candidato';
        const correo = selectEl.getAttribute('data-correo') || '';
        const nuevoEstado = selectEl.value;
        const tpl = plantillasEstado[nuevoEstado] || {
            asunto: 'Actualización de tu postulación — Brisa & Destino',
            mensaje: function(n) { return 'Hola ' + n + ',\n\nEl estado de tu postulación en Brisa & Destino ha cambiado a: ' + nuevoEstado + '.'; }
        };

        document.getElementById('est_id').value = id;
        document.getElementById('est_estado').value = nuevoEstado;
        document.getElementById('est_nombre_lbl').textContent = nombre;
        document.getElementById('est_correo_lbl').textContent = correo;
        document.getElementById('est_badge_lbl').textContent = 'Nuevo estado: ' + nuevoEstado;
        document.getElementById('est_asunto').value = tpl.asunto;
        document.getElementById('est_mensaje').value = tpl.mensaje(nombre);

        const modalEl = document.getElementById('modalEstadoCandidato');
        const modal = new bootstrap.Modal(modalEl);
        modal.show();
    };

    document.addEventListener('DOMContentLoaded', function() {
        const modalEl = document.getElementById('modalEstadoCandidato');
        if (!modalEl) return;

        modalEl.addEventListener('hidden.bs.modal', function() {
            if (!cambioConfirmado && selectActivo) {
                selectActivo.value = selectActivo.getAttribute('data-prev');
            }
        });

        document.getElementById('frmEstadoCandidato').addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = document.getElementById('btnGuardarEstadoEmail');
            const origHtml = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Guardando y enviando...';

            const fd = new FormData(this);
            fetch('<?= base_url('aplicaciones/cambiarEstado') ?>', {
                method: 'POST',
                body: fd
            })
            .then(r => r.json())
            .then(res => {
                if (res.success) {
                    cambioConfirmado = true;
                    if (selectActivo) {
                        selectActivo.setAttribute('data-prev', document.getElementById('est_estado').value);
                    }
                    const modal = bootstrap.Modal.getInstance(modalEl);
                    if (modal) modal.hide();
                    swal(
                        res.email_sent ? 'Estado actualizado y correo enviado' : 'Estado actualizado',
                        res.message || 'El estado del candidato se actualizó correctamente.',
                        res.email_sent ? 'success' : 'info'
                    );
                } else {
                    swal('Error', res.message || 'No se pudo actualizar el estado.', 'error');
                }
            })
            .catch(() => {
                swal('Error', 'No se pudo conectar con el servidor.', 'error');
            })
            .finally(() => {
                btn.disabled = false;
                btn.innerHTML = origHtml;
            });
        });
    });
})();
</script>
