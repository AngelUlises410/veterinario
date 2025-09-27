<?php
include('../conexion/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Capturar y sanitizar datos
    $nombre_completo   = trim($_POST['nombre_completo']);
    $edad              = intval($_POST['edad']);
    $fecha_nacimiento  = $_POST['fecha_nacimiento'];
    $direccion         = trim($_POST['direccion']);
    $curp              = trim($_POST['curp']);
    $nivel_estudios    = trim($_POST['nivel_estudios']);
    $fecha_ingreso     = $_POST['fecha_ingreso'];
    $fecha_salida      = !empty($_POST['fecha_salida']) ? $_POST['fecha_salida'] : null;
    $estado_civil      = trim($_POST['estado_civil']);
    $nacionalidad      = trim($_POST['nacionalidad']);

    // Procesar imagen
    $foto_nombre = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $directorio = 'uploads/';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $foto_tmp = $_FILES['foto']['tmp_name'];
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_nombre = uniqid('emp_') . '.' . $ext;
        $ruta_destino = $directorio . $foto_nombre;

        if (!move_uploaded_file($foto_tmp, $ruta_destino)) {
            die("Error al guardar la imagen.");
        }
    }

    // Preparar consulta segura
    $stmt = $conexion->prepare("INSERT INTO empleado (
        nombre_completo, edad, fecha_nacimiento,
        direccion, curp, nivel_estudios, fecha_ingreso,
        fecha_salida, estado_civil, nacionalidad, foto
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "sisssssssss",
        $nombre_completo,
        $edad,
        $fecha_nacimiento,
        $direccion,
        $curp,
        $nivel_estudios,
        $fecha_ingreso,
        $fecha_salida,
        $estado_civil,
        $nacionalidad,
        $foto_nombre
    );

    if ($stmt->execute()) {
        echo "<script>alert('Empleado guardado correctamente'); window.location.href='inicio.php';</script>";
    } else {
        echo "Error al guardar empleado: " . $stmt->error;
    }

    $stmt->close();
    $conexion->close();
} else {
    echo "Acceso no autorizado.";
}
?>
