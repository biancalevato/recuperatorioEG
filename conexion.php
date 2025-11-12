<?php
// Asumimos que la base de datos se llama 'parcial_db'
// y que el usuario es 'root' sin contraseña (lo estándar en XAMPP).
$conexion = mysqli_connect('localhost', 'root', '', 'parcial_db');

if (!$conexion) {
    // Si la conexión falla, muestra un error.
    die("Error de conexión: " . mysqli_connect_error());
}
?>