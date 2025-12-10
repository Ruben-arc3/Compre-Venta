<?php

include("conexion.php");
$con=conectar();

$conectar2=$_POST['conectar2'];
$Id_repuesto=$_POST['Id_repuesto'];
$Id_Taller=$_POST['Id_moto'];



$sql="UPDATE estan SET  conectar1='$conectar', Id_repuesto='$Id_repuesto',Id_moto='$Id_Taller' WHERE conectar2='$conectar2'";

$query=mysqli_query($con,$sql);

    if($query){
        //echo $sql;
        Header("Location: EstanEn.php");
    }
?>