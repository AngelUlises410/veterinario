<?php
include "../conexion/db.php";
$empleado= $_GET['id'];
$peticion = "DELETE FROM empleado WHERE id_empleado = ".$empleado."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php");
?>
