<?php
include "../conexion/db.php";

// Consulta mejorada para obtener información de la cita y la mascota
$query = "
    SELECT 
        t.id_tratamiento,
        t.id_cita,
        t.descripcion,
        t.medicamentos,
        t.costo,
        c.fecha,
        m.nombre AS nombre_mascota
    FROM tratamientos t
    INNER JOIN citas c ON t.id_cita = c.id_cita
    INNER JOIN mascotas m ON c.id_mascota = m.id_mascota
";

$resultado = mysqli_query($conexion, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../assets/css/bootstrap.css" />
  <link rel="stylesheet" href="../assets/css/mascotas.css" />
  <title>Tratamientos</title>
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
  <h1 class="text-center mb-4">Tabla de Tratamientos</h1>

  <div class="table-responsive">
    <table class="table table-light table-bordered border-dark">
      <thead class="table-dark text-center">
        <tr>
          <th>ID Tratamiento</th>
          <th>ID Cita</th>
          <th>Mascota</th>
          <th>Fecha de Cita</th>
          <th>Descripción</th>
          <th>Medicamentos</th>
          <th>Costo</th>
          <th>Editar</th>
          <th>Eliminar</th>
        </tr>
      </thead>
      <tbody class="text-center align-middle">
        <?php $i = 1; ?>
        <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
        <tr>
          <td><?= $fila['id_tratamiento'] ?></td>
          <td><?= $fila['id_cita'] ?></td>
          <td><?= htmlspecialchars($fila['nombre_mascota']) ?></td>
          <td><?= date("d/m/Y H:i", strtotime($fila['fecha'])) ?></td>
          <td><?= htmlspecialchars($fila['descripcion']) ?></td>
          <td><?= htmlspecialchars($fila['medicamentos']) ?></td>
          <td>$<?= number_format($fila['costo'], 2) ?></td>
          <td><a class="btn btn-warning" href="actualizar.php?id=<?= $fila['id_tratamiento'] ?>">Modificar</a></td>
          <td><a class="btn btn-danger" href="eliminar.php?id=<?= $fila['id_tratamiento'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este tratamiento?')">Eliminar</a></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<script src="../assets/js/bootstrap.bundle.js"></script>
</body>
</html>
