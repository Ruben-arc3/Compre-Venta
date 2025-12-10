<?php 
    include("conexion.php");
    $con=conectar();

$Id_Cliente=$_GET['Id_Cliente'];

$sql="SELECT * FROM cliente WHERE Id_Cliente='$Id_Cliente'";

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
                    <form action="ActualizarCliente.php?$row[Id_Cliente']&$row['Id_moto']&$row['Nombre']&$row['Teléfono']" method="POST">
                    <div class="row">
                           <div class="form-group col-md-6" >
                           <label for="inputEmail4" style="font-weight: bold;">Identificador</label>
                                <input type="text" class="form-control mb-3" name="Id_Cliente" placeholder="Id Cliente" value="<?php echo $row['Id_Cliente']  ?>" readonly>
                               </div>
                                 <div class="form-group col-md-6">
                                 <label for="inputEmail4" style="font-weight: bold;">Id Moto</label>
                                <input type="text" class="form-control mb-3" name="Id_moto" placeholder="Nombre" value="<?php echo $row['Id_moto']  ?>">
                                </div>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Nombre</label>
                                <input type="text" class="form-control mb-3" name="Nombre" placeholder="Nombre" value="<?php echo $row['Nombre']  ?>">
                                </div>
                                <br>
                                <br>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Teléfono</label>
                                <input type="text" class="form-control mb-3" name="Teléfono" placeholder="Teléfono" value="<?php echo $row['Teléfono']  ?>">
                                </div>
                        
                            <br>
                            <div>
                                <input type="submit" class="btn btn-primary btn-block" style="margin-bottom: 10px;" value="Actualizar">
                            </div>
                    </form>
                    
                </div>
    </body>
</html>