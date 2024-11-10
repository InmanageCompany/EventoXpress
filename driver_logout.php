<?php

require_once "config.php";

// Verificar si hay una sesión activa
if (isset($_SESSION['user'])) {
    // Destruir todas las variables de sesión
    session_unset();
    
    // Destruir la sesión
    session_destroy();
    
    // Redirigir a la página de inicio de sesión o cualquier otra página
    header('Location: index.php');
}else{
    // Si no hay una sesión activa, redirigir a la página de inicio de sesión
    header('Location: login_email.php');
}

?>