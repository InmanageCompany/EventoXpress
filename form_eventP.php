<?php
// Incluye el archivo de configuración
require_once "config.php";

$cadcount = "SELECT * FROM countries";
$result = mysqli_query($conn, $cadcount);
$countries = mysqli_fetch_all($result, MYSQLI_ASSOC);

$cadtype = "SELECT * FROM type_venue";
$result2 = mysqli_query($conn, $cadtype);
$types = mysqli_fetch_all($result2, MYSQLI_ASSOC); 

// Define la vista //
$view = "form_eventP.php";

// Incluye el archivo de diseño de la vista
require_once "views/layout_user.php";