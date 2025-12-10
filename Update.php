<?php 
    include("conexion.php");
    $con=conectar();

$Id_moto=$_GET['Id_moto'];

$sql="SELECT * FROM moto WHERE Id_moto='$Id_moto'";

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
                <div class="container-23 row bg-warning">
                    <form action="Actualizar.php?$row[Id_moto']&$row['Id_Proveedor']&$row['Modelo']" method="POST">
                    <div class="row">
                           <div class="form-group col-md-6" >
                           <label for="inputEmail4" style="font-weight: bold;">Identificador</label>
                                <input type="text" class="form-control mb-3" name="Id_moto" placeholder="Codigo Moto" value="<?php echo $row['Id_moto']  ?>" readonly>
                               </div>
                                 <div class="form-group col-md-6">
                                 <label for="inputEmail4" style="font-weight: bold;">Proveedor</label>
                                <input type="text" class="form-control mb-3" name="Id_proveedor" placeholder="Proveedor" value="<?php echo $row['Id_proveedor']  ?>">
                                </div>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Modelo</label>
                                <input type="text" class="form-control mb-3" name="Modelo" placeholder="Modelo" value="<?php echo $row['Modelo']  ?>">
                                </div>
                                <br>
                                <br>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Taller</label>
                                <input type="text" class="form-control mb-3" name="Id_Taller" placeholder="Taller" value="<?php echo $row['Id_Taller']  ?>">
                                </div>
                                <div class="form-group col-md-6">
                                <label for="inputEmail4" style="font-weight: bold;">Problemas legales</label>
                                <input type="text" class="form-control mb-3" name="Problemas_legales" placeholder="Problemas legales" value="<?php echo $row['Problemas_legales']  ?>">
                              </div>
                              <div class="form-group col-md-6">  
                                <label for="inputEmail4" style="font-weight: bold;">Precio de compra</label>
                                <input type="text" class="form-control mb-3" name="Precio_de_compra" placeholder="Precio" value="<?php echo $row['Precio_de_compra']  ?>">
                            </div>
                            <br>
                            <div>
                                <input type="submit" class="btn btn-primary btn-block" style="margin-bottom: 10px;" value="Actualizar">
                            </div>
                    </form>
                    
                </div>
    </body>
</html>