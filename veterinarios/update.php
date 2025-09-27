<?php
include "../conexion/db.php";
$peticion = "UPDATE veterinarios SET id_veterinario = '".$_POST['id_veterinario']."', nombre = '".$_POST['nombre']."',
especialidad = '".$_POST['especialidad']."', telefono = '".$_POST['telefono']."',
email = '".$_POST['email']."' WHERE id_veterinario = ".$_POST['id_veterinario']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php?mensaje=5");

?>