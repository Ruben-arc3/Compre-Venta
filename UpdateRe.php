<?php 
    include("conexion.php");
    $con=conectar();

$Id_repuesto=$_GET['Id_repuesto'];

$sql="SELECT * FROM repuesto WHERE Id_repuesto='$Id_repuesto'";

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
                    <form action="ActualizarRe.php?$row[Id_repuesto']&$row['Nombre']&$row['Id_moto']&$row['Id_Taller']&$row['precio']" method="POST">
                    <div class="row">
                           <div class="form-group col-md-6" >
                           <label for="inputEmail4" style="font-weight: bold;">Identificador</label>
                                <input type="text" class="form-control mb-3" name="Id_repuesto" placeholder="Id Repuesto" value="<?php echo $row['Id_repuesto']  ?>" readonly>
                               </div>
                                 <div class="form-group col-md-6">
                                 <label for="inputEmail4" style="font-weight: bold;">Nombre</label>
                                <input type="text" class="form-control mb-3" name="Nombre" placeholder="Nombre" value="<?php echo $row['Nombre']  ?>">
                                </div>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Id Moto</label>
                                <input type="text" class="form-control mb-3" name="Id_moto" placeholder="Id Moto" value="<?php echo $row['Id_moto']  ?>">
                                </div>
                                <br>
                                <br>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Id Taller</label>
                                <input type="text" class="form-control mb-3" name="Id_Taller" placeholder="Id Taller" value="<?php echo $row['Id_Taller']  ?>">
                                </div>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Precio del repuesto </label>
                                <input type="text" class="form-control mb-3" name="precio" placeholder="Precio" value="<?php echo $row['precio']  ?>">
                                </div>
                            <br>
                            <div>
                                <input type="submit" class="btn btn-primary btn-block" style="margin-bottom: 10px;" value="Actualizar">
                            </div>
                    </form>
                    
                </div>
    </body>
</html>