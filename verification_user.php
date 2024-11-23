<?php
// Incluye el archivo de configuración de la aplicación
require_once "config.php";

if(isset($_SESSION['user'])){
    header('Location: events_information.php');
}else{
    header('Location: register.php');
}