<?php

require_once "config.php";

$cons = "SELECT * FROM users WHERE phone = '" . $_POST['phone'] . "' AND password = '" . $_POST['password'] . "'";


$per = mysqli_query($conn, $cons);


if(mysqli_num_rows($per) == 1){
    $_SESSION['user'] = mysqli_fetch_assoc($per);
    echo "existe";
    header('Location: ');
    
}else{
    header('Location: login_email.php');
}