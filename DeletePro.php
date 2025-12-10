<?php

include("conexion.php");
$con=conectar();

$Id_proveedor=$_GET['Id_proveedor'];

$sql="DELETE FROM proveedor  WHERE Id_proveedor='$Id_proveedor'";

$query=mysqli_query($con,$sql);
if($query)
{ 
Header("Location: Proveedor.php");
}
?>
