<?php 
    include("conexion.php");
    $con=conectar();

$conectar1=$_GET['conectar1'];


$sql="SELECT * FROM necesita WHERE conectar1='$conectar1'";


$query=mysqli_query($con,$sql);

$row=mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <title></title>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="css/style.css" rel="stylesheet">
        <title>Actualizar</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-giJF6kkoqNQ00vy+HMDP7azOuL0xtbfIcaT9wjKHr8RbDVddVHyTfAAsrekwKmP1" crossorigin="anonymous">
        <link rel="stylesheet" href="1.css">

    </head>
    <body>
                <div class="container-23 row bg-warning ">
                    <form action="ActualizarNe.php?$row['conectar1']&$row[Id_repuesto']&$row['Id_moto']" method="POST">
                    <div class="row">
                    <div class="col-md-8" >
                           
                           <div class="col-md-8" >
                           <label for="inputEmail4" style="font-weight: bold;">Id Repuesto</label>
                                <input type="text" class="form-control mb-3" name="Id_repuesto" placeholder="Id Repuesto" value="<?php echo $row['Id_repuesto']  ?>" >
                               </div>
                                 <div class="form-group col-md-8">
                                 <label for="inputEmail4" style="font-weight: bold;">Id Moto</label>
                                <input type="text" class="form-control mb-3" name="Id_moto" placeholder="Id Moto" value="<?php echo $row['Id_moto']  ?>">
                                </div>
                                
                        
                            <br>
                            <div>
                                <input type="submit" class="btn btn-primary btn-block" style="margin-bottom: 10px;" value="Actualizar">
                            </div>
                    </form>
                    
                </div>
    </body>
</html>