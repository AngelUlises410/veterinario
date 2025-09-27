<?php
include "../conexion/db.php";

// Obtener ID del tratamiento desde la URL
$id_tratamiento = $_GET['id'] ?? null;

if (!$id_tratamiento) {
    die("❌ ID de tratamiento no proporcionado.");
}

// Obtener tratamiento
$query_tratamiento = "SELECT * FROM tratamientos WHERE id_tratamiento = ?";
$stmt = mysqli_prepare($conexion, $query_tratamiento);
mysqli_stmt_bind_param($stmt, 'i', $id_tratamiento);
mysqli_stmt_execute($stmt);
$resultado_tratamiento = mysqli_stmt_get_result($stmt);
$tratamiento = mysqli_fetch_assoc($resultado_tratamiento);

// Obtener citas disponibles
$query_citas = "SELECT citas.id_cita, mascotas.nombre AS nombre_mascota, citas.fecha
                FROM citas
                INNER JOIN mascotas ON citas.id_mascota = mascotas.id_mascota";
$resultado_citas = mysqli_query($conexion, $query_citas);
$lista_citas = mysqli_fetch_all($resultado_citas, MYSQLI_ASSOC);

mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualizar Tratamiento</title>
  <link rel="stylesheet" href="../assets/css/bootstrap.css">
  <link rel="stylesheet" href="../assets/css/mascotas.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Veterinario</a>
    <div class="collapse navbar-collapse" id="navbarText">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item"><a class="nav-link" href="inicio.php">TRATAMIENTO</a></li>
        <li class="nav-item"><a class="nav-link" href="tabla.php">TABLA</a></li>
        <li class="nav-item"><a class="nav-link" href="../menu.php">REGRESAR</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container mt-5">
  <form action="update.php" method="POST">
    <h2 class="text-center mb-4">Actualizar Tratamiento</h2>

    <!-- ID oculto -->
    <input type="hidden" name="id_tratamiento" value="<?= $tratamiento['id_tratamiento'] ?>">

    <div class="mb-3">
      <label for="id_cita" class="form-label">Cita:</label>
      <select name="id_cita" id="id_cita" class="form-select" required>
        <option value="" disabled>Seleccione una cita</option>
        <?php foreach ($lista_citas as $cita): ?>
          <option value="<?= $cita['id_cita'] ?>" <?= ($cita['id_cita'] == $tratamiento['id_cita']) ? 'selected' : '' ?>>
            <?= "ID: {$cita['id_cita']} - Mascota: {$cita['nombre_mascota']} - Fecha: " . date('d/m/Y H:i', strtotime($cita['fecha'])) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="mb-3">
      <label for="descripcion" class="form-label">Descripción:</label>
      <textarea class="form-control" name="descripcion" id="descripcion" rows="3" required><?= htmlspecialchars($tratamiento['descripcion']) ?></textarea>
    </div>

    <div class="mb-3">
      <label for="medicamentos" class="form-label">Medicamentos:</label>
      <input class="form-control" type="text" name="medicamentos" id="medicamentos" value="<?= htmlspecialchars($tratamiento['medicamentos']) ?>" required />
    </div>

    <div class="mb-3">
      <label for="costo" class="form-label">Costo:</label>
      <input class="form-control" type="number" step="0.01" name="costo" id="costo" value="<?= $tratamiento['costo'] ?>" required />
    </div>

    <div class="col-12 text-center mt-4">
      <input type="submit" class="btn btn-primary" value="Actualizar Tratamiento">
      <a href="tabla.php" class="btn btn-secondary ms-2">Cancelar</a>
    </div>
  </form>
</div>

<script src="../assets/js/bootstrap.bundle.js"></script>
</body>
</html>
