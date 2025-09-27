<?php
include "../conexion/db.php";

if (!$conexion) {
    die("Conexión fallida: " . mysqli_connect_error());
}

$query_clientes = "SELECT id_cliente, nombre, apellido_primero, apellido_segundo FROM clientes";
$resultado_clientes = mysqli_query($conexion, $query_clientes);

if (!$resultado_clientes) {
    die("Error al obtener clientes: " . mysqli_error($conexion));
}

$lista_clientes = mysqli_fetch_all($resultado_clientes, MYSQLI_ASSOC);
mysqli_close($conexion);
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
    <h2 class="text-center mb-4">Registrar Mascota</h2>
    <form action="insertar.php" method="POST" enctype="multipart/form-data" class="row g-3">

        <div class="col-md-6">
            <label for="nombre" class="form-label">Nombre de la mascota</label>
            <input type="text" class="form-control" name="nombre" id="nombre" required>
        </div>

        <div class="col-md-6">
            <label for="especie" class="form-label">Especie</label>
            <select class="form-select" name="especie" id="especie" required>
                <option value="">--Seleccione--</option>
                <option value="Perro">Perro</option>
                <option value="Gato">Gato</option>
                <option value="Ave">Ave</option>
                <option value="Paloma">Paloma</option>
                <option value="Cuyo">Cuyo</option>
                <option value="Raton">Ratón</option>
                <option value="Perico">Perico</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="raza" class="form-label">Raza</label>
            <input type="text" class="form-control" name="raza" id="raza" required>
        </div>

        <div class="col-md-6">
            <label for="edad" class="form-label">Edad</label>
            <input type="text" class="form-control" name="edad" id="edad" min="0" required>
        </div>

        <div class="col-md-6">
            <label for="foto" class="form-label">Foto de la mascota</label>
            <input type="file" class="form-control" name="foto" id="foto" accept="image/*" required>
        </div>

        <div class="col-md-6">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
            <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" required>
        </div>

        <div class="col-md-6">
            <label for="sexo" class="form-label">Sexo</label>
            <select class="form-select" name="sexo" id="sexo" required>
                <option value="">--Seleccione--</option>
                <option value="Macho">Macho</option>
                <option value="Hembra">Hembra</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="id_cliente" class="form-label">Dueño (Cliente)</label>
            <select name="id_cliente" id="id_cliente" class="form-select" required>
                <option value="" disabled selected>Seleccione un Cliente</option>
                <?php
                if (!empty($lista_clientes)) {
                    foreach ($lista_clientes as $cliente) {
                        $nombreCompleto = $cliente['nombre'] . ' ' . $cliente['apellido_primero'] . ' ' . $cliente['apellido_segundo'];
                        echo "<option value='{$cliente['id_cliente']}'>$nombreCompleto</option>";
                    }
                } else {
                    echo "<option value='' disabled>Error al cargar los clientes</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-success">Registrar Mascota</button>
        </div>
    </form>
</div>

<script src="../assets/js/bootstrap.bundle.js"></script>
</body>
</html>
