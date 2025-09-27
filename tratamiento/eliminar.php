<?php
include "../conexion/db.php";
$tratamiento= $_GET['id'];
$peticion = "DELETE FROM tratamientos WHERE id_tratamiento = ".$tratamiento."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php");
?>