
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="../assets/css/bootstrap.css">
     <link rel="stylesheet" href="../assets/css/mascotas.css">
    <title>Empleados</title>
    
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
          <a class="nav-link active" aria-current="page" href="inicio.php">Empleados</a>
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
  <h1 class="text-center">Tabla de Empleados</h1>

  <div class="table-responsive">
    <table class="table table-light table-bordered border-dark mx-auto" style="max-width: 1200px;">
      <thead class="table-dark text-center">
        <tr>
          <th>ID</th>
          <th>Nombre completo</th>
          <th>Edad</th>
          <th>Fecha de nacimiento</th>
          <th>Dirección</th>
          <th>CURP</th>
          <th>Nivel de estudios</th>
          <th>Fecha de ingreso</th>
          <th>Fecha de salida</th>
          <th>Estado civil</th>
          <th>Nacionalidad</th>
          <th>Foto</th>
          <th>Editar</th>
          <th>Eliminar</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $i = 1;
        include "../conexion/db.php";
        $query = "SELECT * FROM empleado";
        $resultado = mysqli_query($conexion, $query);
        while ($fila = mysqli_fetch_assoc($resultado)) {
        ?>
          <tr class="text-center align-middle">
            <th scope="row"><?php echo $i++; ?></th>
            <td><?php echo htmlspecialchars($fila['nombre_completo']); ?></td>
            <td><?php echo $fila['edad']; ?></td>
            <td><?php echo $fila['fecha_nacimiento']; ?></td>
            <td><?php echo htmlspecialchars($fila['direccion']); ?></td>
            <td><?php echo $fila['curp']; ?></td>
            <td><?php echo $fila['nivel_estudios']; ?></td>
            <td><?php echo $fila['fecha_ingreso']; ?></td>
            <td><?php echo $fila['fecha_salida'] ?? 'N/A'; ?></td>
            <td><?php echo $fila['estado_civil']; ?></td>
            <td><?php echo $fila['nacionalidad']; ?></td>
            <td>
              <?php if (!empty($fila['foto'])): ?>
                <img src="uploads/<?php echo $fila['foto']; ?>" width="100" height="100" style="object-fit: cover; border-radius: 5px;">
              <?php else: ?>
                Sin foto
              <?php endif; ?>
            </td>
            <td>
              <a class="btn btn-warning btn-sm" href="actualizar.php?id=<?php echo $fila['id_empleado']; ?>">Modificar</a>
            </td>
            <td>
              <a class="btn btn-danger btn-sm" href="eliminar.php?id=<?php echo $fila['id_empleado']; ?>" onclick="return confirm('¿Estás seguro de eliminar este empleado?');">Eliminar</a>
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