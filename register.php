<?php
// Incluye el archivo de configuración de la aplicación
require_once "config.php";

$sql = "SELECT * FROM countries";
$result = mysqli_query($conn, $sql);
$countries = mysqli_fetch_all($result, MYSQLI_ASSOC);

// Define la vista a usar
$view = "register.php";

// Incluye el archivo de diseño de la vista
require_once "views/layout.php";
