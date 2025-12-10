<?php

include("conexion.php");
$con=conectar();

$Id_venta=$_POST['Id_venta'];
$Id_cliente=$_POST['Id_cliente'];
$Id_moto=$_POST['Id_moto'];
$Fecha=$_POST['Fecha'];



$sql="UPDATE venta SET  Id_venta='$Id_venta',Id_cliente='$Id_cliente',Id_moto='$Id_moto',Fecha='$Fecha' WHERE  Id_venta='$Id_venta'";

$query=mysqli_query($con,$sql);

    if($query){
        //echo $sql;
        Header("Location: Venta.php");
    }
?>