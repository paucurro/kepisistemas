<?php require_once('lenguaje.php'); ?>
<?php require_once('libreria.php'); ?>
<?php

function esta_id_en_array($array, $variable, $valor_encontrar) {

	if (!isset($array) || !isset($variable)) return false;

	for ($t=0; $t <count($array); $t++) {
		if ($array[$t]->$variable == $valor_encontrar)
			return(true);
	}
	return false;
}

$debug = false;
if (isset($_REQUEST['debug'])) $debug = true;


if (isset($_REQUEST['todos_del'])) {
	unset($_SESSION['filtro_dcs']);
	echo "Eliminado todo.";
	$_SESSION['filtro_dcs'] = array();
}

if (isset($_REQUEST['desde_fecha'])) {
	$_SESSION['selector_dcs']->desde_fecha = $_REQUEST['desde_fecha'];
}

if (isset($_REQUEST['hasta_fecha'])) {
	$_SESSION['selector_dcs']->hasta_fecha = $_REQUEST['hasta_fecha'];
}

if (isset($_REQUEST['desde_fecha_mostrada'])) {
	$_SESSION['selector_dcs']->desde_fecha_mostrada = $_REQUEST['desde_fecha_mostrada'];
}

if (isset($_REQUEST['hasta_fecha_mostrada'])) {
	$_SESSION['selector_dcs']->hasta_fecha_mostrada = $_REQUEST['hasta_fecha_mostrada'];
}

if (isset($_REQUEST['desde_hora'])) {
	$_SESSION['selector_dcs']->desde_hora = $_REQUEST['desde_hora'];
}

if (isset($_REQUEST['hasta_hora'])) {
	$_SESSION['selector_dcs']->hasta_hora = $_REQUEST['hasta_hora'];
}

if (isset($_REQUEST['select_media'])) {
	$_SESSION['selector_dcs']->select_media = $_REQUEST['select_media'];
	$_SESSION['selector_dcs']->campo_val_sel = '';
}

if (isset($_REQUEST['campo_val_sel'])) {
	$_SESSION['selector_dcs']->campo_val_sel = $_REQUEST['campo_val_sel'];
	$_SESSION['selector_dcs']->select_media = 0;
}

if (isset($_REQUEST['SelInst'])) {
	$_SESSION['SelInst'] = $_REQUEST['SelInst'];
	echo "OK";
}

?>