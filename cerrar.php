<?php
session_start();
session_destroy();
// Redirige a la página con el parámetro 'mensaje' para mostrar la alerta
header("location:inicio.php?mensaje=3");
?>


