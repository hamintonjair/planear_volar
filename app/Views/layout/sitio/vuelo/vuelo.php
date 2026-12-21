<!-- Header Start -->
<div class="container-fluid page-header">
    <div class="container">
        <div class="d-flex flex-column align-items-center justify-content-center" style="min-height: 400px">
            <h3 class="display-4 text-white text-uppercase">Vuelos</h3>
            <div class="d-inline-flex text-white">
                <p class="m-0 text-uppercase"><a class="text-white" href="<?php echo base_url(); ?>">Home</a></p>
                <i class="fa fa-angle-double-right pt-1 px-3"></i>
                <p class="m-0 text-uppercase">Vuelos</p>
            </div>
        </div>
    </div>
</div>
<style>
.container-fluid.booking {
    background-color: #f7f7f7;
    padding: 20px 0;
}
</style>
<!-- Header End -->

<!-- Booking Start -->
<div class="container-fluid booking" style="padding-top: 20px;">
    <div class="container">
        <div class="bg-light shadow" style="padding: 30px;">
            <div class="row align-items-center" style="min-height: 60px;">
                <div class="col-md-10">
                    <!-- Radio buttons -->
                    <div class="form-group mb-3">
                        <label>
                            <input type="radio" name="tipo_viaje" value="ida_regreso" checked onchange="toggleFields()">
                            Ida y Regreso
                        </label>
                        <label style="margin-left: 20px;">
                            <input type="radio" name="tipo_viaje" value="solo_ida" onchange="toggleFields()"> Solo Ida
                        </label>
                    </div>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-3 mb-md-0">
                                <label for="desde" style="font-size: 12px;font-weight:600;">Desde <font color="red">*</font></label>
                                <select class="custom-select px-3" id="desde" style="height: 47px;">
                                    <option selected>Ciudad origen</option>
                                    <option value="armenia">Armenia</option>
                                    <option value="barranquilla">Barranquilla</option>
                                    <option value="bogota">Bogotá</option>
                                    <option value="bucaramanga">Bucaramanga</option>
                                    <option value="cali">Cali</option>
                                    <option value="cartagena">Cartagena</option>
                                    <option value="cucuta">Cúcuta</option>
                                    <option value="leticia">Leticia</option>
                                    <option value="manizales">Manizales</option>
                                    <option value="medellin">Medellín</option>
                                    <option value="monteria">Montería</option>
                                    <option value="neiva">Neiva</option>
                                    <option value="nuqui">Nuquí</option>
                                    <option value="pasto">Pasto</option>
                                    <option value="pereira">Pereira</option>
                                    <option value="quibdo">Quibdó</option>
                                    <option value="santamarta">Santa Marta</option>
                                    <option value="villavicencio">Villavicencio</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3 mb-md-0">
                                <label for="hacia" style="font-size: 12px;font-weight:600;">Hacia <font color="red">*</font></label>
                                <select class="custom-select px-3" id="hacia" style="height: 47px;">
                                    <option selected>Ciudad destino</option>
                                    <option value="armenia">Armenia</option>
                                    <option value="barranquilla">Barranquilla</option>
                                    <option value="bogota">Bogotá</option>
                                    <option value="bucaramanga">Bucaramanga</option>
                                    <option value="cali">Cali</option>
                                    <option value="cartagena">Cartagena</option>
                                    <option value="cucuta">Cúcuta</option>
                                    <option value="leticia">Leticia</option>
                                    <option value="manizales">Manizales</option>
                                    <option value="medellin">Medellín</option>
                                    <option value="monteria">Montería</option>
                                    <option value="neiva">Neiva</option>
                                    <option value="nuqui">Nuquí</option>
                                    <option value="pasto">Pasto</option>
                                    <option value="pereira">Pereira</option>
                                    <option value="quibdo">Quibdó</option>
                                    <option value="santamarta">Santa Marta</option>
                                    <option value="villavicencio">Villavicencio</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3 mb-md-0">
                                <label for="fecha_ida" style="font-size: 12px;font-weight:600;">Fecha ida <font color="red">*</font>
                                </label>
                                <input type="text" class="form-control px-3" id="fecha_ida" placeholder="Fecha ida" style="height: 47px;" />
                            </div>
                        </div>
                        <div class="col-md-2" id="fecha_regreso_container">
                            <div class="mb-3 mb-md-0">
                                <label for="fecha_regreso" style="font-size: 12px;font-weight:600;">Fecha regreso <font color="red">*
                                    </font></label>
                                <input type="text" class="form-control px-3" id="fecha_regreso"
                                    placeholder="Fecha regreso" style="height: 47px;" />
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="mb-3 mb-md-0">
                                <label for="cantidad_pasajeros" style="font-size: 12px;font-weight:600;">Personas <font color="red">*
                                    </font></label>
                                <input type="number" class="form-control px-3" id="cantidad_pasajeros"
                                    placeholder="Ej: 2" min="1" style="height: 47px;" oninput="validarNumero(this)" />
                                <div id="mensaje_error" style="color: red; display: none;">Por favor, ingresa un número
                                    positivo.</div>
                            </div>
                        </div>


                        <script>
                        function validarNumero(input) {
                            const mensajeError = document.getElementById('mensaje_error');
                            if (input.value < 1) {
                                mensajeError.style.display = 'block';

                            } else {
                                mensajeError.style.display = 'none';
                            }
                        }
                        </script>

                    </div>
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success btn-block" id="submit-btn" type="button"
                        style="height: 47px; margin-top: -2px;" disabled>Continuar</button>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Booking End -->
<?php if (!empty($vuelos)): ?>
<div class="container-fluid py-5" style="background:#f8fafc;">
    <div class="container">
        <div class="text-center mb-4 pb-2">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Aerolíneas Aliadas</h6>
            <h2 class="font-weight-bold" style="color:#0B4F6C;">Rutas y Vuelos Destacados</h2>
            <p class="text-muted mb-0">Selecciona una ruta destacada para prellenar tu cotización en un clic</p>
        </div>

        <div class="row">
            <?php foreach ($vuelos as $vuelo):
                $imgSrc = \App\Models\VuelosModel::obtenerImagenSrc($vuelo);
                $origen = trim((string) ($vuelo['origen'] ?? ''));
                $destino = trim((string) ($vuelo['destino'] ?? ''));
                $aerolinea = trim((string) ($vuelo['aerolinea'] ?? 'Aerolínea Aliada'));
                $etiqueta = trim((string) ($vuelo['etiqueta'] ?? 'Vuelo Destacado'));
                $precio = (float) ($vuelo['precio_desde'] ?? 0);
                $desc = trim((string) ($vuelo['descripcion'] ?? ''));
            ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100 border-0 shadow-sm" style="border-radius:14px;overflow:hidden;">
                        <div class="position-relative" style="cursor:zoom-in;"
                            onclick='verImagenPromoVuelo(<?= json_encode([
                                "img" => $imgSrc,
                                "titulo" => ($origen !== "" || $destino !== "") ? (($origen ?: "Colombia") . " → " . ($destino ?: "Destino")) : $aerolinea,
                                "aerolinea" => $aerolinea,
                                "etiqueta" => $etiqueta,
                                "precio" => $precio,
                                "descripcion" => $desc,
                                "origen" => $origen,
                                "destino" => $destino,
                            ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'
                            title="Haz clic para ver la imagen completa">
                            <img src="<?= esc($imgSrc); ?>" class="card-img-top" alt="<?= esc($origen . ' - ' . $destino); ?>" style="height:220px;object-fit:cover;">
                            <?php if ($etiqueta !== ''): ?>
                                <span class="badge position-absolute" style="top:12px;left:12px;background:#0E7490;color:#fff;padding:6px 12px;border-radius:20px;font-size:12px;">
                                    <?= esc($etiqueta); ?>
                                </span>
                            <?php endif; ?>
                            <?php if ($aerolinea !== ''): ?>
                                <span class="badge position-absolute" style="top:12px;right:12px;background:rgba(11,79,108,0.88);color:#fff;padding:6px 10px;border-radius:8px;font-size:11.5px;">
                                    <i class="fas fa-plane mr-1"></i><?= esc($aerolinea); ?>
                                </span>
                            <?php endif; ?>
                            <span class="badge position-absolute" style="bottom:10px;right:10px;background:rgba(15,23,42,0.78);color:#fff;padding:5px 10px;border-radius:20px;font-size:11px;">
                                <i class="fas fa-search-plus mr-1"></i>Ver completa
                            </span>
                        </div>
                        <div class="card-body d-flex flex-column p-4">
                            <?php if ($origen !== '' || $destino !== ''): ?>
                                <h5 class="card-title font-weight-bold mb-2" style="color:#0B4F6C;">
                                    <?= esc($origen ?: 'Colombia'); ?>
                                    <i class="fas fa-arrow-right mx-2 text-info" style="font-size:14px;"></i>
                                    <?= esc($destino ?: 'Destino'); ?>
                                </h5>
                            <?php else: ?>
                                <h5 class="card-title font-weight-bold mb-2" style="color:#0B4F6C;"><?= esc($aerolinea); ?></h5>
                            <?php endif; ?>

                            <?php if ($desc !== ''): ?>
                                <p class="card-text text-muted small mb-3"><?= esc($desc); ?></p>
                            <?php endif; ?>

                            <div class="mt-auto pt-3 border-top d-flex justify-content-between align-items-center">
                                <div>
                                    <?php if ($precio > 0): ?>
                                        <small class="text-muted d-block" style="line-height:1;">Desde</small>
                                        <span class="font-weight-bold" style="color:#0E7490;font-size:1.15rem;">$<?= number_format($precio, 0, ',', '.'); ?> <small>COP</small></span>
                                    <?php else: ?>
                                        <span class="text-muted small font-weight-bold">Tarifa preferencial</span>
                                    <?php endif; ?>
                                </div>
                                <button type="button" class="btn btn-primary btn-sm px-3 font-weight-bold"
                                    onclick="cotizarRutaDestacada('<?= esc($origen, 'js'); ?>', '<?= esc($destino, 'js'); ?>')">
                                    <i class="fas fa-paper-plane mr-1"></i> Cotizar vuelo
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<script>
function normalizarCiudadVuelo(txt) {
    return (txt || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/\s+/g, '');
}
function seleccionarCiudadEnSelect(selectId, ciudadTexto) {
    const sel = document.getElementById(selectId);
    if (!sel || !ciudadTexto) return;
    const norm = normalizarCiudadVuelo(ciudadTexto);
    for (let i = 0; i < sel.options.length; i++) {
        if (normalizarCiudadVuelo(sel.options[i].value) === norm || normalizarCiudadVuelo(sel.options[i].text) === norm) {
            sel.selectedIndex = i;
            sel.dispatchEvent(new Event('change'));
            return;
        }
    }
    const opt = document.createElement('option');
    opt.value = norm;
    opt.text = ciudadTexto;
    sel.add(opt);
    sel.value = norm;
    sel.dispatchEvent(new Event('change'));
}
function cotizarRutaDestacada(origen, destino) {
    seleccionarCiudadEnSelect('desde', origen);
    seleccionarCiudadEnSelect('hacia', destino);
    const box = document.querySelector('.container-fluid.booking');
    if (box) {
        box.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
    const fIda = document.getElementById('fecha_ida');
    if (fIda) setTimeout(() => fIda.focus(), 450);
}
function verImagenPromoVuelo(data) {
    document.getElementById('vp_modal_titulo').textContent = data.titulo || 'Promoción de Vuelo';
    document.getElementById('vp_modal_sub').textContent = [data.aerolinea, data.etiqueta].filter(Boolean).join(' • ');
    document.getElementById('vp_modal_img').src = data.img || '';
    const descEl = document.getElementById('vp_modal_desc');
    if (data.descripcion) {
        descEl.textContent = data.descripcion;
        descEl.style.display = 'block';
    } else {
        descEl.style.display = 'none';
    }
    const precioEl = document.getElementById('vp_modal_precio');
    precioEl.textContent = data.precio > 0 ? ('Desde $' + Math.round(data.precio).toLocaleString('es-CO') + ' COP') : 'Tarifa preferencial';
    const btnCot = document.getElementById('vp_modal_btn_cotizar');
    btnCot.onclick = function() {
        $('#modalVerPromoVuelo').modal('hide');
        cotizarRutaDestacada(data.origen || '', data.destino || '');
    };
    $('#modalVerPromoVuelo').modal('show');
}
</script>

<!-- Modal Ver Imagen Completa de Promoción de Vuelo -->
<div class="modal fade" id="modalVerPromoVuelo" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);">
                <div>
                    <h5 class="modal-title text-white font-weight-bold mb-0" id="vp_modal_titulo">Promoción de Vuelo</h5>
                    <small class="text-white-50" id="vp_modal_sub"></small>
                </div>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar" style="opacity:0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3 text-center" style="background:#0f172a;">
                <img id="vp_modal_img" src="" alt="Promoción completa" style="max-width:100%;max-height:74vh;width:auto;height:auto;object-fit:contain;border-radius:8px;">
            </div>
            <div class="modal-footer bg-white d-flex flex-wrap justify-content-between align-items-center">
                <div>
                    <div class="font-weight-bold" style="color:#0E7490;font-size:1.05rem;" id="vp_modal_precio"></div>
                    <div class="small text-muted" id="vp_modal_desc" style="display:none;"></div>
                </div>
                <div class="d-flex" style="gap:8px;">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-dismiss="modal">Cerrar</button>
                    <button type="button" class="btn btn-primary btn-sm px-3 font-weight-bold" id="vp_modal_btn_cotizar">
                        <i class="fas fa-paper-plane mr-1"></i> Cotizar este vuelo
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>


<!-- 

<!-- Modal Formulario Datos Personales -->
<div class="modal fade" id="personalDataModal" tabindex="-1" role="dialog" aria-labelledby="personalDataModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius:16px;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#0B4F6C 0%,#0E7490 100%);">
                <h5 class="modal-title text-white font-weight-bold" id="personalDataModalLabel">
                    <i class="fas fa-plane-departure mr-2"></i>Completa tus Datos de Vuelo
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity:0.9;">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4" style="background:#f8fafc;">
                <div class="p-3 rounded mb-4 text-white" style="background:linear-gradient(135deg,#083344 0%,#0E7490 100%);">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <div>
                            <small class="text-white-50 text-uppercase">Origen</small>
                            <h5 class="mb-0 text-white font-weight-bold" id="resumenDesde">-</h5>
                        </div>
                        <div class="text-center px-3">
                            <i class="fas fa-plane fa-lg text-info"></i>
                            <div class="small text-white-50" id="resumenPasajeros">1 pasajero(s)</div>
                        </div>
                        <div class="text-right">
                            <small class="text-white-50 text-uppercase">Destino</small>
                            <h5 class="mb-0 text-white font-weight-bold" id="resumenHacia">-</h5>
                        </div>
                    </div>
                    <div class="mt-2 pt-2 border-top small text-white-50" style="border-color:rgba(255,255,255,0.2)!important;">
                        <i class="fas fa-calendar-alt mr-1"></i> Ida: <strong class="text-white" id="resumenIda">-</strong>
                        &nbsp;&bull;&nbsp; Regreso: <strong class="text-white" id="resumenRegreso">Solo ida</strong>
                    </div>
                </div>

                <p class="small text-muted mb-3">Los campos marcados con (<span class="text-danger font-weight-bold">*</span>) son obligatorios.</p>

                <form id="personalDataForm" class="bg-white p-3 rounded border">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="nombre">Nombre <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nombre" name="nombre" placeholder="Ingresa tu nombre" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="apellido">Apellidos <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="apellido" name="apellido" placeholder="Ingresa tus apellidos" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="cedula">Cédula <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="cedula" name="cedula" minlength="6" maxlength="12"
                                    placeholder="Número de documento" required pattern="\d{6,12}">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="telefono">Teléfono / WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control" id="telefono" maxlength="15"
                                    name="telefono" placeholder="Ej: 3124956232" required>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="correo">Correo electrónico <span class="text-danger">*</span></label>
                        <input type="email" class="form-control" id="correo" name="correo" placeholder="tu@correo.com" required>
                        <small class="text-muted">Te enviaremos la confirmación y cotización de tu vuelo a este correo.</small>
                    </div>
                    <div class="d-flex justify-content-end" style="gap:10px;">
                        <button type="button" class="btn btn-outline-secondary px-4" data-dismiss="modal">Cancelar</button>
                        <button type="submit" class="btn btn-primary px-4 font-weight-bold" id="btnEnviarVuelo">
                            <i class="fas fa-paper-plane mr-1"></i> Enviar Solicitud
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
function toggleFields() {
    const tipoViaje = document.querySelector('input[name="tipo_viaje"]:checked').value;
    const fechaRegresoContainer = document.getElementById('fecha_regreso_container');
    const fechaRegresoInput = document.getElementById('fecha_regreso');

    if (tipoViaje === "solo_ida") {
        fechaRegresoContainer.style.display = "none";
        fechaRegresoInput.removeAttribute('required');
        fechaRegresoInput.value = ""; // Limpiar el valor de regreso
    } else {
        fechaRegresoContainer.style.display = "block";
        fechaRegresoInput.setAttribute('required', 'required');
    }

    checkFields(); // Revalidar campos
}

function checkFields() {
    const tipoViaje = document.querySelector('input[name="tipo_viaje"]:checked').value;
    const desdeSelect = document.getElementById("desde");
    const fechaIdaInput = document.getElementById("fecha_ida");
    const fechaRegresoInput = document.getElementById("fecha_regreso");
    const cantidadPasajerosInput = document.getElementById("cantidad_pasajeros");
    const haciaSelect = document.getElementById("hacia");
    const submitBtn = document.getElementById("submit-btn");

    const todosCamposLlenos = desdeSelect.value !== "Selecciona ciudad" &&
        fechaIdaInput.value !== "" &&
        cantidadPasajerosInput.value !== "" &&
        haciaSelect.value !== "Selecciona ciudad";

    const esIdaYRegreso = tipoViaje === "ida_regreso" && fechaRegresoInput.value !== "";

    submitBtn.disabled = !(todosCamposLlenos && (tipoViaje === "solo_ida" || esIdaYRegreso));
}

document.addEventListener("DOMContentLoaded", function() {
    toggleFields(); // Para inicializar el estado según la selección predeterminada

    flatpickr("#fecha_ida", {
        minDate: "today",
        dateFormat: "Y-m-d",
        onChange: function(selectedDates, dateStr, instance) {
            flatpickr("#fecha_regreso", {
                minDate: dateStr,
                dateFormat: "Y-m-d"
            });
        }
    });

    flatpickr("#fecha_regreso", {
        minDate: "today",
        dateFormat: "Y-m-d"
    });

    document.querySelectorAll('input[name="tipo_viaje"]').forEach(function(element) {
        element.addEventListener('change', toggleFields);
    });

    $('#submit-btn').click(function() {
        const desde = $('#desde').val() || '-';
        const hacia = $('#hacia').val() || '-';
        const ida = $('#fecha_ida').val() || '-';
        const regreso = $('#fecha_regreso').val() || 'Solo ida';
        const pasajeros = $('#cantidad_pasajeros').val() || '1';
        $('#resumenDesde').text(desde);
        $('#resumenHacia').text(hacia);
        $('#resumenIda').text(ida);
        $('#resumenRegreso').text(regreso);
        $('#resumenPasajeros').text(pasajeros + ' pasajero(s)');
        $('#personalDataModal').modal('show');
    });

    $('#personalDataForm').submit(function(e) {
        e.preventDefault();

        const $btn = $('#btnEnviarVuelo');
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Enviando...');

        let formData = {
            desde: $('#desde').val(),
            fecha_ida: $('#fecha_ida').val(),
            fecha_regreso: $('#fecha_regreso').val(),
            cantidad_pasajeros: $('#cantidad_pasajeros').val(),
            hacia: $('#hacia').val(),
            nombre: $('#nombre').val(),
            apellido: $('#apellido').val(),
            cedula: $('#cedula').val(),
            correo: $('#correo').val(),
            telefono: $('#telefono').val()
        };
        let base_url = "<?= base_url() ?>";

        $.ajax({
            url: base_url + 'vuelos/reservar',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                swal({
                    title: "¡Solicitud enviada!",
                    text: "Hemos recibido tu solicitud de vuelo y te enviamos confirmación a tu correo.",
                    icon: "success",
                    button: "OK",
                }).then(function() {
                    document.querySelector('#personalDataForm').reset();
                    $('#personalDataModal').modal('hide');
                    location.reload();
                });
            },
            error: function() {
                swal({
                    title: "Error",
                    text: "No se pudo enviar la solicitud. Intenta nuevamente.",
                    icon: "error",
                    button: "OK",
                });
            },
            complete: function() {
                $btn.prop('disabled', false).html('<i class="fas fa-paper-plane mr-1"></i> Enviar Solicitud');
            }
        });
    });

    // Agregar event listeners para los cambios en los campos de entrada
    document.getElementById("desde").addEventListener("change", checkFields);
    document.getElementById("fecha_ida").addEventListener("change", checkFields);
    document.getElementById("fecha_regreso").addEventListener("change", checkFields);
    document.getElementById("cantidad_pasajeros").addEventListener("input", checkFields);
    document.getElementById("hacia").addEventListener("change", checkFields);
});
</script> -->



<!-- Vuelos Disponibles End -->