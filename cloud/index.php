<?php require('Connections/kepiCloud.php'); ?>
<?php require('libreria.php'); ?>
<?php require('lenguaje.php'); ?>
<!DOCTYPE html>
<html>
<head>
<title>Kepi Sistemas :: Sistema Cloud de control para instalaciones</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="description" content="">
<meta name="keywords" content="">
<meta charset="UTF-8">

<!-- CSS -->
<link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
<link href="css/calendar.min.css" rel="stylesheet">
<link href="css/icomoon.min.css" rel="stylesheet">
<link href="css/media-player.min.css" rel="stylesheet">
<link href="css/file-manager.min.css" rel="stylesheet">
<link href="css/form.min.css" rel="stylesheet">
<link href="css/style.min.css" rel="stylesheet">
</head>
<body>

<?php require("ls_cabecera.php"); ?>

<section id="main" role="main">

	<?php require("ls_menu.php"); ?>
 
  <!-- Content -->
  <section id="content" class="container"> 
    <!-- Shortcuts -->
    <div class="shortcut-area">
      <h2>Selector de instalaciones</h2>
    </div>
		<div class="block">
      <h2 class="sinespacio">Seleccione una instalación</h2>
      <?php /* <div class="config">
          <a href="" data-original-title="Add&nbsp;New" class="ttips" data-toggle="modal" data-target="#addNew-todo">
              <i class="icon-plus add-new-todo"></i>
          </a>
          <a href="" data-toggle="tooltip" data-original-title="Refresh" class="ttips">
              <i class="icon-loop-2"></i>
          </a>
          <a href="" data-toggle="tooltip" data-original-title="Settings" class="ttips">
              <i class="icon-wrench"></i>
          </a>
      </div> */?>
      <div class="listview todo-list">
          <div class="media">
              <div class="media-body">
                  Instalación Edificio Colom, 54
                  <div class="list-options">
                      <button class="btn btn-gr-gray btn-sm SelInst" id="1">Seleccionar</button>
                  </div>
              </div>
          </div>
          <div class="media">
              <div class="media-body">
                  Instalación Casa Es Caulls - Piscina
                  <div class="list-options">
                      <button class="btn btn-gr-gray btn-sm SelInst" id="2">Seleccionar</button>
                  </div>
              </div>
          </div>
          <div class="media">
              <div class="media-body">
                  Instalación Chalet Can Carbonell - Climatizacion
                  <div class="list-options">
                      <button class="btn btn-gr-gray btn-sm SelInst" id="3">Seleccionar</button>
                  </div>
              </div>
          </div>
      </div>
  	</div>
  </section>
</section>
<div class="divider"></div>
<footer id="footer">
  <p>Copyright (c) 2012-2015, Kepi Sistemas - Reservados todos los derechos.</p>
</footer>

<!-- Older IE Message --> 
<!--[if lt IE 9]>
               <div class="ie-block">
                   <h1 class="Ops">Ooops!</h1>
                   <p>You are using an outdated version of Internet Explorer, upgrade to any of the following web browser in order to access the maximum functionality of this website. </p>
                   <ul class="browsers">
                       <li>
                           <a href="https://www.google.com/intl/en/chrome/browser/">
                               <img src="img/browsers/chrome.png" alt="">
                               <div>Google Chrome</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://www.mozilla.org/en-US/firefox/new/">
                               <img src="img/browsers/firefox.png" alt="">
                               <div>Mozilla Firefox</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://www.opera.com/computer/windows">
                               <img src="img/browsers/opera.png" alt="">
                               <div>Opera</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://safari.en.softonic.com/">
                               <img src="img/browsers/safari.png" alt="">
                               <div>Safari</div>
                           </a>
                       </li>
                       <li>
                           <a href="http://windows.microsoft.com/en-us/internet-explorer/downloads/ie-10/worldwide-languages">
                               <img src="img/browsers/ie.png" alt="">
                               <div>Internet Explorer(New)</div>
                           </a>
                       </li>
                   </ul>
                   <p>Upgrade your browser for a Safer and Faster web experience. <br/>Thank you for your patience...</p>
               </div>   
          <![endif]--> 

<!-- Template skin customize(you can remove this anytime) --> 
<!-- <div class="template-customize hidden-xs">
               <i class="icon-cogs" id="tc-toggle"></i>
               <ul data-elem="body">
                    <li class="header">Body</li>
                    <li><img src="img/body-bg/cloth.png" alt=""></li>
                    <li><img src="img/body-bg/stripes.png" alt=""></li>
                    <li><img src="img/body-bg/bluetec.png" alt=""></li>
                    <li><img src="img/body-bg/cement.png" alt=""></li>
                    <li><img src="img/body-bg/fabric.png" alt=""></li>
                    <li><img src="img/body-bg/fabric-2.png" alt=""></li>
                    <li><img src="img/body-bg/floor.png" alt=""></li>
                    <li><img src="img/body-bg/leather.png" alt=""></li>
                    <li><img src="img/body-bg/pixel.png" alt=""></li>
                    <li><img src="img/body-bg/tactile.png" alt=""></li>
               </ul>
               <ul data-elem="content">
                    <li class="header">Content</li>
                    <li><img src="img/content-bg/content-bg.jpg" alt=""></li>
                    <li><img src="img/content-bg/lines.png" alt=""></li>
                    <li><img src="img/content-bg/cloth.png" alt=""></li>
                    <li><img src="img/content-bg/grid.png" alt=""></li>
                    <li><img src="img/content-bg/gray-leather.png" alt=""></li>
                    <li><img src="img/content-bg/jean.png" alt=""></li>
                    <li><img src="img/content-bg/light.png" alt=""></li>
                    <li><img src="img/content-bg/subtle.png" alt=""></li>
               </ul>
          </div> --> 

<!-- Javascipt --> 
<script src="js/jquery-1.10.2.min.js"></script> 
<script src='js/jquery-ui-1.10.3.min.js'></script> 
<script src="js/chart/highcharts.js"></script> 
<script src="js/chart/modules/exporting.js"></script> 
<script src="js/bootstrap.min.js"></script> 
<?php /* <script src="js/feeds.js"></script>  */?>
<script src="js/chosen.js"></script> 
<script src="js/shadowbox.js"></script> 
<script src="js/sparkline.min.js"></script> 
<script src="js/masonry.min.js"></script> 
<script src="js/enscroll.min.js"></script> 
<script src='js/calendar.min.js'></script> 
<script src='js/datatables.min.js'></script> 
<script src='js/autosize.min.js'></script> 
<script src='js/select.min.js'></script> 
<script src="js/toggler.min.js"></script> 
<script src="js/datetimepicker.min.js"></script> 
<script src="js/colorpicker.min.js"></script> 
<script src="js/fileupload.min.js"></script> 
<script src="js/media-player.js"></script> 
<script src="js/validation/validate.min.js"></script> 
<script src="js/validation/validationEngine.min.js"></script> 
<script src="js/functions.js"></script> 
<script type="text/javascript">
		 $(document).ready(function(){

		 	$('.SelInst').click(function() {
				SelInst = $(this).attr('id');
				$.ajax({
					type: "POST", 
					url: "pon_dato_sesion.php",
					data: 'SelInst='+SelInst,
					success: function(a) {
						if (a == 'OK') {
							window.location = 'sel_data.php';
						} else {
							alert('Error guardando SESSION SelIns.');
						}
					} // function (a)
				});
			});
		 
		 });
</script>
</body>
</html>
