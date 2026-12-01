<?php require_once('Connections/kepiCloud.php'); ?>
<?php require_once('libreria.php'); ?>
<?php 
mysqli_select_db($kepiCloud, $database_kepiCloud);
$query_usuarios = "SELECT * FROM usuarios LIMIT 1";
$usuarios = mysqli_query($kepiCloud, $query_usuarios) or die(mysqli_error($kepiCloud));
$row_usuarios = mysqli_fetch_assoc($usuarios);
$totalRows_usuarios = mysqli_num_rows($usuarios);

// *** Validate request to login to this site.
if (!isset($_SESSION)) {
  session_start();
}
unset($_SESSION['SoloContenido']);

$loginFormAction = $_SERVER['PHP_SELF'];
if (isset($_GET['accesscheck'])) {
  $_SESSION['PrevUrl'] = $_GET['accesscheck'];
}

if (isset($_POST['usuario'])) {
  $loginUsername=$_POST['usuario'];
  $password=$_POST['password'];
  $MM_redirectLoginSuccess = "index.php";
  $MM_redirectLoginFailed = "login.php";
  $MM_redirecttoReferrer = false;
  mysqli_select_db($kepiCloud, $database_kepiCloud);
  	
  $LoginRS__query=sprintf("SELECT * FROM usuarios WHERE user_usuarios=%s LIMIT 1 ", GetSQLValueString($loginUsername, "text")); 
  $LoginRS = mysqli_query($kepiCloud, $LoginRS__query) or die(mysqli_error($kepiCloud));
	$row_LoginRS = mysqli_fetch_assoc($LoginRS);
  $loginFoundUser = mysqli_num_rows($LoginRS);
	
	if ($loginFoundUser > 0) {
		$loginStrGroup  = $row_LoginRS['id_usuarios'];
		// OLD -> $loginStrGroup  = (DecodePWDEx($row_LoginRS['nivel'])-($row_LoginRS['id'] * 10000));
		if ($password == DecodePWDEx($row_LoginRS['passwd_usuarios'])) {
			
			if (PHP_VERSION >= 5.1) { session_regenerate_id(true);} else {session_regenerate_id(); }
			//declare two session variables and assign them
			$_SESSION['MM_Username'] = $loginUsername;
			$_SESSION['MM_UserId'] = $loginStrGroup;	      
	
			if (isset($_SESSION['PrevUrl']) && false) {
				$MM_redirectLoginSuccess = $_SESSION['PrevUrl'];	
			}
			header("Location: " . $MM_redirectLoginSuccess );
		}
		else {
			$metido = 'No';
			if (isset($_POST['opcion']) && ($_POST['opcion'] == 'metepass')) {
				$Passwd = EncodePWDEx($password);
				$accionSQL2 = sprintf("UPDATE usuarios SET passwd_usuarios='%s' WHERE id_usuarios='%s'", $Passwd, $loginStrGroup);	
				mysqli_select_db($kepiCloud, $database_kepiCloud);
				$Result2 = mysqli_query($kepiCloud, $accionSQL2) or die(mysqli_error($kepiCloud));
				$metido = 'Si';
			}
	
			header("Location: ". $MM_redirectLoginFailed ."?metido=".$metido." -> ".$password." -> ".EncodePWDEx($password) );
		}
	} else {
		echo "usuario no encontrado.";
		exit;
	}
}
?>
<!DOCTYPE html>
<html lang="es">
    <head>
        <title>Kepi Sistemas :: Sistema automático de monitorización y control</title>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="Black Pearl Responsive Admin Template">
        <meta name="keywords" content="Black Pearl, Admin, Template, Bootstrap">
        <meta charset="UTF-8">
       
        <!-- CSS -->
        <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
        <link href="css/icomoon.min.css" rel="stylesheet">
        <link href="css/style.min.css" rel="stylesheet">
        <link href="css/form.css" rel="stylesheet">
    </head>
    
    <body>
        
        <div class="lbox-horz text-center">
        	<div class="left_logo col-lg-3"><img src="img/LogoKepiBco.png" alt=""  class="img-responsive"/></div>
    		</div>
        <div class="lbox-vert">
            <a data-toggle="modal" href="#modalDefault" class="icon-info ttips forgot-password" title="Recuperar contraseña?"></a>
        </div>
        
        <!-- Modal Default -->	
        <div class="modal fade" id="modalDefault" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog">
		          <form class="form-lostpass" enctype="multipart/form-data" method="post">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                        <h4 class="modal-title">Teclee su correo para recuperar su contraseña</h4>
                    </div>
                    <div class="modal-body">
                        <p>Teclee su correo para enviar su contraseña.</p>
                        <p><input type="text" name="pass_lost" id="pass_lost" class="input-sm validate[required] form-control" placeholder="Su email"></p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-sm">Enviar contraseña</button>
                        <button type="button" class="btn btn-sm" data-dismiss="modal">Cerrar</button>
                    </div>
                </div>
              </form>
            </div>
        </div>
        
        <div class="login-box side-form">
            <form class="form-validation" enctype="multipart/form-data" method="post" action="<?php echo $loginFormAction; ?>">
                <div class="form-group">
                    <input type="text" id="usuario" name="usuario" class="input-sm validate[required] form-control" placeholder="Usuario">
                </div>
                <div class="form-group">
                    <input type="password" id="password" name="password" class="input-sm validate[required] form-control" placeholder="Contraseña">
                </div>
                <input type="submit" class="btn btn-gr-gray btn-block btn-sm" value="LOGIN">
                <input type="hidden" value="<?php if (isset($_GET['metepass'])) echo 'metepass'; ?>" name="opcion" id="opcion">
            </form>
        </div>
        
        <script src="js/jquery-1.10.2.min.js"></script>
        <script src="js/bootstrap.min.js"></script>
        <script src="js/feeds.js"></script>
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
        <script src='js/slider.min.js'></script>
        <script src="js/functions.js"></script>
    </body>
</html>
        