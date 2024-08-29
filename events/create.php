<?php
require_once "../config.php";

// Si se recibe un POST, guardar en la base de datos y redirigir
if (isset($_POST['name']) && isset($_POST['age'])) {
    // Muestra un mensaje de confirmación
    echo "Lo guardo a " . htmlspecialchars($_POST['name']);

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
$view = "events/prueba.php";
require_once "views/events/prueba.php";
?>