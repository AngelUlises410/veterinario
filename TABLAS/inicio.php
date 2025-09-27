<?php
include "../conexion/db.php"; // Asegúrate de que este archivo tenga $conexion correctamente definido

// Consulta a la vista
$query = "SELECT * FROM vista_info_completa";
$resultado = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="../assets/css/bootstrap.css">
     <link rel="stylesheet" href="../assets/css/mascotas.css">
    <title>tratamiento</title>
    
</head>
<body>
    
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Información</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Empleados</a>
        </li>
        <li class="nav-item"><a class="nav-link" href="inicio.php">DATOS COMPLETOS</a></li>
        <li class="nav-item"><a class="nav-link" href="tabla.php">TABLA</a></li>
       
        <li class="nav-item">
          <a class="nav-link" href="../menu.php">REGRESAR</a>
        </li>
      
    </ul>
      <span class="navbar-text">
        "Todos los derecho reservados" 
      </span>
    </div>
  </div>
</nav>



<div class="container mt-4">
  

          <h5 class="text-center mb-4">Ingrese el Nombre para Buscar</h5>
          <div class="container">
          <input  class="form-control" type="text" id="searchInput" placeholder="Buscar dato...">
          </div>

    <h2 class="text-center mb-4">Vista de Información Completa</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-sm">
            <thead class="table-dark text-center">
                <tr>
                    <th>ID_Cliente</th>
                    <th>Nombre Cliente</th>
                    <th>Apellido paterno cliente</th>
                    <th>Apellido materno cliente</th>
                    <th>Teléfono Cliente</th>
                    <th>Email Cliente</th>
                    <th>Nombre Mascota</th>
                    <th>Especie mascota </th>
                    <th>Raza mascota</th>
                    <th>Edad mascota</th>
                    <th>Sexo mascota</th>
                    <th>Fecha Nacimiento mascota</th>
                    <th>ID_Cita</th>
                    <th>Fecha Cita</th>
                    <th>Motivo Cita</th>
                    <th>ID_Tratamiento</th>
                    <th>Descripción tratamiento</th>
                    <th>Medicamentos tratamiento</th>
                    <th>Costo tratamiento</th>
                    <th>Nombre Veterinario</th>
                    <th>Especialidad veterinario</th>
                    <th>Teléfono Veterinario</th>
                    <th>Email Veterinario</th>
                </tr>
            </thead>
            <tbody  id="tableBody">
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr class="text-center align-middle">
                        <td><?= $fila['id_cliente'] ?></td>
                        <td><?= $fila['nombre_cliente'] ?></td>
                        <td><?= $fila['apellido_primero'] ?></td>
                        <td><?= $fila['apellido_segundo'] ?></td>
                        <td><?= $fila['telefono_cliente'] ?></td>
                        <td><?= $fila['email_cliente'] ?></td>
                        <td><?= $fila['nombre_mascota'] ?></td>
                        <td><?= $fila['especie'] ?></td>
                        <td><?= $fila['raza'] ?></td>
                        <td><?= $fila['edad'] ?></td>
                        <td><?= $fila['sexo'] ?></td>
                        <td><?= $fila['fecha_nacimiento'] ?></td>
                        <td><?= $fila['id_cita'] ?></td>
                        <td><?= $fila['fecha_cita'] ?></td>
                        <td><?= $fila['motivo'] ?></td>
                        <td><?= $fila['id_tratamiento'] ?></td>
                        <td><?= $fila['descripcion'] ?></td>
                        <td><?= $fila['medicamentos'] ?></td>
                        <td>$<?= number_format($fila['costo'], 2) ?></td>
                        <td><?= $fila['nombre_veterinario'] ?></td>
                        <td><?= $fila['especialidad'] ?></td>
                        <td><?= $fila['telefono_veterinario'] ?></td>
                        <td><?= $fila['email_veterinario'] ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>





<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
   <script src="../assets/js/funciones.js"></script> 

    <!--aquitenemos los direccionadores del buscador y sus complementos--->
                <script src="../assets/js/jquery.js"></script>
                <script src="../assets/js/buscador.js"></script> 

   

</body>
</html>






































































