<?php
session_start(); // ¡SIEMPRE primero!
include('conexion.php');

// 1. Verificar que exista sesión activa
if (!isset($_SESSION['usuario_id'])) {
    // Si no hay sesión, lo mandamos de vuelta al login
    header("Location: login.php");
    exit();
}

// 2. Realizar consulta SQL para mostrar TODOS los productos
$sql = "SELECT id, nombre, descripcion, precio FROM productos";
$resultado = mysqli_query($conexion, $sql);

// (Cerramos la conexión aquí porque ya no la necesitamos más abajo)
mysqli_close($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Productos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <header class="header-productos">
        <h1>Bienvenido! Estos son nuestros Productos</h1>
        <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
    </header>

    <table class="tabla-productos">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Precio</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Iteramos sobre los resultados y "dibujamos" la tabla
            while ($producto = mysqli_fetch_assoc($resultado)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($producto['id']) . "</td>";
                echo "<td>" . htmlspecialchars($producto['nombre']) . "</td>";
                echo "<td>" . htmlspecialchars($producto['descripcion']) . "</td>";
                echo "<td>$" . htmlspecialchars($producto['precio']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>