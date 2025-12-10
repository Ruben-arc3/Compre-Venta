<?php
include("conexion.php");
$con = conectar();

$sql = "SELECT * FROM repuesto";
$query = mysqli_query($con, $sql);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <title>Repuestos</title>
 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="1.css">
    <link href="https://cdn.datatables.net/1.11.3/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.3/js/dataTables.bootstrap5.min.js"></script>
    <script>
    $(document).ready(function() {
        $('#motos').DataTable({
            "lengthMenu": [[5, 10, 50, -1], [5, 10, 50, "Todos"]],
            "language": {
                "lengthMenu": "Mostrar _MENU_ registros por página",
                "zeroRecords": "No se encontraron registros",
                "info": "",
                "infoEmpty": "",
                "infoFiltered": "",
                "search": "Buscar:",
                "paginate": {
                    "first": "Primero",
                    "last": "Último",
                    "next": "Siguiente",
                    "previous": "Anterior"
                }
            }
        });
    });
</script>

    <script type="text/javascript">
        function confirmDelete() {
            var respuesta = confirm("¿Seguro que desea borrar?");
            if (respuesta == true) {
                alert("Registro Borrado");
                return true;
            } else {
                alert("Ha decidido no borrar el registro");
                return false;
            }
        } 
    </script>
</head>
<body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-ka7Sk0Gln4gmtz2MlQnikT1wXgYsOg+OMhuP+IlRH9sENBO0LRn5q+8nbTov4+1p" crossorigin="anonymous"></script>
  <nav class="navbar navbar-expand-lg navbar-light bg-warning">
      <div class="container-fluid">
        <a class="navbar-brand" href="Principal.html">Inico</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarScroll" aria-controls="navbarScroll" aria-expanded="false" aria-label="Toggle navigation">
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarScroll">
          <ul class="navbar-nav me-auto my-2 my-lg-0 navbar-nav-scroll" style="--bs-scroll-height: 100px;">
            <li class="nav-item">
              <a class="nav-link active" aria-current="page" href="Motos.php">Motos</a>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="Proveedor.php" id="navbarScrollingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Proveedores
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarScrollingDropdown">
                <li><a class="dropdown-item" href="Proveedor.php">Proveedor</a></li>
                <li><a class="dropdown-item" href="ComprasAproveedor.php">Compras</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarScrollingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Mecánica
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarScrollingDropdown">
                <li><a class="dropdown-item" href="Taller.php">Taller</a></li>
                <li><a class="dropdown-item" href="Repuestos.php">Repuestos</a></li>
              </ul>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarScrollingDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Ventas
              </a>
              <ul class="dropdown-menu" aria-labelledby="navbarScrollingDropdown">
                <li><a class="dropdown-item" href="Venta.php">Ventas</a></li>
                <li><a class="dropdown-item" href="Cliente.php">Comprador</a></li>
         
              </ul>
            </li>

          </ul>
          <form class="d-flex" role="search">
            <input class="form-control me-2" type="search" placeholder="Buscar" aria-label="Buscar">
            <button class="btn btn-outline-success" type="submit">Buscar</button>
          </form>
        </div>
      </div>
    </nav>
    <div class="content">
        <div class="container mt-5">
            <div class="row">
                <div class="col-md-3" style="margin-right: 50px;">
                    <h1><span class="badge bg-warning" >Agregar Repuesto</span></h1>
                    <form action="insertarRepuesto.php" method="POST">
                        <input type="text" class="form-control mb-3" name="Id_repuesto" placeholder="Identificar ">
                        <input type="text" class="form-control mb-3" name="Nombre" placeholder="Nombre">
                        <input type="text" class="form-control mb-3" name="Id_moto" placeholder="Id Moto">
                        <input type="text" class="form-control mb-3" name="Id_Taller" placeholder="Id Taller">
                        <input type="text" class="form-control mb-3" name="precio" placeholder="Precio">
                        
                        <input type="submit" class="btn btn-primary">
                    </form>
                </div>
                <div class="col-md-8">
                    <table id="motos" class="table table-hover table-striped table-bordered shadow-lg mt-4" style="width:100%">
                        <thead class="bg-warning">
                            <tr align="center">
                                <th>Identificador</th>
                                <th>Nombre</th>
                                <th>Id Moto</th>
                                <th>Id Taller</th>
                                <th>Precio</th>

                                
                                <th></th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            while ($row = mysqli_fetch_array($query)) {
                            ?>
                            <tr>
                                <th><?php echo $row['Id_repuesto']?></th>
                                <th><?php echo $row['Nombre']?></th>
                                <th style="white-space: nowrap;"><?php echo $row['Id_moto']?></th> 
                                <th style="white-space: nowrap;"><?php echo $row['Id_Taller']?></th>
                                <th style="white-space: nowrap;"><?php echo $row['precio']?></th>

                                <th style="text-align:center"><a href="UpdateRe.php?Id_repuesto=<?php echo $row['Id_repuesto'] ?>"><button type="button" class="btn btn-info">Editar</button></a></th>
                                <th style="text-align:center"><a href="DeleteRe.php?Id_repuesto=<?php echo $row['Id_repuesto'] ?>"><button type="button" class="btn btn-danger" onclick="return confirmDelete()">Eliminar</button></a></th>                                        
                            </tr>
                            <?php 
                            }
                            ?>
                        </tbody>
                    </table>

                    
                </div>
                <div class="col-md-8" width="100%">
                    <th style="text-align:center"><a href="Necesitan.php"><button type="button" class="btn btn-info">Solicitudes de repuestos</button></a></th>
                    </div>
       
            </div>  
        </div>
    </div>
</body>
</html>
