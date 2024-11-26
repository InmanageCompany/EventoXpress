<?php
// Incluye el archivo de configuración de la aplicación
require_once "config.php";

$old_password = $_POST['old_password'];
$new_password = $_POST['new_password'];
$repeat_password = $_POST['repeat_password'];

if($password == $password_repeat){
    $cons = "SELECT * FROM users WHERE email = '" . $_POST['email'] . "'";
    $per = mysqli_query($conn, $cons);
    
    if(mysqli_num_rows($per) == 1){
        header('Location: register.php?error=este%20gmail%20esta%20repetido');
    }else{
        $cad = "INSERT INTO users (id, gender_id, country_id, full_name, user_name, dni, email, birthdate, phone, photo, password, created_at, deleted_at) VALUES (NULL,'$gender','$country','$fullname','$username','$dni','$email','$birthdate','$phone',null,'$password',current_timestamp() ,current_timestamp())";
        mysqli_query($conn, $cad);

        header("Location: successful_registration.php");
    }
}
else{
    header("Location:register.php?error=La%20contraseña%20no%20es%20la%20misma");
}
if($new_password == $repeat_password){
    $cad = "UPDATE users SET password='$new_password' WHERE password = '$old_password'";
    mysqli_query($conn, $cad);

    header("Location: my_profile.php");
}
else{
    echo "el usuario NO existe";
    header("Location: change_password.php?error=La%20contraseña%20no%20es%20la%20misma");
}