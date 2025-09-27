<?php
include('../conexion/db.php');

// Validar ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "ID de mascota no especificado o inválido.";
    exit;
}

$id = intval($_GET['id']);

// Obtener datos de la mascota
$query_mascota = "SELECT * FROM mascotas WHERE id_mascota = $id";
$resultado_mascota = mysqli_query($conexion, $query_mascota);
if (!$resultado_mascota || mysqli_num_rows($resultado_mascota) === 0) {
    echo "Mascota no encontrada.";
    exit;
}
$mascota = mysqli_fetch_assoc($resultado_mascota);

// Obtener lista de clientes
$query_clientes = "SELECT id_cliente, nombre, apellido_primero, apellido_segundo FROM clientes";
$resultado_clientes = mysqli_query($conexion, $query_clientes);
$lista_clientes = mysqli_fetch_all($resultado_clientes, MYSQLI_ASSOC);
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Mascota</title>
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
        <li class="nav-item"><a class="nav-link" href="inicio.php">MASCOTAS</a></li>
        <li class="nav-item"><a class="nav-link" href="tabla.php">TABLA</a></li>
       
        <li class="nav-item">
          <a class="nav-link" href="../menu.php">REGRESAR</a>
        </li>
      </ul>
      <span class="navbar-text">"Todos los derechos reservados"</span>
    </div>
  </div>
</nav>
<div class="container mt-5">
  <h2 class="text-center mb-4">Actualizar Mascota</h2>

  <form action="update.php" method="POST" enctype="multipart/form-data" class="row g-3">
    <!-- ID oculto -->
    <input type="hidden" name="id_mascota" value="<?= $mascota['id_mascota'] ?>">

    <div class="col-md-6">
      <label for="nombre" class="form-label">Nombre de la mascota</label>
      <input type="text" class="form-control" name="nombre" id="nombre" value="<?= htmlspecialchars($mascota['nombre']) ?>" required>
    </div>

    <div class="col-md-6">
      <label for="especie" class="form-label">Especie</label>
      <select class="form-select" name="especie" id="especie" required>
        <option value="">--Seleccione--</option>
        <?php
        $especies = ["Perro", "Gato", "Ave", "Paloma", "Cuyo", "Raton", "Perico"];
        foreach ($especies as $especie) {
          $selected = ($mascota['especie'] === $especie) ? 'selected' : '';
          echo "<option value='$especie' $selected>$especie</option>";
        }
        ?>
      </select>
    </div>

    <div class="col-md-6">
      <label for="raza" class="form-label">Raza</label>
      <input type="text" class="form-control" name="raza" id="raza" value="<?= htmlspecialchars($mascota['raza']) ?>" required>
    </div>

    <div class="col-md-6">
      <label for="edad" class="form-label">Edad</label>
      <input type="text" class="form-control" name="edad" id="edad" value="<?= htmlspecialchars($mascota['edad']) ?>" min="0" required>
    </div>

    <div class="col-md-6">
      <label for="foto" class="form-label">Foto actual</label><br>
      <?php if (!empty($mascota['foto'])): ?>
        <img src="uploads/<?= htmlspecialchars($mascota['foto']) ?>" width="100" class="mb-2">
      <?php else: ?>
        <p>No hay foto</p>
      <?php endif; ?>
      <input type="file" class="form-control mt-2" name="foto" id="foto" accept="image/*">
    </div>

    <div class="col-md-6">
      <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
      <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" value="<?= $mascota['fecha_nacimiento'] ?>" required>
    </div>

    <div class="col-md-6">
      <label for="sexo" class="form-label">Sexo</label>
      <select class="form-select" name="sexo" id="sexo" required>
        <option value="">--Seleccione--</option>
        <option value="Macho" <?= $mascota['sexo'] === 'Macho' ? 'selected' : '' ?>>Macho</option>
        <option value="Hembra" <?= $mascota['sexo'] === 'Hembra' ? 'selected' : '' ?>>Hembra</option>
      </select>
    </div>

    <div class="col-md-6">
      <label for="id_cliente" class="form-label">Dueño (Cliente)</label>
      <select name="id_cliente" id="id_cliente" class="form-select" required>
        <option value="">Seleccione un Cliente</option>
        <?php foreach ($lista_clientes as $cliente): 
          $nombreCompleto = $cliente['nombre'] . ' ' . $cliente['apellido_primero'] . ' ' . $cliente['apellido_segundo'];
          $selected = ($mascota['id_cliente'] == $cliente['id_cliente']) ? 'selected' : '';
          ?>
          <option value="<?= $cliente['id_cliente'] ?>" <?= $selected ?>><?= htmlspecialchars($nombreCompleto) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="col-12 text-center mt-4">
      <button type="submit" class="btn btn-primary">Actualizar Mascota</button>
       <a href="tabla.php" class="btn btn-secondary">Cancelar</a>
    </div>
  </form>
</div>

<script src="../assets/js/bootstrap.bundle.js"></script>
</body>
</html>
