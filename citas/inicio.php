<?php
include "../conexion/db.php";

// Verificar conexión
if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

// Obtener mascotas
$query_mascotas = "SELECT id_mascota, nombre FROM mascotas";
$resultado_mascotas = mysqli_query($conexion, $query_mascotas);
if (!$resultado_mascotas) {
    die("Error al obtener mascotas: " . mysqli_error($conexion));
}
$lista_mascotas = mysqli_fetch_all($resultado_mascotas, MYSQLI_ASSOC);

// Obtener veterinarios
$query_veterinarios = "SELECT id_veterinario, nombre FROM veterinarios";
$resultado_veterinarios = mysqli_query($conexion, $query_veterinarios);
if (!$resultado_veterinarios) {
    die("Error al obtener veterinarios: " . mysqli_error($conexion));
}
$lista_veterinarios = mysqli_fetch_all($resultado_veterinarios, MYSQLI_ASSOC);

mysqli_close($conexion);
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="../assets/css/bootstrap.css">
     <link rel="stylesheet" href="../assets/css/mascotas.css">
    <title>citas</title>
    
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
       
        <li class="nav-item">
          <a class="nav-link" href="inicio.php">INICIO</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="tabla.php">TABLA</a>
        </li>

       
        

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



<div class="container mt-5">
  <form action="insertar.php" method="POST">
    <h2 class="text-center mb-4">Registrar Cita</h2>

    <div class="mb-3">
      <label for="id_mascota" class="form-label">Mascota:</label>
      <select name="id_mascota" id="id_mascota" class="form-select" required>
        <option value="" disabled selected>Seleccione una Mascota</option>
        <?php foreach ($lista_mascotas as $mascota): ?>
          <option value="<?= $mascota['id_mascota'] ?>"><?= htmlspecialchars($mascota['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="id_veterinario" class="form-label">Veterinario:</label>
      <select name="id_veterinario" id="id_veterinario" class="form-select" required>
        <option value="" disabled selected>Seleccione un Veterinario</option>
        <?php foreach ($lista_veterinarios as $veterinario): ?>
          <option value="<?= $veterinario['id_veterinario'] ?>"><?= htmlspecialchars($veterinario['nombre']) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="fecha" class="form-label">Fecha y Hora de la Cita:</label>
      <input type="datetime-local" name="fecha" id="fecha" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="motivo" class="form-label">Motivo:</label>
      <textarea name="motivo" id="motivo" class="form-control" rows="3" required></textarea>
    </div>

    <div class="text-center mt-4">
      <input type="submit" class="btn btn-success" value="Registrar Cita">
      <a href="tabla.php" class="btn btn-secondary ms-2">Cancelar</a>
    </div>
  </form>
</div>




<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->
      </body>
</html>