<?php
// Conectar a la base de datos
include "../conexion/db.php";

if (!$conexion) {
    die("❌ Error de conexión: " . mysqli_connect_error());
}

// Verificar si se enviaron los datos por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Recibir y validar datos
    $id_mascota = isset($_POST['id_mascota']) ? intval($_POST['id_mascota']) : null;
    $id_veterinario = isset($_POST['id_veterinario']) ? intval($_POST['id_veterinario']) : null;
    $fecha = isset($_POST['fecha']) ? $_POST['fecha'] : null;
    $motivo = isset($_POST['motivo']) ? trim($_POST['motivo']) : null;

    if ($id_mascota && $id_veterinario && $fecha && $motivo) {

        // Preparar consulta segura con prepared statements
        $stmt = mysqli_prepare($conexion, "INSERT INTO citas (id_mascota, id_veterinario, fecha, motivo) VALUES (?, ?, ?, ?)");

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "iiss", $id_mascota, $id_veterinario, $fecha, $motivo);
            $ejecutado = mysqli_stmt_execute($stmt);

            if ($ejecutado) {
                echo "<script>
                    alert('✅ Cita registrada exitosamente.');
                    window.location.href = 'inicio.php';
                </script>";
            } else {
                echo "❌ Error al registrar la cita: " . mysqli_stmt_error($stmt);
            }

            mysqli_stmt_close($stmt);
        } else {
            echo "❌ Error al preparar la consulta: " . mysqli_error($conexion);
        }

    } else {
        echo "❌ Todos los campos son obligatorios.";
    }

} else {
    echo "❌ Método no permitido.";
}

mysqli_close($conexion);
?>
