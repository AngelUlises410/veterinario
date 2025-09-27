<?php
include "../conexion/db.php";

// Verificamos que se haya enviado el formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitizar y capturar datos del formulario
    $nombre            = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $especie           = mysqli_real_escape_string($conexion, $_POST['especie']);
    $raza              = mysqli_real_escape_string($conexion, $_POST['raza']);
    $edad              = intval($_POST['edad']);
    $fecha_nacimiento  = mysqli_real_escape_string($conexion, $_POST['fecha_nacimiento']);
    $sexo              = mysqli_real_escape_string($conexion, $_POST['sexo']);
    $id_cliente        = intval($_POST['id_cliente']);

    // Manejo de la imagen
    $foto_nombre = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $directorio = 'uploads/';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $foto_tmp    = $_FILES['foto']['tmp_name'];
        $foto_nombre = uniqid() . '_' . basename($_FILES['foto']['name']);
        $ruta_destino = $directorio . $foto_nombre;

        move_uploaded_file($foto_tmp, $ruta_destino);
    }

    // Insertar en la base de datos
    $sql = "INSERT INTO mascotas (
                nombre, especie, raza, edad, foto, fecha_nacimiento, sexo, id_cliente
            ) VALUES (
                '$nombre', '$especie', '$raza', $edad, '$foto_nombre', 
                '$fecha_nacimiento', '$sexo', $id_cliente
            )";

    if (mysqli_query($conexion, $sql)) {
        header("Location: inicio.php?mensaje=4");
        exit;
    } else {
        echo "Error al guardar la mascota: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
} else {
    echo "Acceso no autorizado.";
}
?>
