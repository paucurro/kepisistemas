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

    <!-- REVOLUTION SLIDER -->
    <link href="assets/plugins/slider.revolution/css/extralayers.css" rel="stylesheet" type="text/css"/>
    <link href="assets/plugins/slider.revolution/css/settings.css" rel="stylesheet" type="text/css"/>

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

    <div id="header" class="sticky transparent noborder clearfix">

        <!-- TOP NAV -->
        <header id="topNav">
            <div class="container">

                <!-- Mobile Menu Button -->
                <button class="btn btn-mobile" data-toggle="collapse" data-target=".nav-main-collapse">
                    <i class="fa fa-bars"></i>
                </button>

                <!-- BUTTONS -->
                <!-- <ul class="pull-right nav nav-pills nav-second-main"> -->

                <!-- SEARCH -->
                <!-- <li class="search">
                    <a href="javascript:;">
                        <i class="fa fa-search"></i>
                    </a>
                    <div class="search-box">
                        <form action="page-search-result-1.html" method="get">
                            <div class="input-group">
                                <input type="text" name="src" placeholder="Search" class="form-control" />
                                <span class="input-group-btn">
                                    <button class="btn btn-primary" type="submit">Search</button>
                                </span>
                            </div>
                        </form>
                    </div>
                </li> -->
                <!-- /SEARCH -->

                <!-- </ul> -->
                <!-- /BUTTONS -->


                <!-- Logo -->
                <a class="logo pull-left" href="index.php">
                    <img src="assets/images/transparent.png" alt=""/> <!-- light logo -->
                    <img src="assets/images/LogoKepi.png" alt=""/> <!-- light logo -->
                </a>

                <div class="navbar-collapse pull-right nav-main-collapse collapse submenu-dark">
                    <nav class="nav-main">

                        <ul id="topMain" class="nav nav-pills nav-main">
                            <li <?php if (es_opcion('index')) { echo 'class="active"'; } ?>><a class="" href="index.php">PORTADA</a></li>
                            <li <?php if (es_opcion('proyectos')) { echo 'class="active"'; } ?>><a class="" href="proyectos.php">PROYECTOS</a></li>
                            <li <?php if (es_opcion('servicios')) { echo 'class="active"'; } ?>><a class="" href="servicios.php">SERVICIOS</a></li>
                            <li <?php if (es_opcion('contacto')) { echo 'class="active"'; } ?>><a class="" href="contacto.php">CONTACTO</a></li>
                        </ul>

                    </nav>
                </div>

            </div>
        </header>
        <!-- /Top Nav -->

    </div>

    <!-- REVOLUTION SLIDER -->
    <section id="slider" class="slider fullwidthbanner-container roundedcorners">
        <!--
            Navigation Styles:

                data-navigationStyle="" theme default navigation

                data-navigationStyle="preview1"
                data-navigationStyle="preview2"
                data-navigationStyle="preview3"
                data-navigationStyle="preview4"

            Bottom Shadows
                data-shadow="1"
                data-shadow="2"
                data-shadow="3"

            Slider Height (do not use on fullscreen mode)
                data-height="300"
                data-height="350"
                data-height="400"
                data-height="450"
                data-height="500"
                data-height="550"
                data-height="600"
                data-height="650"
                data-height="700"
                data-height="750"
                data-height="800"
        -->
        <div class="fullscreenbanner" data-navigationStyle="preview1">
            <ul class="hide">

                <!-- SLIDE  -->
                <li data-transition="fade" data-slotamount="1" data-masterspeed="1000" data-saveperformance="off" data-title="Slide title 1" data-thumb="assets/images/fondos_portada/MPI_0118.jpg">

                    <img src="assets/images/1x1.png" data-lazyload="assets/images/fondos_portada/MPI_0118.jpg" alt="" data-bgfit="cover" data-bgposition="center top" data-bgrepeat="no-repeat"/>

                    <div class="tp-dottedoverlay twoxtwo"><!-- dotted overlay --></div>
                    <div class="overlay dark-6"><!-- dark overlay [1 to 9 opacity] --></div>

                    <div class="tp-caption customin ltl tp-resizeme text_white"
                         data-x="center"
                         data-y="155"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1000"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10;">
                        <span class="weight-300">INTEGRACION / CONTROL / SISTEMAS / AUTOMATIZACIÓN</span>
                    </div>

                    <div class="tp-caption customin ltl tp-resizeme font-lato large_bold_white"
                         data-x="center"
                         data-y="205"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1200"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10;">
                        <!-- KEPi Sistemas -->
                        <p><img src="assets/images/LogoKepiBco.png" alt=""/></p>
                        <p>
                            <img src="assets/images/proveedores/Schneider_Electric.png" style="max-width: 180px; max-height: 66px; margin-left: 100px;">
                            <img src="assets/images/proveedores/EcoXpert_Base.png" style="max-width: 180px; max-height: 66px; margin-left: 60px;">
                        </p>
                    </div>

                    <div class="tp-caption customin ltl tp-resizeme small_light_white font-lato size-20"
                         data-x="center"
                         data-y="555"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1400"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10; width: 100%; max-width: 750px; white-space: normal; text-align:center;">
                        KEPi Sistemas empresa ubicada en Mallorca con servicio en toda España.
                    </div>

                    <div class="tp-caption customin ltl tp-resizeme"
                         data-x="center"
                         data-y="623"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1550"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10;">
                        <a href="#contacto" class="btn btn-default btn-lg">
                            <span>Contacte con nosotros</span>
                        </a>
                    </div>

                </li>

                <!-- SLIDE  -->
                <li data-transition="fade" data-slotamount="1" data-masterspeed="1000" data-saveperformance="off" data-title="Slide title 2" data-thumb="assets/images/fondos_portada/schneiderplan.jpg">

                    <img src="assets/images/1x1.png" data-lazyload="assets/images/fondos_portada/schneiderplan.jpg" alt="" data-bgposition="center center" data-kenburns="on" data-duration="10000" data-ease="Linear.easeNone" data-bgfit="100"
                         data-bgfitend="110"/>

                    <div class="tp-dottedoverlay twoxtwo"><!-- dotted overlay --></div>
                    <div class="overlay dark-6"><!-- dark overlay [1 to 9 opacity] --></div>

                    <div class="tp-caption very_large_text lfb ltt tp-resizeme"
                         data-x="right" data-hoffset="-100"
                         data-y="center" data-voffset="-100"
                         data-speed="600"
                         data-start="800"
                         data-easing="Power4.easeOut"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="500"
                         data-endeasing="Power4.easeIn" style="z-index: 10; width: 100%; max-width: 750px; white-space: normal; text-align:center;">
                        CONTROL INDUSTRIAL
                    </div>

                    <div class="tp-caption medium_light_white lfb ltt tp-resizeme"
                         data-x="right" data-hoffset="-110"
                         data-y="center" data-voffset="10"
                         data-speed="600"
                         data-start="1000"
                         data-easing="Power4.easeOut"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="500"
                         data-endeasing="Power4.easeIn" style="z-index: 10; width: 100%; max-width: 750px; white-space: normal; text-align:center;">
                        Somos especialistas en control tanto industrial, <br/>como de edificio y domótico.<br/><br/>
                        <span style="font-size:24px;font-weight:400;"><i class="fa fa-cubes"></i> Instalamos los equipos de última generación.</span>
                    </div>

                </li>

                <!-- SLIDE -->
                <li data-transition="fade" data-slotamount="1" data-masterspeed="1000" data-saveperformance="off" data-title="Slide title 3" data-thumb="assets/images/fondos_portada/design-air-plus.jpg">

                    <img src="assets/images/1x1.png" data-lazyload="assets/images/fondos_portada/design-air-plus.jpg" alt="video" data-bgposition="center center" data-bgfit="cover" data-bgrepeat="no-repeat">

                    <div class="tp-dottedoverlay twoxtwo"><!-- dotted overlay --></div>
                    <div class="overlay dark-6"><!-- dark overlay [1 to 9 opacity] --></div>

                    <div class="tp-caption customin ltl tp-resizeme text_white"
                         data-x="center"
                         data-y="205"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1000"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10;">
                        <span class="weight-300">ESTUDIO / DISEÑO / DESARROLLO / PUESTA EN MARCHA / LLAVES EN MANO</span>
                    </div>

                    <div class="tp-caption customin ltl tp-resizeme large_bold_white"
                         data-x="center"
                         data-y="255"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1200"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10;">
                        SU INSTALACIÓN SIN PREOCUPACIÓN
                    </div>

                    <div class="tp-caption customin ltl tp-resizeme small_light_white font-lato size-20"
                         data-x="center"
                         data-y="345"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1400"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10; width: 100%; max-width: 750px; white-space: normal; text-align:center;">
                        Deje en nuestras manos su sistema de Control industrial, <br>control de edificios ó control domótico de principio a fin.
                    </div>

                    <div class="tp-caption customin ltl tp-resizeme"
                         data-x="center"
                         data-y="413"
                         data-customin="x:0;y:150;z:0;rotationZ:0;scaleX:1;scaleY:1;skewX:0;skewY:0;opacity:0;transformPerspective:200;transformOrigin:50% 0%;"
                         data-speed="800"
                         data-start="1550"
                         data-easing="easeOutQuad"
                         data-splitin="none"
                         data-splitout="none"
                         data-elementdelay="0.01"
                         data-endelementdelay="0.1"
                         data-endspeed="1000"
                         data-endeasing="Power4.easeIn" style="z-index: 10;">
                        <a href="#contacto" class="btn btn-default btn-lg">
                            <span>Contacte con nosotros</span>
                        </a>
                    </div>

                </li>

            </ul>
            <div class="tp-bannertimer"></div>
        </div>
    </section>
    <!-- /REVOLUTION SLIDER -->


    <!-- Welcome -->
    <section>
        <a name="control"></a>
        <div class="container">

            <div class="text-center">
                <h1>Kepi sistemas <span>empresa especializada</span></h1>
                <h2 class="col-sm-10 col-sm-offset-1 nomargin-bottom weight-400">Ingeniería, Automatización, Control, <br>Programación, Dirección técnica . . . </h2>
            </div>

        </div>
    </section>
    <!-- Welcome -->


    <!-- Services -->
    <section>
        <div class="container">

            <div class="row">
                <div class="col-sm-12 col-md-12 col-lg-12 content size-16">
                    <h2>Quienes somos</h2>
                    <p>KEPi Sistemas es una empresa ubicada en Mallorca, certificada EcoXpert de Scheider Electric, especializada en automatización y control.</p>
                    <p>
                        <img src="assets/images/proveedores/Schneider_Electric.png" style="width: 242px; margin-right: 40px;" >
                    </p>
                    <p>La empresa nace en el año 2004 con una clara vocación de dar servicio en el ámbito de la automatización industrial, poniendo en práctica unos amplios conocimientos en la programación de autómatas y en todo tipo de redes y buses de campo. Debido a la evolución del mercado y la llegada de nuevos clientes, la empresa amplía su entorno de actuación, actualmente somos integradores de sistemas, ofrecemos soluciones de control y automatización en todos los ámbitos:</p>
                    <p>&nbsp;</p>
                    <ul class="">
                        <li>Control industrial basado en PLC’s.</li>
                        <li>Control de edificio mediante sistemas Lonworks.</li>
                        <li>Control domótico mediante KNX.</li>
                        <li>Desarrollo de SCADA.</li>
                        <li>Software a medida.</li>
                        <li>Pantallas gráficas.</li>
                        <li>Somos </li>
                    </ul>
                    <p>
                        <img src="assets/images/proveedores/EcoXpert_Base.png" width="242">
                    </p>
                    <p>El equipo humano de KEPi Sistemas esta compuesto por profesionales muy cualificados, cuyo principal cometido es el diseño de soluciones, instalación, programación y puesta en marcha.</p>
                </div>
            </div>
        </div>
    </section>


    <!-- -->
    <section>
        <div class="container">

            <div class="row">

                <div class="col-md-12 col-sm-12">
                    <header class="margin-bottom-20">
                        <h2>Servicio de integración de sistemas</h2>
                        <p class="lead font-lato">Servicio integral llaves en mano!</p>
                    </header>
                    <h4><strong>KEPi Sistemas</strong> ofrece soluciones completas de automatización basadas en PLC.</h4>
                </div>
                <div class="col-md-5 col-sm-5">
                    <img class="img-responsive" src="assets/images/grupo_1.jpg" alt="Autómatas programables">
                </div>
                <div class="col-md-7 col-sm-7">
                    <p>Nos dedicamos a la integración, mantenimiento y optimización de sistemas de control. Nuestra experiencia nos permite abordar proyectos con gran contenido tecnológico que impliquen todos los campos de la automatización
                        industrial.</p>
                    <p>Como integradores de sistemas podemos brindar los siguientes servicios:</p>
                    <ul class="list">
                        <li>Especificación y diseño de sistemas de control.</li>
                        <li>Diseño y construcción de armarios de control y fuerza.</li>
                        <li>Suministro, instalación e integración de Instrumentos.</li>
                        <li>Programación de PLCs.</li>
                        <li>Diseño y programación de SCADAs.</li>
                        <li>Diseño y programación de terminales HMI &amp; MMI.</li>
                        <li>Desarrollo de programas informáticos a medida.</li>
                        <li>Mantenimiento de equipos informáticos.</li>
                        <li>Servicios de asesoramiento y consultoría aplicadas al control de procesos.</li>
                        <li>Optimización de sistemas de control ya existentes.</li>
                        <li>Formación específica y personalizada en los campos de la automatización industrial.</li>
                        <li>Actualización de sistemas de control.</li>
                        <li>Desarrollo de sistemas basados en PC o en microprocesadores.</li>
                        <li>Puesta en marcha.</li>
                    </ul>
                </div>
            </div>

        </div>
    </section>
    <!-- / -->


    <!-- PARALLAX -->
    <section class="parallax parallax-2" style="background-image: url('assets/images/demo/1200x800/1-min.jpg');">
        <div class="overlay dark-5"><!-- dark overlay [1 to 9 opacity] --></div>

        <div class="container text-center">

            <h2 class="font-raleway margin-bottom-10">
                Al servicio del cliente <span class="countTo" data-speed="4000">365</span> días al año
            </h2>

            <h3 class="size-25">Ofrecer el mejor <span>servicio</span> es lo más importante para <span>nosotros</span>!</h3>

        </div>

    </section>
    <!-- /PARALLAX -->

    <!-- /SERVICIOS -->
    <section>
        <div class="container">

            <div class="row">

                <div class="col-sm-6 col-md-4 col-lg-4">

                    <div class="box-icon box-icon-left">
                        <i class="ico-bordered ico-hover-dark et-calendar"></i>
                        <h3>DISEÑO Y PLANIFICACIÓN</h3>
                        <p class="text-muted">Un óptimo resultado requiere de una buena planificación. El crear el proyecto y organizar es lo primero.</p>
                    </div>

                </div>

                <div class="col-sm-6 col-md-4 col-lg-4">

                    <div class="box-icon box-icon-left">
                        <i class="ico-bordered ico-hover-dark et-tools-2"></i>
                        <h3>HERRAMIENTAS ACTUALES</h3>
                        <p class="text-muted">Tenemos la experiencia y disponemos de las herramientas de última generación para completar cualquier proyecto de instalación.</p>
                    </div>

                </div>

                <div class="col-sm-6 col-md-4 col-lg-4">

                    <div class="box-icon box-icon-left">
                        <i class="ico-bordered ico-hover-dark et-puzzle"></i>
                        <h3>INTEGRACIÓN DE SISTEMAS</h3>
                        <p class="text-muted">Existen múltiples dispositivos en el mercado. Conocerlos todos nos permite alcanzar cualquier meta.</p>
                    </div>

                </div>

                <div class="col-sm-6 col-md-4 col-lg-4">

                    <div class="box-icon box-icon-left">
                        <i class="ico-bordered ico-hover-dark et-lightbulb"></i>
                        <h3>IDEAS Y SOLUCIONES</h3>
                        <p class="text-muted">Las buenas ideas nos permiten crear desde cero, las soluciones adecuadas en cada instalación.</p>
                    </div>

                </div>

                <div class="col-sm-6 col-md-4 col-lg-4">

                    <div class="box-icon box-icon-left">
                        <i class="ico-bordered ico-hover-dark et-clock"></i>
                        <h3>ORGANIZAR Y FINALIZAR</h3>
                        <p class="text-muted">Organizar y finalizar cada fase del proyecto es fundamentar para llegar a la meta con éxito.</p>
                    </div>

                </div>

                <div class="col-sm-6 col-md-4 col-lg-4">

                    <div class="box-icon box-icon-left">
                        <i class="ico-bordered ico-hover-dark et-trophy"></i>
                        <h3>NUESTRO PREMIO</h3>
                        <p class="text-muted">Nuestro premio es entregar con éxito lo que planificamos desde cero para usted.</p>
                    </div>

                </div>

            </div>

        </div>
    </section>
    <!-- /Services -->


    <a href="" id="contacto"></a>
    <!-- CALLOUT -->
    <div class="alert alert-transparent bordered-bottom nomargin" style="padding-top:60px;padding-bottom:60px;">
        <div class="container">

            <div class="row">

                <div class="col-md-4 col-sm-12 font-lato margin-bottom-30"><!-- left text -->
                    <h3 class="font-lato margin-bottom-20">Contacte con nosotros</h3>
                    <h3 class="margin-bottom-10"><i class="fa fa-phone"></i> <strong><a href="tel:+34653437781">653 43 77 81</a></strong></h3>
                    <h3 class="nomargin"><i class="fa fa-envelope"></i> <strong><a href="mailto:ssb@kepi.es">ssb@kepi.es</a></strong></h3>
                </div>
                <div class="col-md-8 col-sm-12 font-lato"><!-- right text -->
                    <p class="font-lato weight-300 size-20 nomargin-bottom">Concertamos una visita y nos expone <br>su proyecto ó necesidad sin compromiso.</p>
                </div><!-- /right text -->

            </div>

        </div>
    </div>
    <!-- /CALLOUT -->

    <?php require_once('ls_pie.php'); ?>

</div>
<!-- /wrapper -->


<!-- AVISO PRIVACIDAD / COOKIES -->
<div id="aviso-privacidad" role="region" aria-label="Aviso de privacidad" style="position:fixed;left:0;right:0;bottom:0;z-index:99999;background:#1c2a3a;color:#fff;padding:14px 50px 14px 20px;box-shadow:0 -2px 10px rgba(0,0,0,.3);font-size:14px;line-height:1.5;">
    <button type="button" aria-label="Cerrar aviso" onclick="document.getElementById('aviso-privacidad').style.display='none';" style="position:absolute;top:8px;right:14px;background:none;border:0;color:#fff;font-size:26px;line-height:1;cursor:pointer;">&times;</button>
    <div class="container">
        <strong>NO UTILIZAMOS COOKIES. NO GUARDAMOS INFORMACIÓN.</strong>
        Este sitio web no usa cookies ni almacena datos personales de sus visitantes, por lo que no es necesario solicitar consentimiento, conforme a:
        el Reglamento (UE) 2016/679 (RGPD) de protección de datos, la Ley Orgánica 3/2018, de 5 de diciembre, de Protección de Datos Personales y garantía de los derechos digitales (LOPDGDD)
        y el artículo 22.2 de la Ley 34/2002, de 11 de julio, de Servicios de la Sociedad de la Información y de Comercio Electrónico (LSSI-CE).
    </div>
</div>
<!-- /AVISO PRIVACIDAD -->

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

<!-- REVOLUTION SLIDER -->
<script type="text/javascript" src="assets/plugins/slider.revolution/js/jquery.themepunch.tools.min.js"></script>
<script type="text/javascript" src="assets/plugins/slider.revolution/js/jquery.themepunch.revolution.min.js"></script>
<script type="text/javascript" src="assets/js/view/demo.revolution_slider.js"></script>

<script type="text/javascript" src="assets/js/scripts.js"></script>
<script type="text/javascript" src="assets/js/jquery-scrolltofixed.js"></script>

<script>
    $(document).ready(function (e) {
    });
</script>

</body>
</html>