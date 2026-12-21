<!-- Footer Start -->
<div class="container-fluid " style="background-color:  #0E7490; color: #ffffff; text-shadow: none; margin-top: 10px; ">
    <div class="row pt-5" style="margin-left:10px ;">
        <?php foreach ($configuracion as $con) { ?>
            <div class="col-lg-4 col-md-6 mb-5">
                <a href="<?php echo base_url(); ?>" class="navbar-brand">
                    <img src="<?php echo \App\Models\ConfiguracionModel::obtenerLogoUrl(); ?>" alt="Brisa & Destino" style="max-height: 76px; border-radius: 12px; background:#fff; padding:6px 12px;">
                </a>
                <?php
                $redesFoot = [
                    ['url' => trim((string) ($con['twitter'] ?? '')), 'icon' => 'fab fa-twitter', 'title' => 'Twitter / X'],
                    ['url' => trim((string) ($con['facebook'] ?? '')), 'icon' => 'fab fa-facebook-f', 'title' => 'Facebook'],
                    ['url' => trim((string) ($con['linkedin'] ?? '')), 'icon' => 'fab fa-linkedin-in', 'title' => 'LinkedIn'],
                    ['url' => trim((string) ($con['instagram'] ?? '')), 'icon' => 'fab fa-instagram', 'title' => 'Instagram'],
                    ['url' => trim((string) ($con['youtube'] ?? '')), 'icon' => 'fab fa-youtube', 'title' => 'YouTube'],
                ];
                $redesActivas = array_filter($redesFoot, static fn($r) => $r['url'] !== '');
                if (!empty($redesActivas)) :
                ?>
                <h6 class="text-white text-uppercase mt-4 mb-3" style="letter-spacing: 5px;">Síguenos</h6>
                <div class="d-flex justify-content-start">
                    <?php foreach ($redesActivas as $red) :
                        $hrefRed = preg_match('#^https?://#i', $red['url']) ? $red['url'] : ('https://' . ltrim($red['url'], '/'));
                    ?>
                    <a class="btn btn-outline-light btn-square mr-2" href="<?php echo esc($hrefRed); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo $red['title']; ?>">
                        <i class="<?php echo $red['icon']; ?>"></i>
                    </a>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

            </div>
            <div class="col-lg-4 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">Nuestros Servicios</h5>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-white-50 mb-2" href="<?php echo base_url() ?>acerca_de"><i class="fa fa-angle-right mr-2"></i>Acerca de nosotros</a>
                    <a class="text-white-50 mb-2" href="<?php echo base_url() ?>destino"><i class="fa fa-angle-right mr-2"></i>Destinos</a>
                    <a class="text-white-50 mb-2" href="<?php echo base_url() ?>trabaja_con_nosotros"><i class="fa fa-angle-right mr-2"></i>Trabaja con nosotros</a>
                    <a class="text-white-50 mb-2" href="<?php echo base_url() ?>paquetes"><i class="fa fa-angle-right mr-2"></i>Paquetes tutisticos</a>
                    <a class="text-white-50 mb-2" href="<?php echo base_url() ?>guias"><i class="fa fa-angle-right mr-2"></i>Guias</a>
                    <a class="text-white-50 mb-2" href="<?php echo base_url() ?>testimonio"><i class="fa fa-angle-right mr-2"></i>Testimonios</a>
                    <?php if (\App\Models\ConfiguracionModel::mostrarVuelosHabilitado()): ?>
                    <a class="text-white-50" href="<?php echo base_url() ?>vuelos"><i class="fa fa-angle-right mr-2"></i>Vuelos</a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-5">
                <h5 class="text-white text-uppercase mb-4" style="letter-spacing: 5px;">Contactanos</h5>
                <p><i class="fa fa-map-marker-alt mr-2"></i><?php echo $con['direccion'] ?> (<?php echo $con['ciudad'] ?>)</p>
                <p><i class="fa fa-phone-alt mr-2"></i><?php echo $con['telefono'] ?></p>
                <p><i class="fa fa-envelope mr-2"></i><?php echo $con['correo'] ?></p>

            </div>
        <?php }; ?>
    </div>
</div>

<div class="container-fluid text-white border-top py-4 px-sm-3 px-md-5" style="background-color: #0E7490 !important;">
    <div class="row">
        <div class="col-lg-6 text-center text-md-left mb-3 mb-md-0">
            <p class="m-0 text-white-50">Copyright &copy; <?php echo date("Y"); ?> Brisa & Destino • Todos los derechos reservados.
            </p>
        </div>
        <div class="col-lg-6 text-center text-md-right">
            <p class="m-0 text-white-50">Desarrollado por <a href="https://dev-jojama.onrender.com/" target="_blank" rel="noopener noreferrer" style="color:#fff;font-weight:bold;text-decoration:underline;">Developer Jojama — Visite mi página web</a>
            </p>
        </div>
    </div>
</div>
<!-- Footer End -->
<?php
$waEmpresa = !empty($con['nombre_empresa']) ? trim((string) $con['nombre_empresa']) : 'Brisa & Destino';
$waTel = preg_replace('/\D+/', '', (string) ($con['telefono'] ?? ''));
if ($waTel !== '' && strpos($waTel, '57') !== 0) {
    $waTel = '57' . $waTel;
}
$uriWa = trim(uri_string(), '/');
if (strpos($uriWa, 'vuelos') === 0) {
    $waTexto = "Hola {$waEmpresa}, estoy visitando la sección de Vuelos y me gustaría recibir información y cotización.";
} elseif (strpos($uriWa, 'paquetes') === 0) {
    $waTexto = "Hola {$waEmpresa}, estoy interesado(a) en sus Paquetes Turísticos y me gustaría recibir más información.";
} elseif (strpos($uriWa, 'destino') === 0) {
    $waTexto = "Hola {$waEmpresa}, estoy explorando sus Destinos y quisiera asesoría para planear mi viaje.";
} elseif (strpos($uriWa, 'trabaja_con_nosotros') === 0) {
    $waTexto = "Hola {$waEmpresa}, tengo una consulta sobre las vacantes publicadas en Trabaja con Nosotros.";
} else {
    $waTexto = "Hola {$waEmpresa}, me gustaría recibir información y asesoría sobre sus viajes, vuelos y paquetes turísticos.";
}
$waHref = 'https://wa.me/' . $waTel . '?text=' . rawurlencode($waTexto);
?>
<a href="<?php echo $waHref; ?>" class="whatsapp-float" target="_blank" rel="noopener noreferrer" title="Escríbenos por WhatsApp">
    <i class="fab fa-whatsapp"></i>
</a>
<!-- Fin seccion whatsapp -->

<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="fa fa-angle-double-up"></i></a>


<!-- JavaScript Libraries -->
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
<script src="<?php echo base_url(); ?>assets/lib/easing/easing.min.js"></script>
<script src="<?php echo base_url(); ?>assets/lib/owlcarousel/owl.carousel.min.js"></script>
<script src="<?php echo base_url(); ?>assets/lib/tempusdominus/js/moment.min.js"></script>
<script src="<?php echo base_url(); ?>assets/lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="<?php echo base_url(); ?>assets/lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="<?php echo base_url(); ?>assets/js/sweetalert.min.js"></script>

<!-- Contact Javascript File -->
<script src="<?php echo base_url(); ?>assets/mail/jqBootstrapValidation.min.js"></script>
<script src="<?php echo base_url(); ?>assets/mail/contact.js"></script>

<!-- Template Javascript -->
<script src="<?php echo base_url(); ?>assets/js/main.js?v=20261220"></script>
<script src="<?php echo base_url(); ?>assets/js/admin/function_sitio.js"></script>
<script src="<?php echo base_url(); ?>assets/js/admin/function_admin.js"></script>


</body>

</html>