<?php
$host = 'localhost';
$usuario = 'ulises';
$contrasena = '1234';
$baseDeDatos = 'veterinariamx';

// Crear conexión
$conexion = new mysqli($host, $usuario, $contrasena, $baseDeDatos);

// Verificar conexión
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Establecer codificación
$conexion->set_charset("utf8");
?>
