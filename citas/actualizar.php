<?php
include "../conexion/db.php";

// Verificar si se recibe el ID de la cita
if (!isset($_GET['id'])) {
    die("ID de cita no especificado.");
}

$id_cita = intval($_GET['id']);

// Obtener datos actuales de la cita
$query_cita = "SELECT * FROM citas WHERE id_cita = $id_cita";
$resultado_cita = mysqli_query($conexion, $query_cita);

if (!$resultado_cita || mysqli_num_rows($resultado_cita) === 0) {
    die("Cita no encontrada.");
}

$cita = mysqli_fetch_assoc($resultado_cita);

// Obtener mascotas
$query_mascotas = "SELECT id_mascota, nombre FROM mascotas";
$resultado_mascotas = mysqli_query($conexion, $query_mascotas);
$lista_mascotas = mysqli_fetch_all($resultado_mascotas, MYSQLI_ASSOC);

// Obtener veterinarios
$query_veterinarios = "SELECT id_veterinario, nombre FROM veterinarios";
$resultado_veterinarios = mysqli_query($conexion, $query_veterinarios);
$lista_veterinarios = mysqli_fetch_all($resultado_veterinarios, MYSQLI_ASSOC);

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Cita</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/mascotas.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Veterinario</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="#">Empleados</a></li>
        <li class="nav-item"><a class="nav-link" href="inicio.php">INICIO</a></li>
        <li class="nav-item"><a class="nav-link" href="tabla.php">TABLA</a></li>
        <li class="nav-item"><a class="nav-link" href="../menu.php">REGRESAR</a></li>
      </ul>
      <span class="navbar-text">"Todos los derechos reservados"</span>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <form action="update.php" method="POST">
    <h2 class="text-center mb-4">Actualizar Cita</h2>

    <!-- ID oculto -->
    <input type="hidden" name="id_cita" value="<?= $cita['id_cita'] ?>">

    <div class="mb-3">
      <label for="id_mascota" class="form-label">Mascota:</label>
      <select name="id_mascota" id="id_mascota" class="form-select" required>
        <option value="" disabled>Seleccione una Mascota</option>
        <?php foreach ($lista_mascotas as $mascota): ?>
          <option value="<?= $mascota['id_mascota'] ?>" <?= ($cita['id_mascota'] == $mascota['id_mascota']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($mascota['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="id_veterinario" class="form-label">Veterinario:</label>
      <select name="id_veterinario" id="id_veterinario" class="form-select" required>
        <option value="" disabled>Seleccione un Veterinario</option>
        <?php foreach ($lista_veterinarios as $veterinario): ?>
          <option value="<?= $veterinario['id_veterinario'] ?>" <?= ($cita['id_veterinario'] == $veterinario['id_veterinario']) ? 'selected' : '' ?>>
            <?= htmlspecialchars($veterinario['nombre']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="fecha" class="form-label">Fecha de la Cita:</label>
      <input type="datetime-local" name="fecha" id="fecha" class="form-control" value="<?= $cita['fecha'] ?>" required>
    </div>

    <div class="mb-3">
      <label for="motivo" class="form-label">Motivo:</label>
      <textarea name="motivo" id="motivo" class="form-control" rows="3" required><?= htmlspecialchars($cita['motivo']) ?></textarea>
    </div>

    <div class="text-center mt-4">
      <input type="submit" class="btn btn-success" value="Actualizar Cita">
      <a href="tabla.php" class="btn btn-secondary ms-2">Cancelar</a>
    </div>
  </form>
</div>

<script src="../assets/js/bootstrap.bundle.js"></script>
</body>
</html>
