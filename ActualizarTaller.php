<?php

include("conexion.php");
$con=conectar();

$Id_Taller=$_POST['Id_Taller'];
$Nombre=$_POST['Nombre'];
$Teléfono=$_POST['Teléfono'];
$Dirección=$_POST['Dirección'];


$sql="UPDATE taller SET Id_Taller='$Id_Taller',Nombre='$Nombre',Teléfono='$Teléfono',Dirección='$Dirección' WHERE  Id_Taller='$Id_Taller'";

$query=mysqli_query($con,$sql);

    if($query){
        //echo $sql;
        Header("Location: Taller.php");
    }
?>