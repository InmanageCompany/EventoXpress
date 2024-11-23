<?php

require_once "config.php";

$cons = "SELECT * FROM users WHERE email = '" . $_POST['email'] . "' AND password = '" . $_POST['password'] . "'";


$per = mysqli_query($conn, $cons);


if(mysqli_num_rows($per) == 1){
    $_SESSION['user'] = mysqli_fetch_assoc($per);
    header('Location: home_user.php');
}else{
    header('Location:login_email.php?error=Los%20datos%20ingresados%20son%20incorrectos%20o%20no%20estan%20registrados');
}