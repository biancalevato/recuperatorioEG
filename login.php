<?php

session_start();
include('conexion.php'); 

$usuario_recordado = "";
$error_login = "";


if(isset($_COOKIE['recordar_usuario'])) {
    $usuario_recordado = $_COOKIE['recordar_usuario'];
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $username = mysqli_real_escape_string($conexion, $_POST['username']);
    $password = mysqli_real_escape_string($conexion, $_POST['password']);

    $sql = "SELECT id, password FROM usuarios WHERE username = '$username'";
    $resultado = mysqli_query($conexion, $sql);
    
    if ($resultado && mysqli_num_rows($resultado) == 1) {
        $usuario = mysqli_fetch_assoc($resultado);
        
        if (password_verify($password, $usuario['password'])) {
            $_SESSION['usuario_id'] = $usuario['id'];
            setcookie('recordar_usuario', $username, time() + (86400 * 7), "/"); // 86400 seg = 1 día
            header("Location: productos.php");
            exit();
            
        } else {
            $error_login = "Error: La contraseña es incorrecta.";
        }
    } else {
        $error_login = "Error: El usuario no existe.";
    }
}

mysqli_close($conexion); 
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div class="login-container">
        <h2>Iniciar Sesión</h2>
        
        <form method="POST" action="login.php">
            
            <label for="username">Usuario:</label>
            <input type="text" name="username" id="username" value="<?= htmlspecialchars($usuario_recordado) ?>" required>
            
            <label for="password">Contraseña:</label>
            <input type="password" name="password" id="password" required>
            
            <button type="submit">Ingresar</button>
        </form>
        
        <?php 

        if (!empty($error_login)) {
            echo "<p class='error'>$error_login</p>";
        }
        ?>
    </div>
</body>
</html>