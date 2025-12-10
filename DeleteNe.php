<?php

include("conexion.php");
$con=conectar();

$conectar1=$_GET['conectar1'];

$sql="DELETE FROM necesita  WHERE conectar1='$conectar1'";

$query=mysqli_query($con,$sql);
if($query)
{ 
Header("Location: Necesitan.php");
}
?>