<?php
include('../conexion/db.php');

// Verificar que venga el ID por GET
if (!isset($_GET['id'])) {
    echo "ID de veterinario no especificado.";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM veterinarios WHERE id_veterinario = $id";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado || mysqli_num_rows($resultado) === 0) {
    echo "Veterinario no encontrado.";
    exit;
}

$veterinario = mysqli_fetch_assoc($resultado);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Veterinario</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/mascotas.css">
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
        <li class="nav-item"><a class="nav-link active" href="#">Empleados</a></li>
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
    <h2 class="text-center mb-4">Actualizar Veterinario</h2>

    <!-- Campo oculto con el ID -->
    <input type="hidden" name="id_veterinario" value="<?= $veterinario['id_veterinario'] ?>">

    <label for="nombre">Nombre:</label>
    <input class="form-control" type="text" name="nombre" id="nombre" required
           value="<?= htmlspecialchars($veterinario['nombre']) ?>">

    <label for="especialidad">Especialidad:</label>
    <input class="form-control" type="text" name="especialidad" id="especialidad" required
           value="<?= htmlspecialchars($veterinario['especialidad']) ?>">

    <label for="telefono">Teléfono:</label>
    <input class="form-control" type="tel" name="telefono" id="telefono" pattern="[0-9]{10}" required
           value="<?= htmlspecialchars($veterinario['telefono']) ?>">

    <label for="email">Email:</label>
    <input class="form-control" type="email" name="email" id="email" required
           value="<?= htmlspecialchars($veterinario['email']) ?>">

    <div class="col-12 text-center mt-4">
      <input type="submit" class="btn btn-success" value="Actualizar Veterinario">
      <a href="tabla.php" class="btn btn-secondary ms-2">Cancelar</a>
    </div>
  </form>
</div>

<script src="../assets/js/bootstrap.bundle.js"></script>
</body>
</html>
