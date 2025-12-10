<?php 
    include("conexion.php");
    $con=conectar();

$Id_adquisicion=$_GET['Id_adquisicion'];

$sql="SELECT * FROM vende WHERE Id_adquisicion='$Id_adquisicion'";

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
                    <form action="ActualizarCompra.php?$row[Id_adquisicion']&$row['Id_proveedor']&$row['Id_moto']" method="POST">
                    <div class="row">
                           <div class="form-group col-md-6" >
                           <label for="inputEmail4" style="font-weight: bold;">Identificador</label>
                                <input type="text" class="form-control mb-3" name="Id_adquisicion" placeholder="Id proveedor" value="<?php echo $row['Id_adquisicion']  ?>" readonly>
                               </div>
                                 <div class="form-group col-md-6">
                                 <label for="inputEmail4" style="font-weight: bold;">Nombre</label>
                                <input type="text" class="form-control mb-3" name="Id_proveedor" placeholder="Nombre" value="<?php echo $row['Id_proveedor']  ?>">
                                </div>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Teléfono</label>
                                <input type="text" class="form-control mb-3" name="Id_moto" placeholder="Telefono" value="<?php echo $row['Id_moto']  ?>">
                                </div>
                                <br>
                                <br>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Direccion</label>
                                <input type="text" class="form-control mb-3" name="Dirección" placeholder="Dirección" value="<?php echo $row['Dirección']  ?>">
                                </div>
                        
                            <br>
                            <div>
                                <input type="submit" class="btn btn-primary btn-block" style="margin-bottom: 10px;" value="Actualizar">
                            </div>
                    </form>
                    
                </div>
    </body>
</html>