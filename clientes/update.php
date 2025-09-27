<?php
include "../conexion/db.php";
$peticion = "UPDATE clientes SET id_cliente = '".$_POST['id_cliente']."', nombre = '".$_POST['nombre']."',
apellido_primero = '".$_POST['apellido_primero']."', apellido_segundo = '".$_POST['apellido_segundo']."',
direccion = '".$_POST['direccion']."', telefono = '".$_POST['telefono']."',
email = '".$_POST['email']."' WHERE id_cliente = ".$_POST['id_cliente']."";
$resultado = mysqli_query($conexion, $peticion);
header("location:tabla.php?mensaje=5");

?>