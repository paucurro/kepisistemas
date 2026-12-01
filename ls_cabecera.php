<!--
    AVAILABLE HEADER CLASSES

    Default nav height: 96px
    .header-md 		= 70px nav height
    .header-sm 		= 60px nav height

    .noborder 		= remove bottom border (only with transparent use)
    .transparent	= transparent header
    .translucent	= translucent header
    .sticky			= sticky header
    .static			= static header
    .dark			= dark header
    .bottom			= header on bottom

    shadow-before-1 = shadow 1 header top
    shadow-after-1 	= shadow 1 header bottom
    shadow-before-2 = shadow 2 header top
    shadow-after-2 	= shadow 2 header bottom
    shadow-before-3 = shadow 3 header top
    shadow-after-3 	= shadow 3 header bottom

    .clearfix		= required for mobile menu, do not remove!

    Example Usage:  class="clearfix sticky header-sm transparent noborder"
-->
<div id="header" class="sticky clearfix">

    <!-- TOP NAV -->
    <header id="topNav">
        <div class="container">

            <!-- Mobile Menu Button -->
            <button class="btn btn-mobile" data-toggle="collapse" data-target=".nav-main-collapse">
                <i class="fa fa-bars"></i>
            </button>

            <!-- Logo -->
            <a class="logo pull-left" href="index.php">
                <img src="assets/images/LogoKepi.png" alt=""/> <!-- light logo -->
            </a>

            <!--
                Top Nav

                AVAILABLE CLASSES:
                submenu-dark = dark sub menu
            -->
            <div class="navbar-collapse pull-right nav-main-collapse collapse">
                <nav class="nav-main">
                    <ul id="topMain" class="nav nav-pills nav-main">
                        <li <?php if (es_opcion('index')) { echo 'class="active"'; } ?>><a class="" href="index.php">PORTADA</a></li>
                        <li <?php if (es_opcion('proyectos')) { echo 'class="active"'; } ?>><a class="" href="proyectos.php">QUÉ HACEMOS</a></li>
                        <li <?php if (es_opcion('servicios')) { echo 'class="active"'; } ?>><a class="" href="servicios.php">SERVICIOS</a></li>
                        <li <?php if (es_opcion('contacto')) { echo 'class="active"'; } ?>><a class="" href="contacto.php">CONTACTO</a></li>
                    </ul>

                </nav>
            </div>

        </div>
    </header>
    <!-- /Top Nav -->

</div>