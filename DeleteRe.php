<?php

include("conexion.php");
$con=conectar();

$Id_repuesto$_GET['Id_repuesto'];

$sql="DELETE FROM repuesto  WHERE Id_repuesto='$Id_repuesto'";

$query=mysqli_query($con,$sql);
if($query)
{ 
Header("Location: Repuestos.php");
}
?>
