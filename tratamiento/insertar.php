<?php
// Configuración de la base de datos
$host = 'localhost';
$db   = 'veterinariamx';
$user = 'ulises';
$pass = '1234';
$charset = 'utf8mb4';

try {
    // Crear conexión PDO CORREGIDA con las variables correctas
    $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Verificar que los datos fueron enviados por POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        // Recibir datos del formulario con validación básica
        $id_cita = $_POST['id_cita'] ?? null;
        $descripcion = trim($_POST['descripcion'] ?? '');
        $medicamentos = trim($_POST['medicamentos'] ?? '');
        $costo = $_POST['costo'] ?? null;

        // Validar que todos los campos existen y no están vacíos
        if ($id_cita && $descripcion !== '' && $medicamentos !== '' && $costo !== '') {
            // Preparar la sentencia SQL
            $sql = "INSERT INTO tratamientos (id_cita, descripcion, medicamentos, costo)
                    VALUES (:id_cita, :descripcion, :medicamentos, :costo)";
            
            $stmt = $pdo->prepare($sql);

            // Ejecutar con los datos
            $stmt->execute([
                ':id_cita' => $id_cita,
                ':descripcion' => $descripcion,
                ':medicamentos' => $medicamentos,
                ':costo' => $costo
            ]);

            // Redirigir o mostrar mensaje
            echo "<script>alert('✅ Tratamiento registrado exitosamente.'); window.location.href='tabla.php';</script>";
        } else {
            echo "❌ Por favor, complete todos los campos del formulario.";
        }
    } else {
        echo "❌ Acceso no permitido.";
    }
} catch (PDOException $e) {
    echo "❌ Error en la base de datos: " . $e->getMessage();
}
?>
