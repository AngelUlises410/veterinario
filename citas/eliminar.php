<?php
include "../conexion/db.php";
$cita= $_GET['id'];
$peticion = "DELETE FROM citas WHERE id_cita = ".$cita."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php");
?>
