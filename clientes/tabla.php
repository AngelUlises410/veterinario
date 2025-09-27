
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes</title>
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
    <link rel="stylesheet" href="../assets/css/mascotas.css">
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
          <a class="nav-link" href="inicio.php">CLIENTES</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="tabla.php">TABLA</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../menu.php">REGRESAR</a>
        </li>
      </ul>
      <span class="navbar-text">
        "Todos los derechos reservados"
      </span>
    </div>
  </div>
</nav>





<div class="container mt-4">
  <h1 class="text-center">Tabla de Clientes</h1>

  <div class="table-responsive">
  <table class="table table-light table-bordered border-dark">
    <thead class="table-dark">
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Nombre</th>
        <th scope="col">Apellido Paterno</th>
        <th scope="col">Apellido Materno</th>
        <th scope="col">Dirección</th>
        <th scope="col">Teléfono</th>
        <th scope="col">Email</th>
        <th scope="col">Editar</th>
        <th scope="col">Eliminar</th>
      </tr>
    </thead>
    <tbody>
      <?php
       $i = 1;
      include "../conexion/db.php";
      $peticion = "SELECT * FROM clientes";
      $resultado = mysqli_query($conexion, $peticion);
      while ($fila = mysqli_fetch_array($resultado)) {
      ?>
        <tr class="text-center align-middle">
          <th scope="row"><?php echo $i++; ?></th>
          <td><?php echo $fila['nombre'] ?></td>
          <td><?php echo $fila['apellido_primero'] ?></td>
          <td><?php echo $fila['apellido_segundo'] ?></td>
          <td><?php echo $fila['direccion'] ?></td>
          <td><?php echo $fila['telefono'] ?></td>
          <td><?php echo $fila['email'] ?></td>
        <td><a class="btn btn-warning" name="id_cliente" href="actualizar.php?id=<?php echo $fila['id_cliente']; ?>">Modificar</a></td>
        <td><a class="btn btn-danger" name="id_cliente" href="eliminar.php?id=<?php echo $fila['id_cliente']; ?>">Eliminar</a></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>
</div>
</div>

<!--este codigo que viene es para la direccion del pdf para poder descargarlo -->
<div class="reporte">
  <center>
<a target="_blank" href="reporte.php" class="btn btn-primary"><b>Imprimir PDF</b></a>
      </center>
</div>


<!-- Bootstrap JS -->
<script src="../assets/js/bootstrap.bundle.js"></script>
<!-- <script src="../assets/js/funciones.js"></script> -->
</body>
</html>
