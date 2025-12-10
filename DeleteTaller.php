<?php

include("conexion.php");
$con=conectar();

$Id_Taller=$_GET['Id_Taller'];

$sql="DELETE FROM taller  WHERE Id_Taller='$Id_Taller'";

$query=mysqli_query($con,$sql);
if($query)
{ 
Header("Location: Taller.php");
}
?>
