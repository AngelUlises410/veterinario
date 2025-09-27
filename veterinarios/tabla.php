
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="../assets/css/bootstrap.css">
     <link rel="stylesheet" href="../assets/css/mascotas.css">
    <title>veterinarios</title>
    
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






<div class="container">
  <center>
  <h1 class="text-center">Tabla de veterinarios</h1>

  <div class="table-responsive">
  <table class="table table-light table-bordered border-dark">
    <thead class="table-dark">
      <tr>
        <th scope="col">ID</th>
        <th scope="col">Nombre</th>
        <th scope="col">Especialidad</th>
        <th scope="col">Telefono</th>
        <th scope="col">Email</th>
        <th scope="col">Editar</th>
        <th scope="col">Eliminar</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $i = 1;
      include "../conexion/db.php";
      $query = "SELECT * FROM veterinarios";
      $resultado = mysqli_query($conexion, $query);
      while ($fila = mysqli_fetch_assoc($resultado)) {
      ?>
        <tr class="text-center align-middle">
          <th scope="row"><?php echo $i++; ?></th>
          <td><?php echo $fila['nombre']; ?></td>
          <td><?php echo $fila['especialidad']; ?></td>
          <td><?php echo $fila['telefono']; ?></td>
          <td><?php echo $fila['email']; ?></td>
          
         
          <td><a class="btn btn-warning" href="actualizar.php?id=<?php echo $fila['id_veterinario']; ?>">Modificar</a></td>
          <td><a class="btn btn-danger" href="eliminar.php?id=<?php echo $fila['id_veterinario']; ?>" onclick="return confirm('¿Estás seguro de eliminar este empleado?');">Eliminar</a></td>
        </tr>
      <?php } ?>
    </tbody>
  </table>

      </div>















































<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->

</body>
</html>
