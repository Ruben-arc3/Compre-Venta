<?php

include("conexion.php");
$con=conectar();

$Id_moto=$_POST['Id_moto'];
$Id_proveedor=$_POST['Id_proveedor'];
$Modelo=$_POST['Modelo'];
$Id_Taller=$_POST['Id_Taller'];
$Problemas_legales=$_POST['Problemas_legales'];
$Precio_de_compra=$_POST['Precio_de_compra'];

$sql="UPDATE moto SET  Id_moto='$Id_moto',Id_proveedor='$Id_proveedor',Modelo='$Modelo',Id_Taller='$Id_Taller',Problemas_legales='$Problemas_legales',Precio_de_compra='$Precio_de_compra' WHERE Id_moto='$Id_moto'";

$query=mysqli_query($con,$sql);

    if($query){
        //echo $sql;
        Header("Location: Motos.php");
    }
?>