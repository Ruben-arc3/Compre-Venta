<?php

include("conexion.php");
$con=conectar();

$conectar2=$_GET['conectar2'];

$sql="DELETE FROM estan  WHERE conectar2='$conectar2'";

$query=mysqli_query($con,$sql);
if($query)
{ 
Header("Location: EstanEn.php");
}
?>