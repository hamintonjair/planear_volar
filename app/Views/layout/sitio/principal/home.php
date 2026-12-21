<!-- Destination Start -->
<div class="container-fluid py-0">
    <div class="container pt-5 pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Destinos</h6>
            <h1>Explora los Mejores Destinos</h1>
        </div>
        <div class="row">
            <!-- Limitar a los primeros 3 destinos -->
            <?php $paquetes_mostrados = array_slice($destinos, 0, 3); ?>
            <?php foreach ($paquetes_mostrados as $destino) : ?>
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="destination-item position-relative overflow-hidden mb-2" style="height:200px;">
                        <img class="img-fluid destino-img" src="<?php echo base_url(); ?>uploads/<?php echo $destino['foto']; ?>" alt="">
                        <a class="destination-overlay text-white text-decoration-none" href="" data-toggle="modal" data-target="#detallesModal" data-id="<?php echo $destino['id']; ?>">
                            <h5 class="text-white"><?php echo $destino['nombre']; ?></h5>
                            <span><?php echo $destino['municipio']; ?> Ciudades</span>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="col-lg-5">
                <a style="border-radius: 5px;" class="btn btn-primary" href="<?php echo base_url() ?>destino" role="button">Ir</a>
            </div>

        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="detallesModal" tabindex="-1" role="dialog" aria-labelledby="descripcionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document"> <!-- modal-lg para un modal más ancho -->
        <div class="modal-content">
            <div class="modal-header bg-purple text-white"> <!-- Morado -->
                <h5 class="modal-title" id="descripcionModalLabel" style="color:#fff">Información completa la ciudad</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Aquí se cargará la descripción completa -->
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script>
    $(document).ready(function() {
        $('#detallesModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget); // Botón que disparó el modal
            var destinoId = button.data('id'); // Extraer el ID del detalle

            var modal = $(this);
            modal.find('.modal-body').html('Cargando...'); // Mensaje temporal mientras se carga el detalle

            // Realizar la solicitud AJAX
            $.ajax({
                url: '<?php echo base_url(); ?>destinos/detalles/' + destinoId, // URL de la solicitud
                type: 'GET',
                dataType: 'json', // Esperamos una respuesta en formato JSON
                success: function(response) {
                    if (response.ok) {
                        modal.find('.modal-body').html(response.data); // Actualizar el contenido del modal con el detalle
                    } else {
                        modal.find('.modal-body').html('Error al cargar el detalle.');
                    }
                },
                error: function() {
                    modal.find('.modal-body').html('Ocurrió un error al cargar el detalle.');
                }
            });
        });
    });
</script>
<!-- Destination End -->

<?php

use App\Models\DestinoModel;

$destinoModel = new DestinoModel();; ?>

<!-- Packages Start -->
<div class="container-fluid">
    <div class="container pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Paquetes</h6>
            <h1>Paquetes Turísticos Perfectos</h1>
        </div>
        <div class="row">
            <!-- Limitar a los primeros 6 paquetes -->
            <?php $paquetes_mostrados = array_slice($paquetes, 0, 6); ?>
            <?php foreach ($paquetes_mostrados as $paquete) : ?>
                <?php
                $nombre_ciudad = $destinoModel->find($paquete['ciudad_id'])['nombre'];

                // Obtener las primeras 10 palabras de la descripción
                $descripcion_completa = $paquete['descripcion'];
                $nombre_completa = $paquete['nombre_paquete'];

                // Combinar el nombre del paquete con la descripción
                $descripcion_con_nombre = $nombre_completa . ' - ' . $descripcion_completa;

                // Obtener las primeras 10 palabras de la combinación
                $primeras_palabras = implode(' ', array_slice(explode(' ', $descripcion_con_nombre), 0, 10)) . '...';
                ?>

                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="package-item bg-white mb-2" style="width: 350px; height: 500px; overflow: hidden; border-radius:30px;">
                        <div class="img-container">
                            <img class="img-fluid" src="<?php echo \App\Models\PaqueteFotoModel::resolverUrlFoto($paquete['foto']); ?>" data-toggle="modal" data-target="#descripcionModal" data-id="<?php echo $paquete['id']; ?>" style="cursor: pointer; width: 100%; height: 100%; object-fit: cover;" alt="<?php echo htmlspecialchars($paquete['nombre_paquete'], ENT_QUOTES, 'UTF-8'); ?>">
                        </div>
                        <div class="p-4">
                            <div class="d-flex justify-content-between mb-3">
                                <small class="m-0"><i class="fa fa-map-marker-alt text-primary mr-2"></i><?php echo $nombre_ciudad; ?></small>
                                <small class="m-0"><i class="fa fa-calendar-alt text-primary mr-2"></i><?php echo $paquete['tiempo_estadia']; ?></small>
                                <small class="m-0"><i class="fa fa-user text-primary mr-2"></i><?php echo $paquete['cant_personas']; ?></small>
                            </div>
                            <a class="h5 text-decoration-none descripcion-corta" data-toggle="modal" data-target="#descripcionModal" data-id="<?php echo $paquete['id']; ?>" style="cursor: pointer;"> <?php echo $primeras_palabras ?><h6>(<font color="red">más</font>)</h6></a>
                            <div class="border-top mt-4 pt-4">
                                <div class="d-flex justify-content-between">
                                    <h5 class="m-0">$<?php echo number_format($paquete['costo'], 2, ',','.'); ?></h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            <?php endforeach; ?>
            <div class="col-lg-5">
                <a style="border-radius: 5px;" class="btn btn-primary" href="<?php echo base_url() ?>paquetes" role="button">Ir</a>
            </div>
        </div>
    </div>
</div>
<!-- Modal -->
<div class="modal fade" id="descripcionModal" tabindex="-1" role="dialog" aria-labelledby="descripcionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-purple text-white">
                <h5 class="modal-title" id="descripcionModalLabel" style="color:#fff">Descripción Completa del paquete</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Aquí se cargará la descripción completa -->
            </div>
            <div class="footer m-3">
                <a id="btnReservarModalHome" href="<?php echo base_url() ?>paquetes" class="btn btn-primary py-md-3 px-md-5 mt-2">Reservar ahora</a>

            </div>

        </div>
    </div>
</div>
<!-- Packages End -->


<!-- JavaScript para manejar el modal y la galería de fotos -->
<script>
    $(document).ready(function() {
        function initPkgGallery($modal) {
            var $gallery = $modal.find('.pv-pkg-gallery');
            if (!$gallery.length) return;
            var $thumbs = $gallery.find('.pv-pkg-thumb');
            var total = $thumbs.length;
            if (total <= 1) return;
            var current = 0;

            function showSlide(idx) {
                current = (idx + total) % total;
                var $t = $thumbs.eq(current);
                $gallery.find('#pvPkgMainImg').attr('src', $t.data('src'));
                $thumbs.removeClass('active');
                $t.addClass('active');
                $gallery.find('#pvPkgCounter').text((current + 1) + ' / ' + total);
            }

            $thumbs.off('click').on('click', function() {
                showSlide(parseInt($(this).data('index'), 10));
            });
            $gallery.find('.pv-pkg-prev').off('click').on('click', function() {
                showSlide(current - 1);
            });
            $gallery.find('.pv-pkg-next').off('click').on('click', function() {
                showSlide(current + 1);
            });
        }

        $('#descripcionModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var paqueteId = button.data('id');
            var modal = $(this);
            modal.find('#btnReservarModalHome').attr('href', '<?php echo base_url('paquetes?paquete='); ?>' + paqueteId + '#reserva-ahora');
            modal.find('.modal-title').text('Detalle del paquete');
            modal.find('.modal-body').html('<div class="text-center py-5 text-muted"><i class="fa fa-spinner fa-spin fa-2x mb-2"></i><div>Cargando paquete...</div></div>');

            $.ajax({
                url: '<?php echo base_url(); ?>paquetes/descripcion/' + paqueteId,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.ok) {
                        if (response.titulo) {
                            modal.find('.modal-title').text(response.titulo);
                        }
                        modal.find('.modal-body').html(response.data);
                        initPkgGallery(modal);
                    } else {
                        modal.find('.modal-body').html('<div class="alert alert-warning">Error al cargar la descripción.</div>');
                    }
                },
                error: function() {
                    modal.find('.modal-body').html('<div class="alert alert-danger">Ocurrió un error al cargar la descripción.</div>');
                }
            });
        });
    });
</script>

<!-- CSS para asegurar que todas las fotos sean del mismo tamaño y personalizar el modal -->
<style>
    .img-container {
        height: 200px;
        overflow: hidden;
        position: relative;
    }

    .img-container img {
        object-fit: cover;
        height: 100%;
        width: 100%;
        display: block;
    }

    .modal-dialog.modal-lg {
        max-width: 880px;
    }

    .modal-header.bg-purple {
        background: linear-gradient(135deg, #0B4F6C 0%, #0E7490 100%);
    }

    .modal-header.bg-purple .close {
        color: white;
        opacity: 0.9;
    }

    .pv-pkg-stage {
        position: relative;
        width: 100%;
        height: 360px;
        background: #082032;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .pv-pkg-stage img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        background: #082032;
    }

    .pv-pkg-nav {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: none;
        background: rgba(11, 79, 108, 0.82);
        color: #ffffff;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.2s;
    }

    .pv-pkg-nav:hover { background: #0E7490; }
    .pv-pkg-prev { left: 12px; }
    .pv-pkg-next { right: 12px; }

    .pv-pkg-counter {
        position: absolute;
        bottom: 12px;
        right: 14px;
        background: rgba(0, 0, 0, 0.65);
        color: #fff;
        padding: 4px 12px;
        border-radius: 999px;
        font-size: 12.5px;
        font-weight: 600;
    }

    .pv-pkg-thumbs {
        display: flex;
        gap: 8px;
        margin-top: 10px;
        overflow-x: auto;
        padding-bottom: 4px;
    }

    .pv-pkg-thumb {
        border: 2px solid transparent;
        border-radius: 8px;
        padding: 0;
        width: 78px;
        height: 56px;
        overflow: hidden;
        cursor: pointer;
        background: #e2e8f0;
        flex-shrink: 0;
        opacity: 0.72;
        transition: all 0.2s;
    }

    .pv-pkg-thumb.active,
    .pv-pkg-thumb:hover {
        border-color: #0E7490;
        opacity: 1;
    }

    .pv-pkg-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .pv-pkg-meta {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
    }

    .pv-pkg-pill {
        background: #f0f9ff;
        color: #0B4F6C;
        border: 1px solid #bae6fd;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 600;
    }

    .pv-pkg-price {
        margin-left: auto;
        background: linear-gradient(135deg, #0B4F6C 0%, #0E7490 100%);
        color: #ffffff;
        padding: 6px 16px;
        border-radius: 999px;
        font-size: 16px;
        font-weight: 700;
    }

    .pv-pkg-desc {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 18px 20px;
        line-height: 1.65;
        color: #334155;
        font-size: 14.5px;
    }

    .pv-pkg-desc-title {
        color: #0B4F6C;
        font-weight: 700;
        margin-bottom: 10px;
    }

    @media (max-width: 576px) {
        .pv-pkg-stage { height: 240px; }
        .pv-pkg-price { margin-left: 0; }
    }
</style>

<!-- Reservation Start -->
<div class="container-fluid bg-registration " style="margin: 20px 0;">
    <div class="container ">
        <div class="row align-items-center">
            <div class="col-lg-7 mb-5 mb-lg-0">
                <?php if (!empty($ofertas)) { ?>

                    <?php foreach ($ofertas as $oferta) : ?>

                        <?php if ($oferta['estado'] == 'Aplicado') { ?>
                            <div class="mb-4">
                                <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;"><?php echo $oferta['nombre']; ?></h6>
                                <h1 class="text-white"><span class="text-primary"><?php echo $oferta['descuento']; ?></span> <?php echo $oferta['dirigido']; ?></h1>
                            </div>
                            <p class="text-white" style="text-align: justify;"><?php echo $oferta['descripcion']; ?></p>

                        <?php } else { ?>
                            <h3 class="text-white" style="text-align: center;">No hay oferta en estos momentos</h3>
                    <?php }
                    endforeach; ?>
                <?php } else { ?>
                    <h3 class="text-white" style="text-align: center;">No hay oferta en estos momentos</h3>

                <?php }; ?>
            </div>

            <div class="col-lg-5">
                <div class="card border-0">
                    <div class="card-header bg-primary text-center p-4">
                        <h1 class="text-white m-0">Reserva Ahora</h1>
                    </div>
                    <div class="card-body rounded-bottom bg-white p-5">
                        <form id="reservaForm" action="<?php echo base_url(); ?>reservar" method="POST">
                            <div class="form-group">
                                <input type="text" name="nombre" class="form-control p-4" placeholder="Nombre" required="required" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="apellidos" class="form-control p-4" placeholder="Apellidos" required="required" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="cedula" class="form-control p-4" placeholder="Cédula / Documento" minlength="6" maxlength="15" pattern="\d{6,15}" required="required" />
                            </div>
                            <div class="form-group">
                                <input type="text" name="telefono" class="form-control p-4" placeholder="Teléfono" required="required" />
                            </div>
                            <div class="form-group">
                                <input type="email" name="correo" class="form-control p-4" placeholder="Correo Electrónico" required="required" />
                            </div>
                            <div class="form-group">
                                <select name="destino" class="custom-select px-4" style="height: 47px;" required>
                                    <option selected>Selecciona un destino</option>
                                    <?php foreach ($paquetes as $paquete) : ?>
                                        <option value="<?php echo $paquete['id']; ?>"><?php echo $paquete['nombre_paquete']; ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <button class="btn btn-primary btn-block py-3" type="submit">Reservar Ahora</button>
                            </div>
                        </form>
                        <!-- Agrega un contenedor para mostrar el mensaje -->
                        <div id="mensaje" class="alert" style="display: none;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#reservaForm').submit(function(event) {
            event.preventDefault(); // Evita el envío del formulario por defecto

            // Realiza la solicitud AJAX para enviar el formulario
            $.ajax({
                url: $(this).attr('action'),
                type: $(this).attr('method'),
                data: $(this).serialize(),
                dataType: 'json',
                success: function(response) {
                    // Muestra el mensaje de respuesta
                    $('#mensaje').removeClass('alert-success alert-danger');
                    if (response.ok) {
                        document.querySelector('#reservaForm').reset();
                        $('#mensaje').addClass('alert-success').text(response.message).show();


                    } else {
                        $('#mensaje').addClass('alert-danger').text(response.message).show();
                    }
                },
                error: function() {
                    // Maneja errores de la solicitud AJAX
                    $('#mensaje').addClass('alert-danger').text('Error al enviar el formulario.').show();
                }
            });
        });
    });
</script>
<!-- Reservation End -->


<!-- Team Start -->
<div class="container-fluid ">
    <div class="container  pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Guías</h6>
            <h1>Nuestros Guías de Viaje</h1>
        </div>
        <div class="row">
            <!-- Limitar a los primeros 6 guias -->
            <?php $paquetes_mostrados = array_slice($guias, 0, 4); ?>
            <?php foreach ($paquetes_mostrados as $guia) : ?>
                <div class="col-lg-3 col-md-4 col-sm-6 pb-2">
                    <div class="team-item bg-white mb-4">
                        <div class="team-img position-relative overflow-hidden">
                            <img class="img-fluid w-100" src="<?php echo base_url(); ?>uploads/<?php echo $guia['foto']; ?>" alt="">
                            <div class="team-social">
                                <?php if (!empty($guia['facebook'])); { ?>
                                    <a class="btn btn-outline-primary btn-square" href="<?php echo $guia['facebook'] ?>" target="_blank"><i class="fab fa-facebook-f"></i></a>

                                <?php } ?>
                                <?php if (!empty($guia['facebook'])); { ?>
                                    <a class="btn btn-outline-primary btn-square" href="<?php echo $guia['instagram'] ?>" target="_blank"><i class="fab fa-instagram"></i></a>

                                <?php } ?>
                            </div>
                        </div>
                        <div class="text-center py-4">
                            <h5 class="text-truncate"><?php echo $guia['nombre']; ?></h5>
                            <p class="m-0">Designado</p>

                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
            <div class="col-lg-5">
                <a style="border-radius: 5px;" class="btn btn-primary" href="<?php echo base_url() ?>guias" role="button">Ir</a>
            </div>
        </div>
    </div>
</div>
<!-- Team End -->

<!-- Testimonial Start -->
<div class="container-fluid ">
    <div class="container  pb-3">
        <div class="text-center mb-3 pb-3">
            <h6 class="text-primary text-uppercase" style="letter-spacing: 5px;">Testimonios</h6>
            <h1>Qué Dicen Nuestros Clientes</h1>
        </div>
        <div class="owl-carousel testimonial-carousel">
            <?php foreach ($testimonios as $testimonio) : ?>
                <div class="text-center pb-4">
                    <img class="img-fluid mx-auto" src="<?php echo base_url(); ?>uploads/<?php echo $testimonio['foto']; ?>" style="width: 100px; height: 100px;">
                    <div class="testimonial-text bg-white p-4 mt-n5">
                        <p class="mt-5"><?php echo $testimonio['descripcion']; ?></p>
                        <h5 class="text-truncate"><?php echo $testimonio['nombre_cliente']; ?></h5>
                        <span><?php echo $testimonio['profesion']; ?></span>
                    </div>
                </div>
            <?php endforeach; ?>

        </div>
        <div class="col-lg-5">
            <a style="border-radius: 5px;" class="btn btn-primary" href="<?php echo base_url() ?>testimonio" role="button">Ir</a>
        </div>
    </div>
</div>
<!-- Testimonial End -->


<!-- Blog End -->