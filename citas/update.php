<?php
include "../conexion/db.php";
$peticion = "UPDATE citas SET id_cita = '".$_POST['id_cita']."', id_mascota = '".$_POST['id_mascota']."',
id_veterinario = '".$_POST['id_veterinario']."', fecha = '".$_POST['fecha']."',
motivo = '".$_POST['motivo']."' WHERE id_cita = ".$_POST['id_cita']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php?mensaje=5");

?>