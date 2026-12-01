<?php


function es_opcion($opcion)
{
    $devuelto = false;
    if (stripos($_SERVER['PHP_SELF'], $opcion) > -1) {
        $devuelto = true;
    }
    return $devuelto;
}

