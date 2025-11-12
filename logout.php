<?php
session_start(); // Necesario para poder acceder a la sesión

// 1. Destruir la sesión activa
session_unset();
session_destroy();

// 2. Redirigir a login
header("Location: login.php");
exit();
?>