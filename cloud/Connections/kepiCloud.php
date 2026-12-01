<?php
ini_set('display_errors',1);
ini_set('display_startup_errors',1);
error_reporting(-1);

ini_set("include_path", '/home/kepi_usr/cloud/php:' . ini_get("include_path")  );

# FileName="Connection_php_mysql.htm"
# Type="MYSQL"
# HTTP="true"
$hostname_kepiCloud = "localhost";
$database_kepiCloud = "kepiCloud";
$username_kepiCloud = "KepiCloudUser";
$password_kepiCloud = "hJGZRN0pwGGN";
$kepiCloud = mysqli_connect($hostname_kepiCloud, $username_kepiCloud, $password_kepiCloud) or trigger_error(mysqli_error(),E_USER_ERROR); 
?>