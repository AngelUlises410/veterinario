<?php
include "../conexion/db.php";
$peticion = "UPDATE tratamientos SET id_tratamiento = '".$_POST['id_tratamiento']."', id_cita = '".$_POST['id_cita']."',
descripcion = '".$_POST['descripcion']."', medicamentos = '".$_POST['medicamentos']."',
costo = '".$_POST['costo']."' WHERE id_tratamiento = ".$_POST['id_tratamiento']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php?mensaje=5");

?>