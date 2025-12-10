<?php

include("conexion.php");
$con=conectar();

$Id_moto=$_GET['Id_moto'];

$sql="DELETE FROM moto  WHERE Id_moto='$Id_moto'";

$query=mysqli_query($con,$sql);
if($query)
{ 
Header("Location: Motos.php");
}
?>
