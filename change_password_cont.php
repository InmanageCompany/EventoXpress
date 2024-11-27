<?php
require_once "config.php"; 

$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];
$repeat_password = $_POST['repeat_password'];

if ($new_password == $repeat_password) {
    $user = $_SESSION['user'];
    $email = $user['email'];
    
    $sql = "SELECT password FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) === 1) {
        $row = mysqli_fetch_assoc($result);
        $db_password = $row['password'];

        if ($old_password === $db_password) {
            $update_sql = "UPDATE users SET password = '$new_password' WHERE email = '$email'";
            $update_result = mysqli_query($conn, $update_sql);

            if ($update_result) {
                echo "¡Contraseña cambiada correctamente!";
                header("Location: my_profile.php?success=Contraseña%20actualizada%20correctamente");
            } else {
                echo "Hubo un problema al cambiar la contraseña.";
                header("Location: change_password.php?error=No%20se%20pudo%20actualizar%20la%20contraseña");
            }
        } else {
            echo "La contraseña antigua no es correcta.";
            header("Location: change_password.php?error=La%20contraseña%20anterior%20no%20es%20correcta");
        }
    } else {
        echo "No se encontró el usuario.";
        header("Location: change_password.php?error=Usuario%20no%20encontrado");
    }
} else {
    echo "Las contraseñas nuevas no coinciden.";
    header("Location: change_password.php?error=Las%20contraseñas%20no%20coinciden");
}