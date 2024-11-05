<?php
require_once "config.php";

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$email = $_POST['email'];
$dni = $_POST['dni'];
$birthdate = $_POST['birthdate'];
$gender = $_POST['gender'];
$phone = $_POST['phone'];
$country = $_POST['country'];
$password = $_POST['password'];
$password_repeat = $_POST['password_repeat'];




if (isset($fullname) && isset($username) && isset($email) && isset($dni) && isset($birthdate) && isset($gender) && isset($phone) && isset($country) && isset($password) && isset($password_repeat)){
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
        header("Location: register.php?error=La%20contraseña%20no%20es%20la%20misma");
    }
}


?>