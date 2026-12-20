<!-- Header Start -->
<div class="container-fluid page-header">
    <div class="container">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-4 text-white text-uppercase">Trabaja con nosotros</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo base_url(); ?>">Home</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Trabajos</p>
            </div>
        </div>
    </div>
</div>
<!-- Header End -->

<!-- Blog Start -->
<div class="container-fluid py-0">
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="row pb-3">
                    <?php if (empty($vacantes)) { ?>
                    <div class="col-12 d-flex justify-content-center">
                        <h3 style="text-align: center;">No hay vacantes en estos momentos.</h3>
                    </div>
                    <?php } else { ?>
                    <?php foreach ($vacantes as $v) : ?>
                    <div class="col-md-6 mb-4 pb-2">
                        <div class="blog-item">
                            <div class="position-relative">
                                <div class="blog-date">
                                    <h6 class="font-weight-bold mb-n1"><?= esc($v['dia']) ?></h6>
                                    <small class="text-white text-uppercase"><?= esc($v['mes']) ?></small>
                                </div>
                            </div>
                            <div class="bg-white p-4 blog-content">
                                <div class="d-flex mb-2 text-move-right">
                                    <a
                                        class="text-primary text-uppercase text-decoration-none"><?= esc($v['nombre']) ?></a>
                                    <span class="text-primary px-2">|</span>
                                    <a
                                        class="text-primary text-uppercase text-decoration-none"><?= esc($v['empresa']) ?></a>
                                </div>
                                <p class="blog-text"><?= esc($v['ubicacion']) ?></p>
                                <p class="blog-text"><?= htmlspecialchars_decode($v['descripcion']) ?></p>

                                <div class="d-flex flex-wrap align-items-center mt-3" style="gap: 10px;">
                                    <button type="button" class="btn btn-outline-primary ver-vacante-btn"
                                        data-id="<?= esc($v['id']) ?>"
                                        data-nombre="<?= esc($v['nombre']) ?>"
                                        data-empresa="<?= esc($v['empresa']) ?>"
                                        data-ubicacion="<?= esc($v['ubicacion']) ?>"
                                        data-fecha="<?= esc($v['dia'] . ' ' . $v['mes']) ?>"
                                        data-descripcion="<?= esc($v['descripcion']) ?>">
                                        <i class="fas fa-eye mr-1"></i> Ver más
                                    </button>
                                    <button type="button" class="btn btn-primary apply-btn"
                                        data-id="<?= esc($v['id']) ?>"
                                        data-nombre="<?= esc($v['nombre']) ?>"
                                        data-empresa="<?= esc($v['empresa']) ?>"
                                        data-descripcion="<?= esc($v['descripcion']) ?>">
                                        <i class="fas fa-paper-plane mr-1"></i> Aplicar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Blog End -->

<!-- Modal Ver Más (Detalle completo de la vacante) -->
<div class="modal fade" id="detalleVacanteModal" tabindex="-1" role="dialog" aria-labelledby="detalleVacanteLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header" style="background: linear-gradient(135deg, #0B4F6C 0%, #0E7490 100%);">
                <h5 class="modal-title text-white" id="detalleVacanteLabel">Detalle de la Vacante</h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity:0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex flex-wrap align-items-center mb-3" style="gap: 10px;">
                    <span class="badge px-3 py-2" style="background:#f0f9ff;color:#0B4F6C;border:1px solid #bae6fd;font-size:13px;">
                        <i class="fas fa-building mr-1"></i> <span id="detVacEmpresa"></span>
                    </span>
                    <span class="badge px-3 py-2" style="background:#f0f9ff;color:#0B4F6C;border:1px solid #bae6fd;font-size:13px;">
                        <i class="fas fa-map-marker-alt mr-1"></i> <span id="detVacUbicacion"></span>
                    </span>
                    <span class="badge px-3 py-2" style="background:#f0f9ff;color:#0B4F6C;border:1px solid #bae6fd;font-size:13px;">
                        <i class="fas fa-calendar-alt mr-1"></i> Publicada: <span id="detVacFecha"></span>
                    </span>
                </div>
                <div class="p-4 rounded" style="background:#f8fafc;border:1px solid #e2e8f0;line-height:1.7;color:#334155;" id="detVacDescripcion"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
                <button type="button" class="btn btn-primary" id="btnAplicarDesdeDetalle">
                    <i class="fas fa-paper-plane mr-1"></i> Aplicar a esta vacante
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Modal de Aplicación -->
<div class="modal fade" id="applyModal" tabindex="-1" role="dialog" aria-labelledby="applyModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="background: linear-gradient(135deg, #0B4F6C 0%, #0E7490 100%);">
                <h5 class="modal-title text-white font-weight-bold" id="applyModalLabel">
                    <i class="fas fa-briefcase mr-2"></i>Aplicar a la Vacante
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity:0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4" style="background:#f8fafc;">
                <p class="small text-muted mb-3">Los campos marcados con (<span class="text-danger font-weight-bold">*</span>) son obligatorios.</p>

                <form id="applyForm" enctype="multipart/form-data">
                    <input type="hidden" id="vacante_id" name="vacante_id">

                    <!-- Sección 1: Datos Personales -->
                    <div class="pv-form-section mb-3">
                        <div class="pv-section-title"><i class="fas fa-user-circle mr-2"></i>1. Datos Personales</div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nombre">Nombre <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nombre" name="nombre"
                                        placeholder="Ingresa tu nombre" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="apellidos">Apellidos <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="apellidos" name="apellidos"
                                        placeholder="Ingresa tus apellidos" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="codigo_pais">Código País <span class="text-danger">*</span></label>
                                    <select class="form-control" id="codigo_pais" name="codigo_pais" required>
                                        <option value="+57">+57 Colombia</option>
                                        <option value="+1">+1 USA</option>
                                        <option value="+52">+52 México</option>
                                        <option value="+34">+34 España</option>
                                        <option value="+44">+44 Reino Unido</option>
                                        <option value="+49">+49 Alemania</option>
                                        <option value="+33">+33 Francia</option>
                                        <option value="+39">+39 Italia</option>
                                        <option value="+55">+55 Brasil</option>
                                        <option value="+54">+54 Argentina</option>
                                        <option value="+56">+56 Chile</option>
                                        <option value="+51">+51 Perú</option>
                                        <option value="+593">+593 Ecuador</option>
                                        <option value="+507">+507 Panamá</option>
                                        <option value="+58">+58 Venezuela</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="telefono">Teléfono <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control" id="telefono" name="telefono"
                                        placeholder="Ej: 3124956232" maxlength="15" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="fecha_nacimiento">Fecha de Nacimiento <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="fecha_nacimiento" name="fecha_nacimiento" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-5">
                                <div class="form-group mb-md-0">
                                    <label for="correo">Correo electrónico <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" id="correo" name="correo"
                                        placeholder="tu@correo.com" required>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group mb-md-0">
                                    <label for="direccion">Dirección <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="direccion" name="direccion"
                                        placeholder="Ej: Cra 112 #45-65" required>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group mb-0">
                                    <label for="ciudad">Ciudad <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="ciudad" name="ciudad"
                                        placeholder="Ej: Quibdó" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sección 2: Formación Académica -->
                    <div class="pv-form-section mb-3">
                        <div class="pv-section-title"><i class="fas fa-graduation-cap mr-2"></i>2. Formación Académica</div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="estudio">Nivel de Estudio <span class="text-danger">*</span></label>
                                    <select class="form-control" id="estudio" name="estudio" required>
                                        <option value="">Seleccionar nivel...</option>
                                        <option value="Bachiller">Bachiller</option>
                                        <option value="Técnico">Técnico</option>
                                        <option value="Tecnólogo">Tecnólogo</option>
                                        <option value="Profesional / Pregrado">Profesional / Pregrado</option>
                                        <option value="Especialización">Especialización</option>
                                        <option value="Maestría">Maestría</option>
                                        <option value="Doctorado">Doctorado</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="profesion">Profesión / Título Obtenido <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="profesion" name="profesion"
                                        placeholder="Ej: Ingeniero de Sistemas, Guía de Turismo" required>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-md-0">
                                    <label for="anio_inicio">Fecha de Inicio <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="anio_inicio" name="anio_inicio" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="anio_final">Fecha de Finalización <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control" id="anio_final" name="anio_final" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sección 3: Otros Estudios e Idiomas -->
                    <div class="pv-form-section mb-3">
                        <div class="pv-section-title"><i class="fas fa-language mr-2"></i>3. Formación Complementaria e Idiomas</div>
                        <div class="form-group">
                            <label>Otros Estudios / Diplomados / Certificaciones</label>
                            <div id="otros_estudios_container">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" name="otros_estudios[]"
                                        placeholder="Ej: Diplomado en desarrollo de software">
                                    <div class="input-group-append">
                                        <button class="btn btn-success add-more-estudio" type="button" title="Agregar otro estudio">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="form-group mb-0">
                            <label>Idiomas y Nivel</label>
                            <div id="idiomas_container">
                                <div class="input-group mb-2">
                                    <input type="text" class="form-control" name="idiomas[]"
                                        placeholder="Ej: Inglés B2, Francés A1">
                                    <div class="input-group-append">
                                        <button class="btn btn-success add-more-idioma" type="button" title="Agregar otro idioma">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Sección 4: Hoja de Vida / Currículum -->
                    <div class="pv-form-section mb-3">
                        <div class="pv-section-title"><i class="fas fa-file-pdf mr-2"></i>4. Hoja de Vida / Currículum</div>
                        <div class="pv-dropzone" id="cvDropzone">
                            <input type="file" id="curriculum" name="curriculum" accept=".pdf,.doc,.docx" required style="display:none;">
                            <div id="cvEmptyState" class="text-center py-2">
                                <i class="fas fa-cloud-upload-alt fa-2x mb-2" style="color:#0E7490;"></i>
                                <div class="font-weight-bold" style="color:#0B4F6C;">Haz clic aquí para seleccionar tu Hoja de Vida</div>
                                <small class="text-muted">Formatos permitidos: PDF, DOC o DOCX &bull; Peso máximo: <strong>6 MB</strong></small>
                            </div>
                            <div id="cvFileInfo" style="display:none;" class="d-flex align-items-center justify-content-between p-2 rounded bg-white border">
                                <div class="d-flex align-items-center" style="gap:10px;min-width:0;">
                                    <i class="fas fa-file-alt fa-lg" style="color:#0E7490;"></i>
                                    <div style="min-width:0;">
                                        <div id="cvFileName" class="font-weight-bold text-truncate" style="color:#0f172a;font-size:14px;"></div>
                                        <small id="cvFileSize" class="text-muted"></small>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="btnRemoveCv" title="Quitar archivo">
                                    <i class="fas fa-times"></i> Quitar
                                </button>
                            </div>
                        </div>

                        <div id="cvProgressWrap" class="mt-3" style="display:none;">
                            <div class="d-flex justify-content-between small mb-1">
                                <span id="cvProgressLabel" class="font-weight-bold" style="color:#0B4F6C;">Subiendo currículum...</span>
                                <span id="cvProgressPct" class="font-weight-bold" style="color:#0E7490;">0%</span>
                            </div>
                            <div class="progress" style="height: 10px; border-radius: 999px;">
                                <div id="cvProgressBar" class="progress-bar progress-bar-striped progress-bar-animated"
                                    role="progressbar" style="width: 0%; background-color: #0E7490;"></div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end" style="gap:10px;">
                        <button type="button" class="btn btn-outline-secondary px-4" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold" id="btnSubmitApply">
                            <i class="fas fa-paper-plane mr-1"></i> Enviar Postulación
                        </button>
                    </div>
                </form>

                <div id="descripcionOferta" class="mt-4 p-3 rounded bg-white border" style="display:none;">
                    <h6 class="font-weight-bold mb-2" style="color:#0B4F6C;"><i class="fas fa-info-circle mr-1"></i>Resumen de la Vacante</h6>
                    <div id="descripcionTexto" class="small" style="max-height:220px;overflow-y:auto;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pv-form-section {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 16px 18px;
}
.pv-section-title {
    font-size: 14px;
    font-weight: 700;
    color: #0B4F6C;
    border-bottom: 1px solid #e2e8f0;
    padding-bottom: 8px;
    margin-bottom: 14px;
}
.pv-dropzone {
    border: 2px dashed #7dd3fc;
    border-radius: 12px;
    padding: 16px;
    background: #f0f9ff;
    cursor: pointer;
    transition: border-color 0.2s, background 0.2s;
}
.pv-dropzone:hover {
    border-color: #0E7490;
    background: #e0f2fe;
}
</style>


<script>
document.addEventListener("DOMContentLoaded", function() {
    let vacanteSeleccionada = null;
    const MAX_CV_BYTES = 6 * 1024 * 1024; // 6 MB

    function limpiarArchivoCv() {
        $('#curriculum').val('');
        $('#cvFileInfo').hide();
        $('#cvEmptyState').show();
        $('#cvProgressWrap').hide();
        $('#cvProgressBar').css('width', '0%');
        $('#cvProgressPct').text('0%');
    }

    $('#cvDropzone').on('click', function(e) {
        if ($(e.target).closest('#btnRemoveCv').length) return;
        document.getElementById('curriculum').click();
    });

    $('#btnRemoveCv').on('click', function(e) {
        e.stopPropagation();
        limpiarArchivoCv();
    });

    $('#curriculum').on('change', function() {
        const file = this.files && this.files[0];
        if (!file) {
            limpiarArchivoCv();
            return;
        }
        const ext = (file.name.split('.').pop() || '').toLowerCase();
        if (!['pdf', 'doc', 'docx'].includes(ext)) {
            limpiarArchivoCv();
            swal('Formato no permitido', 'Solo se aceptan archivos PDF, DOC o DOCX.', 'warning');
            return;
        }
        if (file.size > MAX_CV_BYTES) {
            limpiarArchivoCv();
            swal('Archivo demasiado pesado', 'El currículum no debe superar los 6 MB.', 'warning');
            return;
        }
        const sizeMb = (file.size / (1024 * 1024)).toFixed(2);
        $('#cvFileName').text(file.name);
        $('#cvFileSize').text(sizeMb + ' MB • Listo para enviar');
        $('#cvEmptyState').hide();
        $('#cvFileInfo').show();
    });

    // Si cierra el modal sin aplicar, eliminar/limpiar el archivo seleccionado
    $('#applyModal').on('hidden.bs.modal', function() {
        limpiarArchivoCv();
    });

    function formatearDescripcionVacante(raw) {
        const texto = String(raw || '')
            .replace(/<br\s*\/?>/gi, '\n')
            .replace(/&nbsp;/gi, ' ')
            .replace(/\r\n/g, '\n');

        const escapeHtml = (s) => s
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        const lineas = texto.split('\n');
        let html = '';
        let enLista = false;

        lineas.forEach(function(linea) {
            const t = linea.trim();
            if (t === '') {
                if (enLista) {
                    html += '</ul>';
                    enLista = false;
                }
                return;
            }
            if (/^[-•*]\s+/.test(t)) {
                if (!enLista) {
                    html += '<ul class="mb-3 pl-4">';
                    enLista = true;
                }
                html += '<li class="mb-1">' + escapeHtml(t.replace(/^[-•*]\s+/, '')) + '</li>';
            } else if (/^[A-Za-zÁÉÍÓÚÑáéíóúñ\s]{3,40}:$/.test(t)) {
                if (enLista) {
                    html += '</ul>';
                    enLista = false;
                }
                html += '<h6 class="font-weight-bold mt-3 mb-2" style="color:#0B4F6C;">' + escapeHtml(t) + '</h6>';
            } else {
                if (enLista) {
                    html += '</ul>';
                    enLista = false;
                }
                html += '<p class="mb-2">' + escapeHtml(t) + '</p>';
            }
        });
        if (enLista) html += '</ul>';
        return html;
    }

    function abrirModalAplicar(datos) {
        limpiarArchivoCv();
        $('#vacante_id').val(datos.id);
        $('#applyModalLabel').html('<i class="fas fa-briefcase mr-2"></i>Aplicar: ' + datos.nombre + ' — ' + datos.empresa);
        $('#descripcionTexto').html(formatearDescripcionVacante(datos.descripcion));
        $('#descripcionOferta').show();
        $('#applyModal').modal('show');
    }

    $(document).on('click', '.ver-vacante-btn', function() {
        const $btn = $(this);
        vacanteSeleccionada = {
            id: $btn.data('id'),
            nombre: $btn.data('nombre'),
            empresa: $btn.data('empresa'),
            ubicacion: $btn.data('ubicacion'),
            fecha: $btn.data('fecha'),
            descripcion: $btn.data('descripcion')
        };
        $('#detalleVacanteLabel').text(vacanteSeleccionada.nombre);
        $('#detVacEmpresa').text(vacanteSeleccionada.empresa);
        $('#detVacUbicacion').text(vacanteSeleccionada.ubicacion);
        $('#detVacFecha').text(vacanteSeleccionada.fecha);
        $('#detVacDescripcion').html(formatearDescripcionVacante(vacanteSeleccionada.descripcion));
        $('#detalleVacanteModal').modal('show');
    });

    $('#btnAplicarDesdeDetalle').on('click', function() {
        if (!vacanteSeleccionada) return;
        $('#detalleVacanteModal').modal('hide');
        setTimeout(function() {
            abrirModalAplicar(vacanteSeleccionada);
        }, 300);
    });

    $(document).on('click', '.apply-btn', function() {
        const $btn = $(this);
        abrirModalAplicar({
            id: $btn.data('id'),
            nombre: $btn.data('nombre'),
            empresa: $btn.data('empresa'),
            descripcion: $btn.data('descripcion')
        });
    });

    $('#applyForm').on('submit', function(e) {
        e.preventDefault();
        const fileInput = document.getElementById('curriculum');
        if (!fileInput.files || !fileInput.files.length) {
            swal('Falta tu Hoja de Vida', 'Por favor selecciona tu currículum (PDF, DOC o DOCX, máx. 6 MB).', 'warning');
            return;
        }
        if (fileInput.files[0].size > MAX_CV_BYTES) {
            limpiarArchivoCv();
            swal('Archivo demasiado pesado', 'El currículum no debe superar los 6 MB.', 'warning');
            return;
        }

        let formData = new FormData(this);
        let base_url = "<?= base_url() ?>";
        const $btn = $('#btnSubmitApply');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Enviando...');
        $('#cvProgressWrap').show();
        $('#cvProgressLabel').text('Subiendo currículum...');
        $('#cvProgressBar').css('width', '0%');
        $('#cvProgressPct').text('0%');

        $.ajax({
            url: base_url + 'trabajos/apply',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            xhr: function() {
                const xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener('progress', function(evt) {
                    if (evt.lengthComputable) {
                        const pct = Math.round((evt.loaded / evt.total) * 100);
                        $('#cvProgressBar').css('width', pct + '%');
                        $('#cvProgressPct').text(pct + '%');
                        if (pct >= 100) {
                            $('#cvProgressLabel').text('Procesando postulación y enviando confirmación...');
                        }
                    }
                }, false);
                return xhr;
            },
            success: function(response) {
                if (response.success) {
                    $('#cvProgressBar').css('width', '100%');
                    $('#cvProgressPct').text('100%');
                    swal({
                        title: "¡Postulación enviada!",
                        text: response.message,
                        icon: "success",
                        button: "OK",
                    });
                    $('#applyModal').modal('hide');
                    document.querySelector('#applyForm').reset();
                    limpiarArchivoCv();
                } else {
                    let msg = response.message || 'Revisa los datos ingresados e intenta nuevamente.';
                    if (!response.message && response.errors) {
                        const vals = Object.values(response.errors);
                        if (vals.length) msg = vals[0];
                    }
                    $('#cvProgressWrap').hide();
                    swal({
                        title: "Error al aplicar",
                        text: msg,
                        icon: "warning",
                        button: "OK",
                    });
                }
            },
            error: function() {
                $('#cvProgressWrap').hide();
                swal({
                    title: "Error al aplicar",
                    text: 'No se pudo enviar la solicitud. Verifica el tamaño del archivo (máx. 6 MB) e intenta de nuevo.',
                    icon: "error",
                    button: "OK",
                });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Enviar Postulación');
            }
        });
    });

    // Añadir más campos de "Otros Estudios"
    $(document).on('click', '.add-more-estudio', function() {
        let html = '<div class="input-group mb-2">' +
            '<input type="text" class="form-control" name="otros_estudios[]" placeholder="Otro estudio o certificación">' +
            '<div class="input-group-append">' +
            '<button class="btn btn-danger remove-estudio" type="button"><i class="fas fa-minus"></i></button>' +
            '</div>' +
            '</div>';
        $('#otros_estudios_container').append(html);
    });

    $(document).on('click', '.remove-estudio', function() {
        $(this).closest('.input-group').remove();
    });

    // Añadir más campos de "Idiomas"
    $(document).on('click', '.add-more-idioma', function() {
        let html = '<div class="input-group mb-2">' +
            '<input type="text" class="form-control" name="idiomas[]" placeholder="Ej: Portugués B1">' +
            '<div class="input-group-append">' +
            '<button class="btn btn-danger remove-idioma" type="button"><i class="fas fa-minus"></i></button>' +
            '</div>' +
            '</div>';
        $('#idiomas_container').append(html);
    });

    $(document).on('click', '.remove-idioma', function() {
        $(this).closest('.input-group').remove();
    });
});
</script>