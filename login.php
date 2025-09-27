<?php 
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'] ?? '';
    $contrasena = $_POST['contrasena'] ?? '';

    include "conexion/db.php"; // Asegúrate de que esta ruta es correcta y define $conexion

    // Usar consulta preparada para evitar inyección SQL
    $sql = "SELECT * FROM usuarios WHERE nombre_usuario = ? AND contrasena = ?";
    $stmt = $conexion->prepare($sql);
    $stmt->bind_param("ss", $usuario, $contrasena);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($fila = $resultado->fetch_assoc()) {
        $_SESSION['usuario'] = $fila['nombre_usuario'];
        $_SESSION['rol'] = $fila['rol'];
        header("Location: menu.php");
        exit();
    } else {
        header("Location: menu.php?mensaje=1"); // Usuario o contraseña incorrecta
        exit();
    }

    $stmt->close();
    $conexion->close();
} else {
    header("Location: inicio.php"); // Redirigir si se accede directamente
    exit();
}
