<?php
require_once "config.php";

// var_dump($_FILES["image"]);
$directorio = "views/img/uploads/";

$archivo = $directorio . basename($_FILES["image"]["name"]);

$tipoArchivo = strtolower(pathinfo($archivo, PATHINFO_EXTENSION)); // strtolower: pone todo en minúscula

// Validar que es imagen
$comprobacionImg = getimagesize($_FILES["image"]["tmp_name"]);

// var_dump($tamaño);

if($comprobacionImg != false){
    $tamaño = $_FILES["image"]["size"];
    if($tamaño > 1000000){
        echo "El archivo tiene que ser menor a 1mb.";
    }else{
        // Validar tipo de archivo
        if($tipoArchivo == "jpg" || $tipoArchivo == "png"){
            // Validación correcta del archivo
            if(move_uploaded_file($_FILES["image"]["tmp_name"], $archivo)){
                echo "Se subió correctamente el archivo.";
            }else{
                echo "Hubo un error en el proceso de subida del archivo.";
            }
        }else{
            echo "Solo se admiten archivos jpg/png.";
        }
    }
}else{
    echo "El archivo no es una imagen.";
}

$user_id = isset($_SESSION['user']['id']) ? $_SESSION['user']['id'] : null;
if (!$user_id) {
    echo "Error: No se ha definido el usuario.";
    exit;
}

// subida de archivos
$country = $_POST['country-destination'];
$type = $_POST['event-type'];
$suitable = $_POST['age-restriction'];
$event_name = $_POST['event-name'];
$category = $_POST['event-category'];
$description = $_POST['event-description'];
$datest = $_POST['event-start-date'];
$timest = $_POST['event-start-time'];
$dateend = $_POST['event-end-date'];
$timeend = $_POST['event-end-time'];
$image = $archivo;
$province = $_POST['province'];
$locality = $_POST['locality'];
$address = $_POST['address'];

$beggining = $datest . 'T' . $timest;
$ending = $dateend . 'T' . $timeend;

// Subida de datos a la DB
$cadlocal = "INSERT INTO locations (id, country_id, locality, province, address) VALUES (null,'$country','$locality','$province','$address')";
mysqli_query($conn, $cadlocal);
$cad_local_id = mysqli_insert_id($conn);

/* $id_local = "SELECT id FROM locations WHERE country_id = '$country' AND locality = '$locality' AND province = '$province' AND address = '$address'"; */

$cadcat = "INSERT INTO categories (id, name) VALUES (null,'$category')";
mysqli_query($conn, $cadcat);
$cad_cat_id = mysqli_insert_id($conn);

$cadevent = "INSERT INTO venues (id, type_venue_id, user_id, category_id, locations_id, description, beginning, ending, image, name, suitable_for_all_audiences, created_at, deleted_at)
            VALUES (null,'$type','" . $_SESSION['user']['id'] . "','$cad_cat_id','$cad_local_id','$description','$beggining','$ending', '$image','$event_name','$suitable',current_timestamp(),current_timestamp())";
mysqli_query($conn, $cadevent);

header("Location: presential.php");