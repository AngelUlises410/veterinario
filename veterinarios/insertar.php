<?php
// Incluir archivo de conexión
include "../conexion/db.php";

// Verificar la conexión
if (!$conexion) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

// Verificar si el formulario fue enviado
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recibir y limpiar datos
    $nombre = trim($_POST['nombre'] ?? '');
    $especialidad = trim($_POST['especialidad'] ?? '');
    $telefono = trim($_POST['telefono'] ?? '');
    $email = trim($_POST['email'] ?? '');

    // Validar campos no vacíos
    if ($nombre && $especialidad && $telefono && $email) {

        // Preparar consulta con prepared statements
        $stmt = mysqli_prepare($conexion, "INSERT INTO veterinarios (nombre, especialidad, telefono, email) VALUES (?, ?, ?, ?)");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "ssss", $nombre, $especialidad, $telefono, $email);
            $ejecutado = mysqli_stmt_execute($stmt);

            if ($ejecutado) {
                echo "<script>
                    alert('✅ Veterinario registrado correctamente.');
                    window.location.href = 'inicio.php';
                </script>";
            } else {
                echo "❌ Error al registrar: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "❌ Error en la consulta: " . mysqli_error($conexion);
        }

    } else {
        echo "❌ Todos los campos son obligatorios.";
    }

} else {
    echo "❌ Acceso no permitido.";
}

// Cerrar conexión
mysqli_close($conexion);
?>
