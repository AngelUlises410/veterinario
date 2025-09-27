<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tabla de Mascotas</title>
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


<div class="container">
  <center>
  <h1 class="text-center">Tabla de mascotas</h1>

  <div class="table-responsive">
  <table class="table table-light table-bordered border-dark">
    <thead class="table-dark">
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Nombre</th>
        <th scope="col">Especie</th>
        <th scope="col">Raza</th>
        <th scope="col">Edad</th>
        <th scope="col">Foto</th>
        <th scope="col">Fecha de nacimiento</th>
        <th scope="col">Sexo</th>
        <th scope="col">ID_CLIENTE</th>
        <th scope="col">Editar</th>
        <th scope="col">Eliminar</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      include "../conexion/db.php";
      $query = "SELECT * FROM mascotas";
      $resultado = mysqli_query($conexion, $query);
      while ($fila = mysqli_fetch_assoc($resultado)) {
      ?>
        <tr class="text-center align-middle">
          <th scope="row"><?php echo $i++; ?></th>
          <td><?php echo htmlspecialchars($fila['nombre']); ?></td>
          <td><?php echo $fila['especie']; ?></td>
          <td><?php echo $fila['raza']; ?></td>
          <td><?php echo htmlspecialchars($fila['edad']); ?></td>
          <td>
            <?php if (!empty($fila['foto'])): ?>
              <img src="uploads/<?php echo $fila['foto']; ?>" width="130" height="130" style="object-fit: cover;">
            <?php else: ?>
              Sin foto
            <?php endif; ?>
          </td>

          <td><?php echo $fila['fecha_nacimiento']; ?></td>
          <td><?php echo $fila['sexo']; ?></td>
          <td><?php echo $fila['id_cliente'] ?? 'N/A'; ?></td>
         
          <td><a class="btn btn-warning" href="actualizar.php?id=<?php echo $fila['id_mascota']; ?>">Modificar</a></td>
          <td><a class="btn btn-danger" href="eliminar.php?id=<?php echo $fila['id_mascota']; ?>" onclick="return confirm('¿Estás seguro de eliminar este empleado?');">Eliminar</a></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</div>
</div>












































<script src="../assets/js/bootstrap.bundle.js"></script>
</body>
</html>