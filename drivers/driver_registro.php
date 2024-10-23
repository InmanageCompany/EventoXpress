<?php
require_once "../config.php";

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



// conexion a DB
$ResConec = mysqli_connect($servidor,$usuario,$clave,$base);
$cad = "INSERT INTO `users`(`id`, `gender_id`, `country_id`, `full_name`, `user_name`, `dni`, `e_mail`, `birthdate`, `phone`, `photo`, `password`, `created_at`, `deleted_at`) VALUES ('[value-1]','$gender','$country','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]','[value-10]','[value-11]','[value-12]','[value-13]')";


if (isset($fullname) && isset($username) && isset($email) && isset($dni) && isset($birthdate) && isset($gender) && isset($phone) && isset($country) && isset($password) && isset($password_repeat)){

    

    // Aquí debes agregar el código para guardar en la base de datos
    // Por ejemplo:
    // $name = $_POST['name'];
    // $age = $_POST['age'];
    // $query = "INSERT INTO table_name (name, age) VALUES ('$name', '$age')";
    // mysqli_query($connection, $query);

    // Redireccionar a la lista de eventos
    // header("Location: listado.php");
    // exit();
}

// Si no se recibe un POST, mostrar la vista de creación
$view = "events/registro.php";
require_once "views/events/registro.php";
?>