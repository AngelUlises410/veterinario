<?php
include "../conexion/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verificar si existe el ID de la mascota
    if (!isset($_POST['id_mascota'])) {
        die("ID de mascota no proporcionado.");
    }

    $id_mascota        = intval($_POST['id_mascota']);
    $nombre            = mysqli_real_escape_string($conexion, $_POST['nombre']);
    $especie           = mysqli_real_escape_string($conexion, $_POST['especie']);
    $raza              = mysqli_real_escape_string($conexion, $_POST['raza']);
    $edad              = mysqli_real_escape_string($conexion, $_POST['edad']);
    $fecha_nacimiento  = $_POST['fecha_nacimiento'];
    $sexo              = mysqli_real_escape_string($conexion, $_POST['sexo']);
    $id_cliente        = intval($_POST['id_cliente']);

    // Manejo de la imagen (si se sube una nueva)
    $foto_nombre = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === 0) {
        $directorio = 'uploads/';
        if (!is_dir($directorio)) {
            mkdir($directorio, 0755, true);
        }

        $foto_tmp = $_FILES['foto']['tmp_name'];
        $foto_nombre = uniqid() . '_' . basename($_FILES['foto']['name']);
        $ruta_destino = $directorio . $foto_nombre;

        move_uploaded_file($foto_tmp, $ruta_destino);

        // Agregar la foto a la consulta si se subió una nueva
        $sql = "UPDATE mascotas SET
            nombre = '$nombre',
            especie = '$especie',
            raza = '$raza',
            edad = '$edad',
            foto = '$foto_nombre',
            fecha_nacimiento = '$fecha_nacimiento',
            sexo = '$sexo',
            id_cliente = $id_cliente
        WHERE id_mascota = $id_mascota";
    } else {
        // Si no se sube nueva imagen, no se actualiza la columna foto
        $sql = "UPDATE mascotas SET
            nombre = '$nombre',
            especie = '$especie',
            raza = '$raza',
            edad = '$edad',
            fecha_nacimiento = '$fecha_nacimiento',
            sexo = '$sexo',
            id_cliente = $id_cliente
        WHERE id_mascota = $id_mascota";
    }

    if (mysqli_query($conexion, $sql)) {
        header("Location: inicio.php?mensaje=actualizado");
        exit();
    } else {
        echo "Error al actualizar la mascota: " . mysqli_error($conexion);
    }

    mysqli_close($conexion);
} else {
    echo "Acceso no autorizado.";
}
?>
