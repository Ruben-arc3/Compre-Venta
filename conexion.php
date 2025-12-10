<?php
function conectar(){
    $host = "localhost";    // Host del servidor MySQL
    $user = "root";         // Tu usuario de MySQL Workbench
    $pass = ""; // La contraseña que usas en Workbench
    $bd   = "compra-venta"; // Nombre de tu base de datos
    $port = 3306;           // Puerto de MySQL Server

    // Conexión usando mysqli con puerto
    $con = mysqli_connect($host, $user, $pass, $bd, $port);

    if(!$con){
        die("Error de conexión: " . mysqli_connect_error());
    }

    return $con;
}
?>
