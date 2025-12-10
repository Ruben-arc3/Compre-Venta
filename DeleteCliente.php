<?php

include("conexion.php");
$con=conectar();

$Id_Cliente=$_GET['Id_Cliente'];

$sql="DELETE FROM cliente  WHERE Id_Cliente='$Id_Cliente'";

$query=mysqli_query($con,$sql);
if($query)
{ 
Header("Location: Cliente.php");
}
?>