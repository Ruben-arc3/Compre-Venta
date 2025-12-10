<?php

include("conexion.php");
$con=conectar();

$Id_proveedor=$_POST['Id_proveedor'];
$Nombre=$_POST['Nombre'];
$Teléfono=$_POST['Teléfono'];
$Dirección=$_POST['Dirección'];


$sql="UPDATE proveedor SET  Id_proveedor='$Id_proveedor',Nombre='$Nombre',Teléfono='$Teléfono',Dirección='$Dirección' WHERE  Id_proveedor='$Id_proveedor'";

$query=mysqli_query($con,$sql);

    if($query){
        //echo $sql;
        Header("Location: Proveedor.php");
    }
?>