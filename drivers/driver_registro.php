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
$password_repeat = $_POST['password-repeat'];

// datos de la DB
$servidor = "localhost";
$usuario = "root";
$clave = "";
$base = "eventoxpress";

// conexion a DB
$ResConec = mysqli_connect($servidor,$usuario,$clave,$base);

if (isset($fullname) && isset($username) && isset($email) && isset($dni) && isset($birthdate) && isset($gender) && isset($phone) && isset($country) && isset($password)) && isset($password_repeat){

    $options_genders = array("masc", "fem", "otr", "pref");
    $options_countrys = array("arg", "par", "chi", "bol", "per", "uru");

    if (in_array($gender, $options_genders)) {
        if (in_array($country, $options_countrys)) {
         // creacion de la cadena SQL
         //$cadena = "INSERT INTO personas(nombre, apellido, edad) VALUES ('$Nombre','$Apellido','$Edad')";

         // operacion SQL INSERT
         $ResConsIns = MySqli_query( $ResConec , $cadena );
        }

            // Redireccionar a la lista de eventos
             header("Location: events.php");
             exit();
    }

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