
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="./assets/css/bootstrap.css">
      <link rel="stylesheet" href="./assets/css/master.css">
    <title>Menu</title>
     <style>
    .fecha-hora {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: #f8f9fa;
      border: 2px solid #dee2e6;
      border-radius: 8px;
      padding: 15px 20px;
      max-width: 450px;
      margin: 30px auto;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      font-size: 18px;
      color: #333;
    }

    .fecha-hora strong {
      color: #007bff;
    }
  </style>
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
          <a class="nav-link active" aria-current="page" href="./empleados/inicio.php">Empleados</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="./clientes/inicio.php">CLIENTES</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="./mascotas/inicio.php">MASCOTAS</a>
        </li>
      
        <li class="nav-item">
          <a class="nav-link" href="./tratamiento/inicio.php">TRATAMIENTOS</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="./citas/inicio.php">CITAS</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="./veterinarios/inicio.php">VETERINARIOS</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="./tablas/inicio.php">TABLAS DE INFORMACIÓN</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="./cerrar.php">CERRAR PAGINA</a>
        </li>
    </ul>
      <span class="navbar-text">
        "Todos los derecho reservados" 
      </span>
    </div>
  </div>
</nav>


<div class="container">

<div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="./assets/images/animales.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
    </div>
     </div>

    <div class="carousel-item">
      <img src="./assets/images/imagen1.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
    </div>
      </div>

    <div class="carousel-item">
      <img src="./assets/images/imagen2.jpg" class="d-block w-100" alt="...">
      <div class="carousel-caption d-none d-md-block">
    </div>
  </div>
</div>



  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

</div>




<div class="container">
<hr>
</div>

<section>

<h1 class="text-center mb-4">Información para tu mascota</h1>
<div class="container">
  <div style="display: flex; flex-wrap: wrap; gap: 1%; justify-content: space-between;">
    <div class="card" style="flex: 0 0 calc(25% - 1%); box-sizing: border-box;">
      <img src="assets/images/catedral.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <p class="card-text">La Catedral Metropolitana de CDMX es un ícono histórico y religioso, destacada por su arquitectura colonial y gran valor cultural.</p>
      </div>
    </div>

    <div class="card" style="flex: 0 0 calc(25% - 1%); box-sizing: border-box;">
      <img src="assets/images/Metrobus.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <p class="card-text">El Ángel de la Independencia simboliza la libertad mexicana y conmemora la independencia del país.</p>
      </div>
    </div>

    <div class="card" style="flex: 0 0 calc(25% - 1%); box-sizing: border-box;">
      <img src="assets/images/bellas.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <p class="card-text">Palacio de Bellas Artes es un ícono cultural de CDMX, famoso por su arquitectura y espectáculos artísticos.</p>
      </div>
    </div>

    <div class="card" style="flex: 0 0 calc(25% - 1%); box-sizing: border-box;">
      <img src="assets/images/reforma.jpg" class="card-img-top" alt="...">
      <div class="card-body">
        <p class="card-text">Reforma es una importante avenida de CDMX, conocida por monumentos, historia y modernidad urbana.</p>
      </div>
    </div>
  </div>
</div>



<br>
<div class="container">
<div class="row">
  <div class="col-sm-6 mb-3 mb-sm-0">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Videos de Salud canina</h5>
        <p class="card-text">La salud del canino depende de buena alimentación, vacunas, ejercicio, higiene dental y visitas veterinarias regulares.</p>
        <a href="https://www.youtube.com/watch?v=lJVGOUNc2b0&list=RDlJVGOUNc2b0&start_radio=1" class="btn btn-primary">ir alguna pagina</a>
      </div>
    </div>
  </div>
  <div class="col-sm-6">
    <div class="card">
      <div class="card-body">
        <h5 class="card-title">Videos de Alimentacion canina</h5>
        <p class="card-text">La salud canina requiere vacunas, desparasitación, nutrición, ejercicio, control veterinario, higiene dental y mucho cuidado diario.</p>
        <a href="#" class="btn btn-primary">ir alguna pagina</a>
      </div>
    </div>
  </div>
</div>
</div>
<br>
</section>

<div class="container">
<hr>
</div>









<section>
<div class="container">
<?php
date_default_timezone_set('America/Mexico_City');

$formatter = new IntlDateFormatter(
    'es_MX', 
    IntlDateFormatter::FULL, 
    IntlDateFormatter::SHORT,
    'America/Mexico_City',
    IntlDateFormatter::GREGORIAN,
    "EEEE, d 'de' MMMM 'de' yyyy - hh:mm a"
);

echo $formatter->format(new DateTime());
?>
</div>

  <div class="fecha-hora">
    <?php
      date_default_timezone_set('America/Mexico_City');

      $formatter = new IntlDateFormatter(
          'es_MX',
          IntlDateFormatter::FULL,
          IntlDateFormatter::SHORT,
          'America/Mexico_City',
          IntlDateFormatter::GREGORIAN,
          "EEEE, d 'de' MMMM 'de' yyyy - hh:mm a"
      );

      echo "<strong>Fecha y hora actual:</strong><br>";
      echo $formatter->format(new DateTime());
    ?>
  </div>

    

</section>


<div class="container">
<hr>
</div>











<script src="./assets/js/bootstrap.bundle.js"></script>
<script src="./assets/js/funciones.js"></script>

</body>
</html>