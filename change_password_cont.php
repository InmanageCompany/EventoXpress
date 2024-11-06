<?php
// Incluye el archivo de configuración de la aplicación
require_once "config.php";

$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];
$repeat_password = $_POST['repeat_password'];


if($new_password == $repeat_password){
    $cad = "UPDATE users SET password='$new_password' WHERE password = '$old_password'";
    mysqli_query($conn, $cad);

    header("Location: ");
}
else{
    echo "el usuario NO existe";
    header("Location: change_password.php?error=La%20contraseña%20no%20es%20la%20misma");
}