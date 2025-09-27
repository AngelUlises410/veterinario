<?php
include "../conexion/db.php";

// Consulta que une toda la información relevante
$query = "
    SELECT 
        clientes.nombre AS nombre_cliente,
        clientes.apellido_primero,
        clientes.apellido_segundo,
        
        mascotas.nombre AS nombre_mascota,
        mascotas.raza,
        mascotas.especie,
        mascotas.sexo,
        
        citas.id_cita,
        citas.fecha AS fecha_cita,
        citas.motivo,
        
        veterinarios.nombre AS nombre_veterinario,
        veterinarios.especialidad,
        
        tratamientos.id_tratamiento,
        tratamientos.descripcion,
        tratamientos.medicamentos,
        tratamientos.costo

    FROM clientes 
    LEFT JOIN mascotas ON mascotas.id_cliente = clientes.id_cliente
    LEFT JOIN citas ON citas.id_mascota = mascotas.id_mascota
    LEFT JOIN veterinarios ON citas.id_veterinario = veterinarios.id_veterinario
    LEFT JOIN tratamientos ON tratamientos.id_cita = citas.id_cita
";

$resultado = mysqli_query($conexion, $query);
?>



<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Historial Completo</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/bootstrap.css">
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
        
         <li class="nav-item"><a class="nav-link" href="inicio.php">DATOS COMPLETOS</a></li>
        <li class="nav-item"><a class="nav-link" href="tabla.php">TABLA</a></li>
       
        <li class="nav-item">
          <a class="nav-link" href="../menu.php">REGRESAR</a>
        </li>
      </ul>
      <span class="navbar-text">"Todos los derechos reservados"</span>
    </div>
  </div>
</nav>




<h5 class="text-center mb-4">Ingrese el Nombre para Buscar</h5>
          <div class="container">
          <input  class="form-control" type="text" id="searchInput" placeholder="Buscar dato...">
          </div>

<div class="container mt-4">
    <h2 class="text-center mb-4">Historial Completo de Tratamientos</h2>
    <div class="table-responsive">
        <table class="table table-bordered table-hover align-middle  table-sm">
            <thead class="table-dark text-center">
                <tr>
                    <th>Cliente</th>
                    <th>Mascota</th>
                    <th>Raza</th>
                    <th>Especie</th>
                    <th>Sexo</th>
                    <th>ID Cita</th>
                    <th>Fecha Cita</th>
                    <th>Motivo</th>
                    <th>Veterinario</th>
                    <th>Especialidad</th>
                    <th>Descripción</th>
                    <th>Medicamentos</th>
                    <th>Costo</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                <?php while ($fila = mysqli_fetch_assoc($resultado)): ?>
                    <tr class="text-center">
                        <td><?= htmlspecialchars($fila['nombre_cliente'] . ' ' . $fila['apellido_primero'] . ' ' . $fila['apellido_segundo']) ?></td>
                        <td><?= htmlspecialchars($fila['nombre_mascota'] ?? 'Sin nombre') ?></td>
                        <td><?= htmlspecialchars($fila['raza'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($fila['especie'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($fila['sexo'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($fila['id_cita'] ?? '-') ?></td>
                        <td>
                            <?php 
                                if (!empty($fila['fecha_cita'])) {
                                    echo date('d/m/Y H:i', strtotime($fila['fecha_cita']));
                                } else {
                                    echo 'Sin fecha';
                                }
                            ?>
                        </td>
                        <td><?= htmlspecialchars($fila['motivo'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($fila['nombre_veterinario'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($fila['especialidad'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($fila['descripcion'] ?? '-') ?></td>
                        <td><?= htmlspecialchars($fila['medicamentos'] ?? '-') ?></td>
                        <td>$<?= number_format($fila['costo'] ?? 0, 2) ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!--esta funcion hace que se pueda ver en celular -->
   <script src="../assets/js/bootstrap.bundle.js"></script>
  <!--  <script src="../assets/js/funciones.js"></script> -->


   <!--aquitenemos los direccionadores del buscador y sus complementos--->
                <script src="../assets/js/jquery.js"></script>
                <script src="../assets/js/buscador.js"></script> 

</body>
</html>
