<?php
require_once "../config.php";

//si hago post guardo en la base de datos y hago redireccion
if (isset($_POST['name']) && isset($_POST['age'])) {
    echo "lo guardo a " . $_POST['name'];
    //Guardo en la base de datos
    //echo $_POST['name'] . " se guardo bien";
    //Hacer redireccion a listado
}

//si no hay post muestro la vista de create

$view = "events/prueba.php";
require_once "views/events/prueba.php";
