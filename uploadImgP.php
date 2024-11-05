<?php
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
            if($tipoArchivo = "jpg" || $tipoArchivo = "png"){
                // Validación correcta del archivo
                if(move_uploaded_file($_FILES["image"]["tmp_name"], $archivo)){
                    echo "El archivo se subió correctamente.";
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