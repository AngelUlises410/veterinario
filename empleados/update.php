<?php
include('../conexion/db.php');

// Verifica que el formulario fue enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $id_empleado       = intval($_POST['id_empleado']);
    $nombre_completo   = mysqli_real_escape_string($conexion, $_POST['nombre_completo']);
    $edad              = intval($_POST['edad']);
    $fecha_nacimiento  = $_POST['fecha_nacimiento'];
    $direccion         = mysqli_real_escape_string($conexion, $_POST['direccion']);
    $curp              = mysqli_real_escape_string($conexion, $_POST['curp']);
    $nivel_estudios    = mysqli_real_escape_string($conexion, $_POST['nivel_estudios']);
    $fecha_ingreso     = $_POST['fecha_ingreso'];
    $fecha_salida      = !empty($_POST['fecha_salida']) ? $_POST['fecha_salida'] : NULL;
    $estado_civil      = mysqli_real_escape_string($conexion, $_POST['estado_civil']);
    $nacionalidad      = mysqli_real_escape_string($conexion, $_POST['nacionalidad']);

    // Si se sube una nueva foto
    $foto_actual = $_POST['foto_actual'];
    $foto_nombre = $foto_actual;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $directorio = 'uploads/';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_nombre = uniqid() . '_' . basename($_FILES['foto']['name']);
        $ruta_destino = $directorio . $foto_nombre;

        // Guardar nueva foto
        if (move_uploaded_file($foto_tmp, $ruta_destino)) {
            // Eliminar la foto anterior si existe
            if (!empty($foto_actual) && file_exists($directorio . $foto_actual)) {
                unlink($directorio . $foto_actual);
            }
        } else {
            $foto_nombre = $foto_actual; // Revertimos si no se pudo subir
        }
    }

    // Actualizar datos en la base de datos
    $sql = "UPDATE empleado SET
                nombre_completo = '$nombre_completo',
                edad = $edad,
                fecha_nacimiento = '$fecha_nacimiento',
                direccion = '$direccion',
                curp = '$curp',
                nivel_estudios = '$nivel_estudios',
                fecha_ingreso = '$fecha_ingreso',
                fecha_salida = " . ($fecha_salida ? "'$fecha_salida'" : "NULL") . ",
                estado_civil = '$estado_civil',
                nacionalidad = '$nacionalidad',
                foto = '$foto_nombre'
            WHERE id_empleado = $id_empleado";

    if (mysqli_query($conexion, $sql)) {
        echo "<script>alert('Empleado actualizado correctamente'); window.location.href='tabla.php';</script>";
    } else {
        echo "Error al actualizar: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
} else {
    echo "Acceso no autorizado.";
}
?>
