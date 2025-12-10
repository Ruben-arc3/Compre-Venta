<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=
    , initial-scale=1.0">
    <title>Document</title>
    <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/style.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
</head>
<body>
    

<?php
include("conexion.php");
$con=conectar();


$Id_repuesto = $_POST['Id_repuesto'];
$Nombre = $_POST['Nombre'];
$Id_moto= $_POST['Id_moto'];
$Id_Taller = $_POST['Id_Taller'];
$precio= $_POST['precio'];


if(empty($Id_repuesto))
{
echo '<div class="container">
      <div class="row">
     <div class="col-md-3  col-sm-6 col-xs-12">';
echo '<div class="alert alert-danger" role="alert"> Id moto vacio </div>';
echo '<th><input type="button" value="Página anterior" onClick="history.go(-1);"></th>';
echo '</div>
</div>
</div>';          
}
else
{
    
$sql = "INSERT INTO repuesto (Id_repuesto, Nombre, Id_moto, Id_Taller,precio) VALUES ('$Id_repuesto', '$Nombre', '$Id_moto', '$Id_Taller','$precio')";

$query= mysqli_query($con,$sql);

    if($query){
        header("Location:".$_SERVER['HTTP_REFERER']);  
              }
    else 
        {
        echo '<div class="container">
        <div class="row">
        <div class="col-md-3  col-sm-6 col-xs-12">';
        echo '<div class="alert alert-warning" role="alert"> Error en el Ingreso del registro </div>';
        echo '<th><input type="button" value="Página anterior" onClick="history.go(-1);"></th>';
        echo '</div>
        </div>
        </div>';        
        }

}       

?>
</body>
</html>