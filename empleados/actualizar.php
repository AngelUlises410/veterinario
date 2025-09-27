<?php
include('../conexion/db.php');

// Verificar que venga el ID por GET
if (!isset($_GET['id'])) {
    echo "ID de empleado no especificado.";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM empleado WHERE id_empleado = $id";
$resultado = mysqli_query($conexion, $sql);

if (!$resultado || mysqli_num_rows($resultado) === 0) {
    echo "Empleado no encontrado.";
    exit;
}

$empleado = mysqli_fetch_assoc($resultado);
?>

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



<div class="container mt-4">
    <h2 class="mb-4 text-center">Actualizar Empleado</h2>

    <form action="update.php" method="POST" enctype="multipart/form-data" class="row g-3">
        <!-- Enviar ID oculto -->
        <input type="hidden" name="id_empleado" value="<?php echo $empleado['id_empleado']; ?>">
        <input type="hidden" name="foto_actual" value="<?php echo $empleado['foto']; ?>">

        <div class="col-md-6">
            <label for="nombre_completo" class="form-label">Nombre Completo</label>
            <input type="text" class="form-control" name="nombre_completo" id="nombre_completo" value="<?php echo $empleado['nombre_completo']; ?>" required>
        </div>

        <div class="col-md-4">
            <label for="edad" class="form-label">Edad</label>
            <input type="number" class="form-control" name="edad" id="edad" value="<?php echo $empleado['edad']; ?>" required>
        </div>

        <div class="col-md-4">
            <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
            <input type="date" class="form-control" name="fecha_nacimiento" id="fecha_nacimiento" value="<?php echo $empleado['fecha_nacimiento']; ?>" required>
        </div>

        <div class="col-md-4">
            <label for="estado_civil" class="form-label">Estado Civil</label>
            <select name="estado_civil" id="estado_civil" class="form-select" required>
                <option value="">Seleccione</option>
                <?php
                $estados = ['Soltero(a)', 'Casado(a)', 'Divorciado(a)', 'Viudo(a)'];
                foreach ($estados as $estado) {
                    $selected = ($empleado['estado_civil'] === $estado) ? 'selected' : '';
                    echo "<option value='$estado' $selected>$estado</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="direccion" class="form-label">Dirección</label>
            <textarea name="direccion" id="direccion" class="form-control" rows="2" required><?php echo $empleado['direccion']; ?></textarea>
        </div>

        <div class="col-md-6">
            <label for="curp" class="form-label">CURP</label>
            <input type="text" class="form-control" name="curp" id="curp" maxlength="18" value="<?php echo $empleado['curp']; ?>" required>
        </div>

        <div class="col-md-6">
            <label for="nivel_estudios" class="form-label">Nivel de Estudios</label>
            <select name="nivel_estudios" id="nivel_estudios" class="form-select" required>
                <option value="">Seleccione</option>
                <?php
                $niveles = ['Primaria', 'Secundaria', 'Preparatoria', 'Universidad', 'Posgrado'];
                foreach ($niveles as $nivel) {
                    $selected = ($empleado['nivel_estudios'] === $nivel) ? 'selected' : '';
                    echo "<option value='$nivel' $selected>$nivel</option>";
                }
                ?>
            </select>
        </div>

        <div class="col-md-6">
            <label for="nacionalidad" class="form-label">Nacionalidad</label>
            <input type="text" class="form-control" name="nacionalidad" id="nacionalidad" value="<?php echo $empleado['nacionalidad']; ?>" required>
        </div>

        <div class="col-md-6">
            <label for="fecha_ingreso" class="form-label">Fecha de Ingreso</label>
            <input type="date" class="form-control" name="fecha_ingreso" id="fecha_ingreso" value="<?php echo $empleado['fecha_ingreso']; ?>" required>
        </div>

        <div class="col-md-6">
            <label for="fecha_salida" class="form-label">Fecha de Salida</label>
            <input type="date" class="form-control" name="fecha_salida" id="fecha_salida" value="<?php echo $empleado['fecha_salida']; ?>">
        </div>

        <div class="col-md-6">
            <label for="foto" class="form-label">Foto</label><br>
            <?php if ($empleado['foto']) : ?>
                <img src="uploads/<?php echo $empleado['foto']; ?>" alt="Foto actual" width="80" class="mb-2"><br>
            <?php endif; ?>
            <input type="file" class="form-control" name="foto" id="foto" accept="image/*">
        </div>

        <div class="col-12 text-center mt-4">
            <button type="submit" class="btn btn-success">Actualizar</button>
            <a href="tabla.php" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div>




<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->
</body>
</html>
