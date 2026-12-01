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

                <div class="col-lg-4 col-md-4 col-sm-4">
                    <figure class="margin-bottom-20">
                        <a class="ico-rounded lightbox" href="assets/images/trabajos/schneider_1.jpg"
                           data-plugin-options='{"type":"image"}'><img class="img-responsive"
                                                                       src="assets/images/trabajos/schneider_1.jpg"
                                                                       alt="Instalaciones de control"/></a>
                    </figure>

                    <h4 class="nomargin-bottom">INSTALACIONES DE CONTROL</h4>
                    <small class="font-lato size-18 margin-bottom-30 block">Industrial, Producción, Iluminación,<br>Clima,
                        Presencia, Solar.
                    </small>
                    <p class="size-14 nomargin-bottom">Muchos de los sistemas electricos y sistemas de producción:
                        calor, frio, iluminación, energía, y otros, son elementos que precisan de un control desde un
                        equipo informático o pantalla y que permitirán que la instalación de esté bajo la correcta
                        supervisión y óptimo funcionamiento. Los sistemas de control deben conseguir los siguientes
                        objetivos:
                    <ul class="margin-top-10">
                        <li>Ser estables y robustos frente a perturbaciones y errores en los modelos.</li>
                        <li>Ser eficientes según un criterio preestablecido evitando comportamientos bruscos e
                            irreales.
                        </li>
                    </ul>
                    </p>

                    <?php /* <a href="#">
                        Leer más información
                        <i class="glyphicon glyphicon-menu-right size-12"></i>
                    </a> */ ?>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-4">
                    <figure class="margin-bottom-20">
                        <img class="img-responsive" src="assets/images/trabajos/schneider_2.jpg"
                             alt="Pantallas de información"/>
                    </figure>

                    <h4 class="nomargin-bottom">PANTALLAS DE INFORMACIÓN</h4>
                    <small class="font-lato size-18 margin-bottom-30 block">Esquemas de principio, captación de
                        datos<br>control remoto y centralización de datos
                    </small>
                    <p class="size-14">
                    <p class="margin-bottom-10">Existen dos clases comunes de sistemas de control, sistemas de lazo
                        abierto y sistemas de lazo cerrado. En los sistemas de control de lazo abierto la salida se
                        genera dependiendo de la entrada; mientras que en los sistemas de lazo cerrado la salida depende
                        de las consideraciones y correcciones realizadas por la retroalimentación.</p>
                    <p class="margin-bottom-10">Los sistemas de control más modernos en ingeniería automatizan procesos
                        sobre la base de muchos parámetros y reciben el nombre de controladores de automatización
                        programables (PAC).</p></p>

                    <?php /* <a href="#">
                        Leer más información
                        <i class="glyphicon glyphicon-menu-right size-12"></i>
                    </a> */ ?>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-4">
                    <figure class="margin-bottom-20">
                        <img class="img-responsive" src="assets/images/trabajos/schneider_3.jpg" alt="service"/>
                    </figure>

                    <h4 class="nomargin-bottom">DISPOSITIVOS MÓVILES</h4>
                    <small class="font-lato size-18 margin-bottom-30 block">Equipos inalámbricos y autónomos<br>control
                        industrial en la palmade su mano
                    </small>
                    <p class="size-14">
                    <p class="margin-bottom-10">Control de luces, apertura y cierre de persianas, control de cámaras de
                        vigilancia, etc podríamos decir que todo se puede controlar desde el iPad, Tablet,
                        Smartphone.</p>
                    <p class="margin-bottom-10">El amplio abanico de posibilidades en el mercado, tanto a nivel técnico
                        como a nivel de comunicaciones, nos permiten agrupar los controles de una instalación ó
                        múltiples instalaciones distantes, en un solo punto de gestión y control, permitiendo así
                        disponer de toda la información en tiempo real al instante. <strong>Todo en un solo
                            click</strong>.</p></p>

                    <?php /* <a href="#">
                        Leer más información
                        <i class="glyphicon glyphicon-menu-right size-12"></i>
                    </a> */ ?>
                </div>

            </div>
            <div class="divider"></div>
            <div class="row">

                <div class="col-lg-4 col-md-4 col-sm-4">
                    <figure class="margin-bottom-20">
                        <img class="img-responsive" src="assets/images/trabajos/programacion.jpg"
                             alt="Programación de todos los autómatas"/>
                    </figure>

                    <h4 class="nomargin-bottom">PROGRAMACIÓN</h4>
                    <small class="font-lato size-18 margin-bottom-30 block">Programamos sobre cualquier tipo<br>de
                        autómata de las principales marcas.
                    </small>
                    <p class="size-14 nomargin-bottom">
                    <p class="margin-bottom-10">La misión principal de los equipos de programación, es la de servir de
                        interfaz entre el operador y el autómata para introducir en la memoria de usuario el programa
                        con las instrucciones que definen las secuencias de control. Los PLC son utilizados en muchas
                        industrias y máquinas.</p>
                    <p class="margin-bottom-10">A diferencia de las computadoras de propósito general, el PLC está
                        diseñado para múltiples señales de entrada y de salida, rangos de temperatura ampliados,
                        inmunidad al ruido eléctrico y resistencia a la vibración y al impacto.</p></p>

                    <?php /* <a href="#">
                        Leer más información
                        <i class="glyphicon glyphicon-menu-right size-12"></i>
                    </a> */ ?>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-4">
                    <figure class="margin-bottom-20">
                        <img class="img-responsive" src="assets/images/trabajos/programacion1.jpg" alt=""/>
                    </figure>

                    <h4 class="nomargin-bottom">HERRAMIENTAS DE DESARROLLO</h4>
                    <small class="font-lato size-18 margin-bottom-30 block">El plano de su instalación<br>donde se
                        detallan las lecturas
                    </small>
                    <p class="size-14">
                    <p class="margin-bottom-10">Existen dos clases comunes de sistemas de control, sistemas de lazo
                        abierto y sistemas de lazo cerrado. En los sistemas de control de lazo abierto la salida se
                        genera dependiendo de la entrada; mientras que en los sistemas de lazo cerrado la salida depende
                        de las consideraciones y correcciones realizadas por la retroalimentación.</p>
                    <p class="margin-bottom-10">Los sistemas de control más modernos en ingeniería automatizan procesos
                        sobre la base de muchos parámetros y reciben el nombre de controladores de automatización
                        programables (PAC).</p></p>

                    <?php /* <a href="#">
                        Leer más información
                        <i class="glyphicon glyphicon-menu-right size-12"></i>
                    </a> */ ?>
                </div>

                <div class="col-lg-4 col-md-4 col-sm-4">
                    <figure class="margin-bottom-20">
                        <img class="img-responsive" src="assets/images/trabajos/programacion2.jpg" alt=""/>
                    </figure>

                    <h4 class="nomargin-bottom">APLICACIONES DOMOTICAS</h4>
                    <small class="font-lato size-18 margin-bottom-30 block">La integración en los hogares<br>y oficinas
                        al alcance de todos
                    </small>
                    <p class="size-14">
                    <p class="margin-bottom-10">Ya sea en una vivienda sencilla como en un edificio de oficinas
                        complejo, la demanda para el confort y la funcionalidad en las múltiples aplicaciones como por
                        ejemplo gestión del aire acondicionado, iluminación y sistemas de control de accesos está
                        creciendo, al mismo tiempo que el uso eficiente de la energía cada vez toma más conciencia.</p>
                    <p class="margin-bottom-10">Mayor comodidad y seguridad unidas con un menor consumo energético sólo
                        pueden ser mejoradas con un control inteligente y la supervisión de todos los productos
                        involucrados.</p></p>

                    <?php /* <a href="#">
                        Leer más información
                        <i class="glyphicon glyphicon-menu-right size-12"></i>
                    </a> */ ?>
                </div>

            </div>

        </div>
    </section>
    <!-- / -->


    <!-- -->
    <section>
        <div class="container">

            <header class="text-center">
                <h2 class="nomargin">Que se necesita para ejecutar una instalación</h2>
                <p class="font-lato size-20 nomargin">Nosotros conocemos todos los pasos necesarios para llevar a cabo
                    cualquier trabajo</p>
            </header>

            <div class="divider divider-center"><!-- divider -->
                <i class="fa fa-chevron-down"></i>
            </div>

            <div class="row text-center margin-top-60">
                Pulsa sobre cada paso para descubrir lo que hace falta para crear una instalación
            </div>

            <ul class="process-steps nav nav-tabs nav-justified margin-top-40">
                <li class="active">
                    <a href="#step1" data-toggle="tab">1</a>
                    <h5>Estudio</h5>
                </li>
                <li>
                    <a href="#step2" data-toggle="tab">2</a>
                    <h5>Diseño</h5>
                </li>
                <li>
                    <a href="#step3" data-toggle="tab">3</a>
                    <h5>Planificación</h5>
                </li>
                <li>
                    <a href="#step4" data-toggle="tab">4</a>
                    <h5>Programación</h5>
                </li>
                <li>
                    <a href="#step5" data-toggle="tab">5</a>
                    <h5>Instalación</h5>
                </li>
                <li>
                    <a href="#step6" data-toggle="tab">6</a>
                    <h5>Puesta en marcha</h5>
                </li>
            </ul>

            <div class="tab-content margin-top-30">
                <div class="tab-pane active" id="step1">
                    <strong>Estudio</strong> El estudio el la parte más importante de la instalación, de éste depende la
                    elección adecuada de los equipos que se van a utilizar en cada punto y que necesidades requiere cada
                    uno de los elementos
                    y zonas a controlar. Además tenemos la responsabilidad y la capacidad de preveer que la vida útil de
                    los equipos y que sean adecuados a la instalación y a su durabilidad. Es este estudio también se
                    incluirá el
                    mantenimiento necesario para el óptimo funcionamiento de todos los sistemas.
                </div>

                <div class="tab-pane" id="step2">
                    El <strong>Diseño</strong> de la arquitectura de red y la selección de los protocolos de
                    comunicación, que permiten la conexión de todos los equipos que participan en la red de control.
                    <strong>Diseño</strong> de interfaces HMI
                    (Pantallas de operador, Scadas, visualizaciones de gran formato, pantallas de información para
                    dispositivos móviles, etc.)
                </div>

                <div class="tab-pane" id="step3">
                    <strong>Planificar</strong> la ejecución de los trabajos y saber de antemano qué pasos se deben dar, qué tiempos se requieren
                    para ejecutar cada parte de la instalación, qué materiales, qué personal se precisa en el proyecto son fundamentales
                    para un proyecto exitoso.
                </div>

                <div class="tab-pane" id="step4">
                    <strong>La Programación</strong> de los equipos es el proceso con el cual se dota de "inteligencia" al sistema. En esta fase
                    se implementan los procesos y métodos diseñados por el departamento de ingeniería.
                </div>

                <div class="tab-pane" id="step5">
                    <strong>La Instalación</strong> de los equipos a controlar, elementos de medida,armarios de potencia, armarios de control,etc... debe hacerse
                    conforme a la planificación prevista en tiempo y orden.
                </div>

                <div class="tab-pane" id="step6">
                    <strong>La puesta en marcha</strong> es la fase donde se realizan las pruebas de funcionamiebnto de todos los equipos, se prueban las secuencias
                    de programación y el correcto funcionamiento de la instalación en general.
                </div>
            </div>

        </div>
    </section>
    <!-- / -->


    <!-- -->
    <section>
        <div class="container">

            <div class="row text-center">
                <h2 class="nomargin">Opciones que dispondrá en su Panel de Control </h2>
                <p class="font-lato size-20 nomargin">Elementos imprescindibles complementando su instalación</p>
            </div>

            <div class="divider divider-center"><!-- divider -->
                <i class="fa fa-chevron-down"></i>
            </div>

            <div class="row">

                <div class="col-md-6 col-sm-6 col-md-push-6">
                    <header class="margin-bottom-60">
                        <h2 class="nomargin">Gráficas estadísticas</h2>
                        <p class="font-lato size-20 nomargin">Opciones de visualización mediante gráficas y
                            estadísticas</p>
                    </header>

                    <p>Las pantallas de valores en tiempo real y la posibilidad de manejar y ajustar su instalación es
                        una parte importante del control, pero otro punto importante dentro del control es el análisis
                        de datos captados
                        y almacenados en el tiempo.</p>
                    <p>Mediante nuestras herramientas de análisis, podrá visualizar, seccionar, filtrar y mostrar los
                        resultados sobre gráficas predefinidas y adecuadas para ver y analizar el óptimo funcionamiento
                        de su instalación.</p>

                </div>

                <div class="col-md-6 col-sm-6 col-md-pull-6">
                    <div>
                        <canvas id="chart2" class="chartjs" width="547" height="280"/>
                    </div>
                </div>

            </div>

            <div class="divider"></div>

            <div class="row">

                <div class="col-md-6 col-sm-6">
                    <header class="margin-bottom-60">
                        <h2 class="nomargin">Análisis de información</h2>
                        <p class="font-lato size-20 nomargin">La información al servicio de su instalación de
                            control</p>
                    </header>

                    <p>Analizar y controlar su instalación a través de los datos reales, captados a lo largo del tiempo,
                        las 24 horas al día, son parte imprescindible del control industrial y del control domótico y
                        que nos permitirá ajustar y mejorar el funcionamiento de la instalación, ahorrando energía,
                        recursos, producciones, consumos y desgastes innecesarios de los elementos mecánicos de toda la
                        instalación.</p>

                </div>

                <div class="col-md-6 col-sm-6">
                    <canvas class="chartjs" id="barChartCanvas" width="547" height="280"></canvas>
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
<script type="text/javascript" src="assets/plugins/chart.chartjs/src/Chart.Core.js"></script>
<script type="text/javascript" src="assets/plugins/chart.chartjs/src/Chart.Line.js"></script>
<script type="text/javascript" src="assets/plugins/chart.chartjs/src/Chart.Bar.js"></script>
<script type="text/javascript" src="assets/plugins/chart.chartjs/src/Chart.PolarArea.js"></script>

<!-- PAGE LEVEL SCRIPTS [cart js] -->
<script type="text/javascript">
    jQuery(window).load(function () {

        Chart.defaults.global.pointHitDetectionRadius = 1;
        Chart.defaults.global.customTooltips = function (tooltip) {

            var tooltipEl = $('#chartjs-tooltip');

            if (!tooltip) {
                tooltipEl.css({
                    opacity: 0
                });
                return;
            }

            tooltipEl.removeClass('above below');
            tooltipEl.addClass(tooltip.yAlign);

            var innerHtml = '';
            for (var i = tooltip.labels.length - 1; i >= 0; i--) {
                innerHtml += [
                    '<div class="chartjs-tooltip-section">',
                    '	<span class="chartjs-tooltip-key" style="background-color:' + tooltip.legendColors[i].fill + '"></span>',
                    '	<span class="chartjs-tooltip-value">' + tooltip.labels[i] + '</span>',
                    '</div>'
                ].join('');
            }
            tooltipEl.html(innerHtml);

            tooltipEl.css({
                opacity: 1,
                left: tooltip.chart.canvas.offsetLeft + tooltip.x + 'px',
                top: tooltip.chart.canvas.offsetTop + tooltip.y + 'px',
                fontFamily: tooltip.fontFamily,
                fontSize: tooltip.fontSize,
                fontStyle: tooltip.fontStyle,
            });
        };
        var randomScalingFactor = function () {
            return Math.round(Math.random() * 100);
        };
        var lineChartData = {
            labels: ["January", "February", "March", "April", "May", "June", "July"],
            datasets: [{
                label: "My First dataset",
                fillColor: "rgba(220,220,220,0.2)",
                strokeColor: "rgba(220,220,220,1)",
                pointColor: "rgba(220,220,220,1)",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(220,220,220,1)",
                data: [randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor()]
            }, {
                label: "My Second dataset",
                fillColor: "rgba(151,187,205,0.2)",
                strokeColor: "rgba(151,187,205,1)",
                pointColor: "rgba(151,187,205,1)",
                pointStrokeColor: "#fff",
                pointHighlightFill: "#fff",
                pointHighlightStroke: "rgba(151,187,205,1)",
                data: [randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor()]
            }]
        };

        var ctx2 = document.getElementById("chart2").getContext("2d");
        window.myLine = new Chart(ctx2).Line(lineChartData, {
            responsive: true
        });

        // barChartCanvas
        var barChartCanvas = {
            labels: ["Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio", "Julio"],
            datasets: [
                {
                    fillColor: "rgba(220,220,220,0.5)",
                    strokeColor: "rgba(220,220,220,0.8)",
                    highlightFill: "rgba(220,220,220,0.75)",
                    highlightStroke: "rgba(220,220,220,1)",
                    data: [randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor()]
                },
                {
                    fillColor: "rgba(151,187,205,0.5)",
                    strokeColor: "rgba(151,187,205,0.8)",
                    highlightFill: "rgba(151,187,205,0.75)",
                    highlightStroke: "rgba(151,187,205,1)",
                    data: [randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor()]
                },
                {
                    fillColor: "rgba(223,157,165,0.5)",
                    strokeColor: "rgba(223,157,165,0.8)",
                    highlightFill: "rgba(223,157,165,0.75)",
                    highlightStroke: "rgba(223,157,165,1)",
                    data: [randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor(), randomScalingFactor()]
                }
            ]
        };

        var ctx = document.getElementById("barChartCanvas").getContext("2d");
        new Chart(ctx).Bar(barChartCanvas);

    });
</script>

</body>
</html>