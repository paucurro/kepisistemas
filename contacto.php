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
<head><meta http-equiv="Content-Type" content="text/html; charset=gb18030">
    <?php require_once('ls_head.php'); ?>

    <!-- mobile settings -->
    <meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0"/>
    <!--[if IE]>
    <meta http-equiv='X-UA-Compatible' content='IE=edge,chrome=1'><![endif]-->

    <!-- WEB FONTS : use %7C instead of | (pipe) -->
    <link
        href="https://fonts.googleapis.com/css?family=Open+Sans:300,400%7CRaleway:300,400,500,600,700%7CLato:300,400,400italic,600,700"
        rel="stylesheet" type="text/css"/>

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

            <div class="row">

                <div class="col-md-12 col-sm-12">

                    <h3>Contacte <strong>con nosotros</strong></h3>
                    <p class="size-18">Concertamos una visita y nos expone su proyecto ó necesidad sin compromiso.</p>

                    <ul class="list-unstyled size-20">
                        <li class="margin-bottom-10"><i class="fa fa-phone"></i> <strong>Teléfono:</strong> <a href="tel:+34653437781">653 43 77 81</a></li>
                        <li><i class="fa fa-envelope"></i> <strong>E-mail:</strong> <a href="mailto:ssb@kepi.es">ssb@kepi.es</a></li>
                    </ul>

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

<!-- PAGE LEVEL SCRIPTS [cart js] -->
<script type="text/javascript">
    jQuery(window).load(function () {

    });
</script>

</body>
</html>