<?php

include("conexion.php");
$con=conectar();

$Id_repuesto=$_POST['Id_repuesto'];
$Nombre=$_POST['Nombre'];
$Id_moto=$_POST['Id_moto'];
$Id_Taller=$_POST['Id_Taller'];
$precio=$_POST['precio'];



$sql="UPDATE repuesto SET  Id_repuesto='$Id_repuesto',Nombre='$Nombre',Id_moto='$Id_moto',Id_Taller='$Id_Taller', precio='$precio' WHERE Id_repuesto='$Id_repuesto'";

$query=mysqli_query($con,$sql);

    if($query){
        //echo $sql;
        Header("Location: Repuestos.php");
    }
?>