<?php
// Configuración de la base de datos
$host = 'localhost';
$db   = 'veterinariamx';
$user = 'ulises';
$pass = '1234';
$charset = 'utf8mb4';

// Configurar DSN y opciones PDO
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    // Conexión a la base de datos
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    die("<h3>Error de conexión a la base de datos:</h3> " . $e->getMessage());
}

// Verificar si se enviaron datos por POST
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Verificar que todos los campos estén presentes
    if (
        isset($_POST['nombre'], $_POST['apellido_primero'], $_POST['apellido_segundo'],
              $_POST['direccion'], $_POST['telefono'], $_POST['email'])
    ) {
        // Recibir y limpiar datos
        $nombre = trim($_POST['nombre']);
        $apellido_primero = trim($_POST['apellido_primero']);
        $apellido_segundo = trim($_POST['apellido_segundo']);
        $direccion = trim($_POST['direccion']);
        $telefono = trim($_POST['telefono']);
        $email = trim($_POST['email']);

        // Validar email
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("El correo electrónico no es válido.");
        }

        // Preparar y ejecutar la consulta SQL
        $sql = "INSERT INTO clientes (nombre, apellido_primero, apellido_segundo, direccion, telefono, email)
                VALUES (:nombre, :apellido_primero, :apellido_segundo, :direccion, :telefono, :email)";

        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':apellido_primero' => $apellido_primero,
                ':apellido_segundo' => $apellido_segundo,
                ':direccion' => $direccion,
                ':telefono' => $telefono,
                ':email' => $email,
            ]);

            // Mostrar mensaje y redirigir al formulario después de 3 segundos
            echo "<h3 style='color:green;'>✅ Cliente registrado exitosamente.</h3>";
            echo "<p>Redirigiendo al formulario en 3 segundos...</p>";
            header("refresh:3;url=inicio.php"); // Cambia 'index.html' si tu formulario está en otro archivo

            exit;

        } catch (PDOException $e) {
            echo "<h3 style='color:red;'>❌ Error al insertar datos:</h3> " . $e->getMessage();
        }
    } else {
        echo "<h3 style='color:red;'>❗ Faltan datos del formulario.</h3>";
    }
} else {
    echo "<h3>Acceso no permitido.</h3>";
}
?>
