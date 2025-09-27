<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login Veterinaria</title>
   <link rel="stylesheet" href="./assets/css/bootstrap.css">
   <link rel="stylesheet" href="./assets/css/login.css">
   <link rel="stylesheet" href="./assets/css/master.css">
</head>
<body>



<?php
    error_reporting(0);
    if ($_GET['mensaje']==1) {
        echo '
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
<strong>Usuario y/o contraseña</strong> Incorrectos.
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
        ';
    }elseif ($_GET['mensaje']==2) {
        echo '<div class="alert alert-warning alert-dismissible fade show" role="alert">
        <strong>No puedes ingresar de esta manera</strong> Prueba colocando tu usuario y contraseña.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>';
    }elseif ($_GET['mensaje']==3){
        echo '
        <div class="alert alert-danger alert-dismissible " role="alert">
<strong>Exito!</strong> Tu sesión se cerro satisfactoriamente.
<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
        ';
    }

?>



<center>

<div class="container">
    <!-- Formulario de Login -->
    <div class="form-box">
        <h2>Iniciar Sesión</h2>
        <form action="login.php" method="POST">
            <label for="usuario">Usuario</label>
            <input type="text" id="usuario" name="usuario" required>

            <label for="contrasena">Contraseña</label>
            <input type="password" id="contrasena" name="contrasena" required>
            <br><br>
            <input type="submit" value="Entrar">
        </form>
    </div>

    <!-- Formulario de Registro -->
    <div class="form-box">
        <h2>Bienvenido</h2>
        <form action="crear_usuario.php" method="POST">
            <label for="nuevo_usuario">Crear un nuevo Usuario</label>
            <input type="text" id="nuevo_usuario" name="nuevo_usuario" required>

            <label for="nueva_contrasena">Crea una nueva Contraseña</label>
            <input type="password" id="nueva_contrasena" name="nueva_contrasena" required>

            <label for="rol">Rol laboral</label>
            <select id="rol" name="rol" required>
                <option value="veterinario">Veterinario</option>
                <option value="recepcionista">Recepcionista</option>
                <option value="admin">Administrador</option>
            </select>

            <input type="submit" value="Crear Usuario">
        </form>
    </div>
</div>


</center>




    <script src="./assets/js/bootstrap.bundle.js"></script>
    <script src="./assets/js/funciones.js"></script>



</body>
</html>
