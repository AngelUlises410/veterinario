<?php
include "../conexion/db.php";
$veterinario= $_GET['id'];
$peticion = "DELETE FROM veterinarios WHERE id_veterinario = ".$veterinario."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php");
?>
