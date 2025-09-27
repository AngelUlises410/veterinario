<?php
// Datos de conexión a la base de datos
$host = 'localhost';
$usuarioBD = 'ulises';
$contrasenaBD = '1234'; // Modifica si tienes una contraseña en tu MySQL
$nombreBD = 'veterinariamx';

// Conectar a la base de datos
$conn = new mysqli($host, $usuarioBD, $contrasenaBD, $nombreBD);

// Verificar conexión
if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}

// Obtener datos del formulario
$nuevoUsuario = $_POST['nuevo_usuario'];
$nuevaContrasena = $_POST['nueva_contrasena'];
$rol = $_POST['rol'];

// Guardar la contraseña sin cifrar (texto plano)
$contrasena = $nuevaContrasena;

// Verificar si el usuario ya existe
$sqlVerificar = "SELECT * FROM usuarios WHERE nombre_usuario = ?";
$stmtVerificar = $conn->prepare($sqlVerificar);
$stmtVerificar->bind_param("s", $nuevoUsuario);
$stmtVerificar->execute();
$resultado = $stmtVerificar->get_result();

if ($resultado->num_rows > 0) {
    echo "<h2>El nombre de usuario ya existe. Elige otro.</h2>";
} else {
    // Insertar nuevo usuario
    $sqlInsertar = "INSERT INTO usuarios (nombre_usuario, contrasena, rol) VALUES (?, ?, ?)";
    $stmtInsertar = $conn->prepare($sqlInsertar);
    $stmtInsertar->bind_param("sss", $nuevoUsuario, $contrasena, $rol);

    if ($stmtInsertar->execute()) {
        header("Location: inicio.php");
        exit();
    } else {
        echo "<h2>Error al crear usuario: " . $stmtInsertar->error . "</h2>";
    }

    $stmtInsertar->close();
}

$stmtVerificar->close();
$conn->close();
?>
