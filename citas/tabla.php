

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


 <div class="container">
  <h1 class="text-center">Tabla de Citas</h1>

  <div class="table-responsive">
    <table class="table table-light table-bordered border-dark mx-auto" style="max-width: 1200px;">
      <thead class="table-dark text-center">
        <tr>
          <th>ID</th>
          <th>ID_MASCOTA</th>
          <th>ID_VETERINARIO</th>
          <th>Fecha</th>
          <th>MOTIVO</th>
          <th>Editar</th>
          <th>Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        include "../conexion/db.php";
        $query = "SELECT * FROM citas";
        $resultado = mysqli_query($conexion, $query);
        while ($fila = mysqli_fetch_assoc($resultado)) {
        ?>
          <tr class="text-center align-middle">
            <th scope="row"><?php echo $i++; ?></th>
            <td><?php echo $fila['id_mascota']; ?></td>
            <td><?php echo $fila['id_veterinario']; ?></td>
            <td><?php echo $fila['fecha']; ?></td>
            <td><?php echo $fila['motivo']; ?></td>
       
            <td>
              <a class="btn btn-warning btn-sm" href="actualizar.php?id=<?php echo $fila['id_cita']; ?>">Modificar</a>
            </td>
            <td>
              <a class="btn btn-danger btn-sm" href="eliminar.php?id=<?php echo $fila['id_cita']; ?>" onclick="return confirm('¿Estás seguro de eliminar este empleado?');">Eliminar</a>
            </td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</div>













































<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->
</body>
</html>