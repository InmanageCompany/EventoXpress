<?php
// Define la vista que se cargará
$view = "presential.php";

// Incluye el archivo de configuración
require_once "config.php";

// Incluye el archivo de diseño de la vista
if(isset($_SESSION['user'])){
    require_once "views/layout_user.php";
}else{
    require_once "views/layout.php";
}