<?php
include "../conexion/db.php";

// Obtener citas disponibles
$query_citas = "SELECT citas.id_cita, mascotas.nombre AS nombre_mascota, citas.fecha
                FROM citas
                INNER JOIN mascotas ON citas.id_mascota = mascotas.id_mascota";
$resultado_citas = mysqli_query($conexion, $query_citas);

$lista_citas = mysqli_fetch_all($resultado_citas, MYSQLI_ASSOC);

mysqli_close($conexion);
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
    <a class="navbar-brand" href="#">Veterinario</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Empleados</a>
        </li>
        <li class="nav-item"><a class="nav-link" href="inicio.php"> TRATAMIENTO</a></li>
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


<div class="container">




<form action="insertar.php" method="POST">
    <h2 class="text-center mb-4">Registrar Tratamiento</h2>
    
   
    <div class="mb-3">
      <label for="id_cita" class="form-label">Cita:</label>
      <select name="id_cita" id="id_cita" class="form-select" required>
        <option value="" disabled selected>Seleccione una cita</option>
        <?php foreach ($lista_citas as $cita): ?>
          <option value="<?= $cita['id_cita'] ?>">
            <?= "ID: {$cita['id_cita']} - Mascota: {$cita['nombre_mascota']} - Fecha: " . date('d/m/Y H:i', strtotime($cita['fecha'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    
    <label for="descripcion">Descripción:</label>
    <textarea class="form-control" name="descripcion" id="descripcion" rows="3" required></textarea>
     
    <label for="medicamentos">Medicamentos:</label>
    <input class="form-control" type="medicamentos" name="medicamentos" id="medicamentos" required />
    
  
    <label for="costo">Costo:</label>
    <input class="form-control" type="number" step="0.01" name="costo" id="costo" required />
    <br>
     <div class="col-12 text-center mt-4">
    <input type="submit"  class="btn btn-success" value="Registrar Tratamiento" />
    </div>
  </form>




</div>













<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->
</body>
</html>