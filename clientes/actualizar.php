                          
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="../assets/css/bootstrap.css">
     <link rel="stylesheet" href="../assets/css/mascotas.css">
    <title>clientes</title>
    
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
        "Todos los derecho reservados" 
      </span>
    </div>
  </div>
</nav>



                <?php
                include "../conexion/db.php";
                $id=$_GET['id'];
                $peticion = "SELECT * FROM clientes WHERE id_cliente= $id"; 
                $resultado = mysqli_query($conexion, $peticion);
                while ($fila = mysqli_fetch_array($resultado)) {
                ?>  


 <div class="container">
  <center>
  <form action="update.php" method="POST">
    <h2>Actualizar Cliente </h2>
    <input type="text" name="id_cliente" value="<?php echo $fila['id_cliente']; ?>"hidden>

    <label for="nombre">Nombre:</label>
    <input class="form-control" type="text" name="nombre" id="nombre" style="width:300px;height:35px"  value="<?php echo $fila['nombre']; ?>" required />

    <label for="apellido_primero">Primer Apellido:</label>
    <input class="form-control" type="text" name="apellido_primero" id="apellido_primero" style="width:300px;height:35px"  value="<?php echo $fila['apellido_primero']; ?>" required />

    <label for="apellido_segundo">Segundo Apellido:</label>
    <input class="form-control" type="text" name="apellido_segundo" id="apellido_segundo" style="width:300px;height:35px"  value="<?php echo $fila['apellido_segundo']; ?>" required />
    
    <label for="direccion">Dirección:</label>
    <input class="form-control" type="text" name="direccion" id="direccion" style="width:300px;height:35px"  value="<?php echo $fila['direccion']; ?>" required />
    <br>
    <label for="telefono">Teléfono:</label>
    <input class="form-control" type="tel" name="telefono" id="telefono" style="width:300px;height:35px"  value="<?php echo $fila['telefono']; ?>" required pattern="[0-9]{10}" placeholder="Ej. 5512345678" />
    <br>
    <label for="email">Email:</label>
    <input class="form-control" type="email" name="email" id="email" style="width:300px;height:35px" value="<?php echo $fila['email']; ?>" required />
    <br>
      <button class="btn btn-primary" type="submit" value="Actualizar">Actualizar</button>
       <a href="tabla.php" class="btn btn-secondary">Cancelar</a>
  </form>
<?php } ?>

   </center>
</div>        

<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->
</body>
</html>

