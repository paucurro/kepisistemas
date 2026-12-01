<?php
require_once('libreria.php');
?>
<!DOCTYPE html>
<!--[if IE 8]>
<html class="ie ie8"> <![endif]-->
<!--[if IE 9]>
<html class="ie ie9"> <![endif]-->
<!--[if gt IE 9]><!-->
<html> <!--<![endif]-->
<head>
    <?php require_once('ls_head.php'); ?>

    <!-- mobile settings -->
    <meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0"/>
    <!--[if IE]>
    <meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->

    <!-- WEB FONTS : use %7C instead of | (pipe) -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400%7CRaleway:300,400,500,600,700%7CLato:300,400,400italic,600,700" rel="stylesheet" type="text/css"/>

    <!-- CORE CSS -->
    <link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css"/>

    <!-- THEME CSS -->
    <link href="assets/css/essentials.css" rel="stylesheet" type="text/css"/>
    <link href="assets/css/layout.css" rel="stylesheet" type="text/css"/>

    <!-- PAGE LEVEL SCRIPTS -->
    <link href="assets/css/header-1.css" rel="stylesheet" type="text/css"/>
    <link href="assets/css/color_scheme/darkblue.css" rel="stylesheet" type="text/css" id="color_scheme"/>
</head>

<!--
    AVAILABLE BODY CLASSES:

    smoothscroll 			= create a browser smooth scroll
    enable-animation		= enable WOW animations

    bg-grey					= grey background
    grain-grey				= grey grain background
    grain-blue				= blue grain background
    grain-green				= green grain background
    grain-blue				= blue grain background
    grain-orange			= orange grain background
    grain-yellow			= yellow grain background

    boxed 					= boxed layout
    pattern1 ... patern11	= pattern background
    menu-vertical-hide		= hidden, open on click

    BACKGROUND IMAGE [together with .boxed class]
    data-background="assets/images/boxed_background/1.jpg"
-->
<body class="smoothscroll enable-animation">


<!-- wrapper -->
<div id="wrapper">

    <?php require_once('ls_cabecera.php'); ?>

    <!-- -->
    <section class="padding-top-30">
        <div class="container">

            <!-- RIGHT -->
            <div class="col-lg-12 col-md-12 col-sm-12">

                <div class="box-light"><!-- .box-light OR .box-dark -->

                    <!-- PROJECT LIS -->
                    <div class="row">

                        <!-- item -->
                        <div class="col-md-6 col-sm-6">
                            <div class="box-inner margin-top-30" style="min-height: 340px;">
                                <h3 class="text-left margin-top-20 bold size-16 elipsis"><a href="proyectos_det.php">Diseño y planificación</a></h3>
                                <p class="text-left">Diseño y planificación para el control en todo tipo de instalaciones industriales, domésticas, oficinas, edificios, etc.</p>

                                <a>
                                    <img class="img-responsive" src="assets/images/trabajos/instalacion_1.jpg" alt="">
                                </a>
                            </div>
                        </div>

                        <div class="col-md-6 col-sm-6">
                            <div class="box-inner margin-top-30" style="min-height: 340px;">
                             <h2 class="text-left margin-top-20 bold size-16 elipsis"><a href="proyectos_det.php">Instalación, puesta en marcha y verificación</a></h2>
                          <p class="text-left">Realizamos la instalación, programación, puesta en marcha y verificación, nosotros mismos.</p>
                                <a href="proyectos_det.php">
                                    <img class="img-responsive" src="assets/images/trabajos/instalacion_2.jpg" alt="">
                           </a>
                            </div>
                        </div>


                        <!-- item -->
                        <div class="col-md-6 col-sm-6">
                            <div class="box-inner margin-top-30" style="min-height: 340px;">
                                <h3 class="text-left margin-top-20 bold size-16 elipsis"><a>KNX Domotica, venta, instalación y mantenimiento </a></h3>
                                <p class="text-left">La configuración KNX es el ESTÁNDAR abierto mundial para el control de viviendas y edificios el control del equipamiento de gestión de edificios.</p>

                                <a>
                                    <img class="img-responsive" src="assets/images/trabajos/knx_1.jpg" alt="KNX domo"/>
                                </a>
                            </div>
                        </div>
                        <!-- /item -->

                        <!-- item -->
                        <div class="col-md-6 col-sm-6">
                            <div class="box-inner margin-top-30" style="min-height: 340px;">
                                <h3 class="text-left margin-top-20 bold size-16 elipsis"><a>Espacios cálidos, controlados en todo momento</a></h3>
                                <p class="text-left">El sistema KNX DOMO permite tener el control todos los puntos de su instalación desde pantallas e incluso desde sus dispositivos móviles.</p>

                                <a>
                                    <img class="img-responsive" src="assets/images/trabajos/knx_2.jpg" alt="image"/>
                                </a>
                            </div>
                        </div>
                        <!-- /item -->

                        <!-- item -->
                        <div class="col-md-6 col-sm-6">
                            <div class="box-inner margin-top-30" style="min-height: 340px;">
                                <h3 class="text-left margin-top-20 bold size-16 elipsis"><a>Pantallas de control mediante Scada</a></h3>
                                <p class="text-left">El SCADA es el modo de representar gráficamente su instalación y al mismo tiempo manejar todos los parámetros de su instalación desde una o varias pantallas de control.</p>

                                <!-- lightbox -->
                                <a class="ico-rounded lightbox" href="assets/images/trabajos/scada3.jpg" data-plugin-options='{"type":"image"}'>
                                    <img class="img-responsive" src="assets/images/trabajos/scada3.jpg" alt="image"/>
                                </a>
                            </div>
                        </div>
                        <!-- /item -->

                        <!-- item -->
                        <div class="col-md-6 col-sm-6">
                            <div class="box-inner margin-top-30" style="min-height: 340px;">
                                <h3 class="text-left margin-top-20 bold size-16 elipsis"><a>Scada de última generación</a></h3>
                                <p class="text-left">La programación y el diseño mediante SCADA, aunque lleva muchos años en uso dentro del control industrial, actualmente disponemos de las últimas tecnologías en aplicaciones.</p>

                                <a class="ico-rounded lightbox" href="assets/images/trabajos/scada2.jpg" data-plugin-options='{"type":"image"}'>
                                    <img class="img-responsive" src="assets/images/trabajos/scada2.jpg" alt="image"/>
                                </a>
                            </div>
                        </div>
                        <!-- /item -->

                    </div>
                    <!-- /PROJECTS LIS -->

                </div>

            </div>

        </div>
    </section>
    <!-- / -->

    <?php require_once('ls_pie.php'); ?>

</div>
<!-- /wrapper -->


<!-- SCROLL TO TOP -->
<a href="#" id="toTop"></a>


<!-- PRELOADER -->
<div id="preloader">
    <div class="inner">
        <span class="loader"></span>
    </div>
</div><!-- /PRELOADER -->


<!-- JAVASCRIPT FILES -->
<script type="text/javascript">var plugin_path = 'assets/plugins/';</script>
<script type="text/javascript" src="assets/plugins/jquery/jquery-2.1.4.min.js"></script>

<script type="text/javascript" src="assets/js/scripts.js"></script>

</body>
</html>