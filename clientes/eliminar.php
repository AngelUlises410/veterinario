<?php
include "../conexion/db.php";
$cliente= $_GET['id'];
$peticion = "DELETE FROM clientes WHERE id_cliente = ".$cliente."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php");
?>
