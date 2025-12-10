<?php

include("conexion.php");
$con=conectar();

$conectar1=$_POST['conectar1'];
$Id_repuesto=$_POST['Id_repuesto'];
$Id_moto=$_POST['Id_moto'];



$sql="UPDATE necesita SET  conectar1='$conectar', Id_repuesto='$Id_repuesto',Id_moto='$Id_moto' WHERE conectar1='$conectar1'";

$query=mysqli_query($con,$sql);

    if($query){
        //echo $sql;
        Header("Location: Necesitan.php");
    }
?>