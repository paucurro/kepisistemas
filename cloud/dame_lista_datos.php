<?php require('Connections/kepiCloud.php'); ?>
<?php require_once('lenguaje.php'); ?>
<?php require_once('libreria.php'); ?>
<?php

$colname_lista_datos = "-1";
if ((isset($_REQUEST['texto'])) or (isset($_REQUEST['orden']))) {
	$filtro = "WHERE 1 ";
	if (isset($_REQUEST['texto'])) {
	  $colname_texto = $_REQUEST['texto'];
		if ($filtro == '')
			$filtro = "WHERE (descripcion LIKE '%".$colname_texto."%' OR tags_dcs LIKE '%".$colname_texto."%' OR id = '".$colname_texto."') ";
		else 
			$filtro .= " AND (descripcion LIKE '%".$colname_texto."%' OR tags_dcs LIKE '%".$colname_texto."%' OR id = '".$colname_texto."')";
	}
  $orden = $_REQUEST['orden'];

	mysqli_select_db($kepiCloud, $database_kepiCloud);
	$query_lista_datos = sprintf("SELECT * FROM tags %s ORDER BY %s ASC", $filtro, $orden);
	$lista_datos = mysqli_query($kepiCloud, $query_lista_datos) or die(mysqli_error($kepiCloud));
	$row_lista_datos = mysqli_fetch_assoc($lista_datos);
	$totalRows_lista_datos = mysqli_num_rows($lista_datos);

	?>	

		<?php 
		if ($totalRows_lista_datos > 0) {
			do { ?>
          <div class="media pading_lista">
              <label class="pull-left">
                    <input class="check-all" type="checkbox" value="" <?php if (esta_id_en_array($_SESSION['filtro_dcs'], 'id_variable', $row_lista_datos['id'])) echo "checked readonly"; ?> id="dato_<?php echo $row_lista_datos['id']; ?>" rel="<?php echo $row_lista_datos['id']; ?>" >
              </label>
              <div class="media-body">
                  <?php echo utf8_encode($row_lista_datos['descripcion']).' - #'.$row_lista_datos['id']; ?>&nbsp;
                  <div class="list-options">
                      <button class="btn btn-gr-gray btn-sm CheckIt" id="1">Seleccionar</button>
                  </div>
              </div>
          </div>
			<?php } while($row_lista_datos = mysqli_fetch_assoc($lista_datos)); ?>
		<?php } ?>
		
		<?php if (($totalRows_lista_datos == 0)) { ?>
    	 <div class="media">No hay datos para la consulta</div>
	  <?php } ?>
	<input name="or_zona_cantidad_reg" type="hidden" id="or_zona_cantidad_reg" value="<?php echo $totalRows_lista_datos; ?>" />
	<?php 
	mysqli_free_result($lista_datos);

} else {
	echo "* * * Error de par&aacute;metros * * *";
}
?>
