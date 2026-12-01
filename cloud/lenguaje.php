<?php
//inicio la sesi&oacute;n
class filtro_dcs{
	var $id_variable;
	var $color_escala;
	var $linea_escala;
	var $desde_escala;
	var $hasta_escala;
	var $unidades_escala;
	var $grupo_de_muestreo;
	var $off_escalas;
	var $agrupar;
	var $valor_media;
	var $unidades_media;
}

class selector_dcs {
	var $desde_fecha;
	var $desde_hora;
	var $hasta_fecha;
	var $hasta_hora;
}

/* class datos_ptam{
	var $sel_equipo;
} */

if (!isset($_SESSION)) {
  session_start();
}

//inicio la sesi&oacute;n
if (!isset($_SESSION['filtro_dcs'])) { 
	$_SESSION['filtro_dcs'] = array();
}

if (!isset($_SESSION['selector_dcs'])) { 
	$_SESSION['selector_dcs'] = new selector_dcs;
	$_SESSION['selector_dcs']->desde_fecha = NULL;
	$_SESSION['selector_dcs']->desde_hora = NULL;
	$_SESSION['selector_dcs']->hasta_fecha = NULL;
	$_SESSION['selector_dcs']->hasta_hora = NULL;
	$_SESSION['selector_dcs']->select_media = 0;
	$_SESSION['selector_dcs']->campo_val_sel = '';
	$_SESSION['selector_dcs']->consulta_dcs = NULL;
	$_SESSION['selector_dcs']->linea_sesion = NULL;
}

// *** Restrict Access To Page: Grant or deny access to this page
function isAuthorized($strUsers, $strGroups, $UserName, $UserGroup) { 
  // For security, start by assuming the visitor is NOT authorized. 
  $isValid = False; 

  // When a visitor has logged into this site, the Session variable MM_Username set equal to their username. 
  // Therefore, we know that a user is NOT logged in if that Session variable is blank. 
  if (!empty($UserName)) { 
    // Besides being logged in, you may restrict access to only certain users based on an ID established when they login. 
    // Parse the strings into arrays. 
    $arrUsers = Explode(",", $strUsers); 
    $arrGroups = Explode(",", $strGroups); 
    if (in_array($UserName, $arrUsers)) { 
      $isValid = true; 
    } 
    /* // Or, you may restrict access to only certain users based on their username. 
    if (in_array($UserGroup, $arrGroups)) { 
      $isValid = true; 
    }  */
    if (($strUsers == "") && true) { 
      $isValid = true; 
    } 
  } 
  return $isValid; 
}

$MM_restrictGoTo = "logout.php";
if (!((isset($_SESSION['MM_Username'])) && (isAuthorized("",'', $_SESSION['MM_Username'], $_SESSION['MM_UserId'])))) {   
	$MM_qsChar = "?";
	$MM_referrer = $_SERVER['PHP_SELF'];
	if (strpos($MM_restrictGoTo, "?")) $MM_qsChar = "&";
	if (isset($_SERVER['QUERY_STRING']) && strlen($_SERVER['QUERY_STRING']) > 0) 
	$MM_referrer .= "?" . $_SERVER['QUERY_STRING'];
	$MM_restrictGoTo = $MM_restrictGoTo. $MM_qsChar . "accesscheck=" . urlencode($MM_referrer);
	header("Location: ". $MM_restrictGoTo); 
	exit;
}

?>
