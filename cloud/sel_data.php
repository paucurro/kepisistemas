<?php require('Connections/kepiCloud.php'); ?>
<?php require('libreria.php'); ?>
<?php require('lenguaje.php'); ?>
<?php 

if (!isset($_SESSION['SelInst'])) {
	header("Location: index.php"); 
	exit;
}

if ($_SESSION['selector_dcs']->desde_fecha == NULL) {
	//echo "--> Por ALLA reset fechas <br>";
	$desde_fecha = date("d/m/Y", time()-(86400*30));
	$desde_hora = '00:00';
	$hasta_fecha = date("d/m/Y", time());
	$hasta_hora = '23:59';
} else {
	//echo "--> Por aqui <br>";
	$desde_fecha = $_SESSION['selector_dcs']->desde_fecha;
	$desde_hora = $_SESSION['selector_dcs']->desde_hora;
	$hasta_fecha = $_SESSION['selector_dcs']->hasta_fecha;
	$hasta_hora = $_SESSION['selector_dcs']->hasta_hora;
}

?>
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
<link href="css/jquery.autocomplete.css" rel="stylesheet"/>
<link href="css/ui-lightness/jquery-ui-1.8.16.custom.css" type="text/css" rel="stylesheet" />	
</head>
<body>

<?php require("ls_cabecera.php"); ?>

<section id="main" role="main">

	<?php require("ls_menu.php"); ?>
 
  <!-- Content -->
  <section id="content" class="container"> 
    <!-- Shortcuts -->
    <div class="shortcut-area">
      <h2>Selector de datos</h2>
    </div>
		<div class="block">
      <h2 class="sinespacio">Seleccione los datos a visualizar</h2>

			<div class="">
				  <table border="0" cellspacing="0" cellpadding="0">
				    <tr>
				      <td align="left" valign="bottom"><strong>&nbsp;</strong></td>
				      <td align="left" valign="bottom"><strong>Buscar dato</strong></td>
				      <td align="right" valign="bottom">ordenar por:</td>
				      <td align="center" valign="bottom" style="font-size: 11px;">&nbsp;</td>
				      <td align="center" valign="bottom" style="font-size: 11px;"><strong>Desc/</strong></td>
				      <td align="center" valign="bottom" style="font-size: 11px;"><strong>Tag</strong></td>
				      <td align="right" valign="bottom"><img src="img/spacer.gif" width="20" height="1" alt="" /></td>
				      <td align="left" valign="bottom"><strong>Desde</strong></td>
				      <td align="left" valign="bottom"><strong>Hora</strong></td>
				      <td width="10" valign="bottom"><img src="img/spacer.gif" width="20" height="1" alt="" /></td>
				      <td align="left" valign="bottom"><strong>Hasta</strong></td>
				      <td align="left" valign="bottom"><strong>Hora</strong></td>
			      </tr>
				    <tr>
				      <td align="left">&nbsp;</td>
				      <td colspan="2" align="left"><input name="busqueda_dato" type="text" id="busqueda_dato" size="40" value="teclee la variable para buscar ..." /></td>
				      <td align="center" style="font-size: 11px;"><img src="img/spacer.gif" width="8" height="1" alt="" /></td>
				      <td align="center" style="font-size: 11px;"><input name="orden_campos" type="radio" value="id" checked="checked" class="orden_campos" style="text-align: left;" /></td>
				      <td align="center" style="font-size: 11px;"><input name="orden_campos" type="radio" value="tags_dcs" class="orden_campos" style="text-align: left;" /></td>
				      <td align="right">&nbsp;</td>
				      <td align="left"><input name="desde_fecha" type="text" id="desde_fecha" size="12" value="<?php echo $desde_fecha; ?>" />
				        &nbsp;&nbsp;</td>
				      <td align="left"><input name="desde_hora" type="text" id="desde_hora" value="<?php echo $desde_hora ?>" size="6" /></td>
				      <td>&nbsp;&nbsp;</td>
				      <td align="left"><input name="hasta_fecha" type="text" id="hasta_fecha" size="12" value="<?php echo $hasta_fecha; ?>" />
				        &nbsp;&nbsp;</td>
				      <td align="left"><input name="hasta_hora" type="text" id="hasta_hora" value="<?php echo $hasta_hora ?>" size="6" /></td>
			      </tr>
		    </table>
      </div>
	    <div class="divider"></div>

      <div class="listview todo-list" id="zona_datos">&nbsp;</div>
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
<script src='js/jquery.autocomplete.js' type='text/javascript'></script>
<script src='js/clearinputs.js' type='text/javascript' charset="utf-8"></script>
<script src="js/jquery-ui-1.8.16.custom.min.js" type="text/javascript"></script>
<script src="js/functions.js"></script> n
<script type="text/javascript">
	$(document).ready(function(){

	function pon_datos() {
		var texto = $('#busqueda_dato').val();
		var filtro = "";
		if ((texto != "") && (texto != 'teclee la variable para buscar ...')) filtro = 'texto='+texto+'&';
		var orden = $('.orden_campos:checked').val();
		$('#zona_datos').html('<img src="img/ajax-loader1.gif" width="100" height="15">');
		
		$.ajax({
			type: "POST", 
			url: "dame_lista_datos.php",
			data: filtro+'orden='+orden,
			success: function(a) {
				$('#zona_datos').html(a);
				$('#zona_cantidad_reg').html('('+$('#or_zona_cantidad_reg').val()+' registros)');
			}
		});
		
	}

	var temporizador = "";

	function pon_temporizador(tiempo) {
		if (temporizador != "") clearTimeout(temporizador);
		temporizador = setTimeout(function () {
			pon_datos();
		}, tiempo); 
	}

	$('#busqueda_dato').clearInput();
	$('#busqueda_dato').keydown(function (key) {
		if (((key.keyCode >= 48) && (key.keyCode <= 57)) ||
				((key.keyCode >= 65) && (key.keyCode <= 90)) ||
				((key.keyCode >= 97) && (key.keyCode <= 122)) ||
				(key.keyCode == 32) || (key.keyCode == 45) || (key.keyCode == 35)) {
			pon_temporizador(200);
		} else {
			pon_temporizador(1000);
		}
	});

	pon_datos();
});
</script>
</body>
</html>
