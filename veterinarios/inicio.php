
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

<form action="insertar.php" method="POST">
    <h2 class="text-center mb-4">Registrar Veterinario</h2>

    <label for="nombre">Nombre:</label>
    <input class="form-control" type="text" name="nombre" id="nombre" required />

    <label for="especialidad">Especialidad:</label>
    <input class="form-control" type="text" name="especialidad" placeholder="Area laboral" id="especialidad" required />

    <label for="telefono">Teléfono:</label>
    <input class="form-control" type="tel" name="telefono" id="telefono" pattern="[0-9]{10}" placeholder="Ej. 5512345678" required />

    <label for="email">Email:</label>
    <input class="form-control" type="email" name="email" placeholder="Correo electronico" id="email" required />
    <br>

     <div class="col-12 text-center mt-4">
    <input type="submit" class="btn btn-success" value="Registrar Veterinario" />
     </div>
  </form>


</div>



<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->

</body>
</html>



