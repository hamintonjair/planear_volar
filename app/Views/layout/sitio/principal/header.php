<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Brisa & Destino</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="<?php echo base_url(); ?>assets/img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <!-- <link href="<?php echo base_url(); ?>assets/css/cloudflare/font_awesome.all.min.css" rel="stylesheet"> -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <!-- Libraries Stylesheet -->
    <link href="<?php echo base_url(); ?>assets/lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="<?php echo base_url(); ?>assets/css/style.css?v=20261220" rel="stylesheet">
    <link href="<?php echo base_url(); ?>assets/css/styleP.css?v=20261220" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .navbar-light .navbar-nav .nav-link.active {
            color: #0E7490 !important;
            font-weight: 700 !important;
            border-bottom: 3px solid #0E7490;
        }
        .dropdown-menu .dropdown-item:hover,
        .dropdown-menu .dropdown-item:focus,
        .dropdown-menu .dropdown-item.active {
            background-color: #0E7490 !important;
            color: #ffffff !important;
        }
    </style>

</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid pt-3 d-none d-lg-block" style="background-color:  #0E7490; color: #ffffff; text-shadow: none; ">

        <div class="container">
            <div class="row">
            <?php foreach ($configuracion as $con) { ?>
                <div class="col-lg-6 text-center text-lg-left mb-0 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <p><i class="fa fa-envelope mr-2"></i><?php echo $con['correo'] ?></p>
                        <p class="text-body px-3">|</p>
                        <p><i class="fa fa-phone-alt mr-2"></i><?php echo $con['telefono'] ?></p>
                    </div>
                </div>
                <div class="col-lg-6 text-center text-lg-right">
                    <div class="d-inline-flex align-items-center">
                        <?php
                        $redesTop = [
                            ['url' => trim((string) ($con['facebook'] ?? '')), 'icon' => 'fab fa-facebook-f', 'title' => 'Facebook'],
                            ['url' => trim((string) ($con['twitter'] ?? '')), 'icon' => 'fab fa-twitter', 'title' => 'Twitter / X'],
                            ['url' => trim((string) ($con['linkedin'] ?? '')), 'icon' => 'fab fa-linkedin-in', 'title' => 'LinkedIn'],
                            ['url' => trim((string) ($con['instagram'] ?? '')), 'icon' => 'fab fa-instagram', 'title' => 'Instagram'],
                            ['url' => trim((string) ($con['youtube'] ?? '')), 'icon' => 'fab fa-youtube', 'title' => 'YouTube'],
                        ];
                        foreach ($redesTop as $red) :
                            if ($red['url'] === '') continue;
                            $hrefRed = preg_match('#^https?://#i', $red['url']) ? $red['url'] : ('https://' . ltrim($red['url'], '/'));
                        ?>
                        <a class="text-white px-3" href="<?php echo esc($hrefRed); ?>" target="_blank" rel="noopener noreferrer" title="<?php echo $red['title']; ?>">
                            <i class="<?php echo $red['icon']; ?>"></i>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php }; ?>

            </div>
        </div>
    </div>
    <!-- Topbar End -->

<?php
    $uriActual = trim(uri_string(), '/');
    $esHome = ($uriActual === '' || $uriActual === 'home');
    $esVuelos = (strpos($uriActual, 'vuelos') === 0);
    $esPaquetes = (strpos($uriActual, 'paquetes') === 0);
    $esTrabajos = (strpos($uriActual, 'trabaja_con_nosotros') === 0 || strpos($uriActual, 'trabajos') === 0);
    $esDestino = (strpos($uriActual, 'destino') === 0);
    $esGuias = (strpos($uriActual, 'guias') === 0);
    $esTestimonio = (strpos($uriActual, 'testimonio') === 0);
    $esMas = ($esTrabajos || $esDestino || $esGuias || $esTestimonio);
    $esAcerca = (strpos($uriActual, 'acerca_de') === 0);
    $esContacto = (strpos($uriActual, 'contactanos') === 0);
?>
<!-- Navbar Start -->
<div class="container-fluid position-relative nav-bar p-0">
    <div class="container-lg position-relative p-0 px-lg-3" style="z-index: 9;">
        <nav class="navbar navbar-expand-lg bg-light navbar-light shadow-lg py-3 py-lg-0 pl-3 pl-lg-5">
            <a href="<?php echo base_url(); ?>" class="navbar-brand">
                <img src="<?php echo \App\Models\ConfiguracionModel::obtenerLogoUrl(); ?>" alt="Brisa & Destino" style="max-height: 76px; border-radius: 12px;">
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between px-3" id="navbarCollapse">
                <div class="navbar-nav ml-auto py-0">
                    <a href="<?php echo base_url(); ?>" class="nav-item nav-link <?php echo $esHome ? 'active' : ''; ?>">Home</a>
                    <?php if (\App\Models\ConfiguracionModel::mostrarVuelosHabilitado()): ?>
                    <a href="<?php echo base_url(); ?>vuelos" class="nav-item nav-link <?php echo $esVuelos ? 'active' : ''; ?>">Vuelos</a>
                    <?php endif; ?>
                    <a href="<?php echo base_url(); ?>paquetes" class="nav-item nav-link <?php echo $esPaquetes ? 'active' : ''; ?>">Paquetes turísticos</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle <?php echo $esMas ? 'active' : ''; ?>" id="navbarDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">Más</a>
                        <div class="dropdown-menu border-0 rounded-0 m-0" aria-labelledby="navbarDropdown">
                            <a href="<?php echo base_url(); ?>trabaja_con_nosotros" class="dropdown-item <?php echo $esTrabajos ? 'active' : ''; ?>">Trabaja con nosotros</a>
                            <a href="<?php echo base_url(); ?>destino" class="dropdown-item <?php echo $esDestino ? 'active' : ''; ?>">Destino</a>
                            <a href="<?php echo base_url(); ?>guias" class="dropdown-item <?php echo $esGuias ? 'active' : ''; ?>">Guías de viajes</a>
                            <a href="<?php echo base_url(); ?>testimonio" class="dropdown-item <?php echo $esTestimonio ? 'active' : ''; ?>">Testimonio</a>
                        </div>
                    </div>
                    <a href="<?php echo base_url(); ?>acerca_de" class="nav-item nav-link <?php echo $esAcerca ? 'active' : ''; ?>">Acerca de</a>
                    <a href="<?php echo base_url(); ?>contactanos" class="nav-item nav-link <?php echo $esContacto ? 'active' : ''; ?>">Contactos</a>
                </div>
            </div>
        </nav>
    </div>
</div>

