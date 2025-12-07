<?php
    // app/backend/panel/create_album.php

    require_once '../../models/Tabla_albumes.php';
    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        // Verificamos campos obligatorios
        if(isset($_POST["titulo"]) && isset($_POST["fecha_lanzamiento"]) && 
           isset($_POST["id_genero"]) && isset($_POST["id_artista"])) {

            $tabla_albumes = new Tabla_albumes();

            // 1. Sanitización
            $titulo = filter_var($_POST["titulo"], FILTER_SANITIZE_STRING);
            $fecha = $_POST["fecha_lanzamiento"];
            $descripcion = isset($_POST["descripcion"]) ? filter_var($_POST["descripcion"], FILTER_SANITIZE_STRING) : "";
            $id_genero = filter_var($_POST["id_genero"], FILTER_VALIDATE_INT);
            $id_artista = filter_var($_POST["id_artista"], FILTER_VALIDATE_INT);

            // 2. Procesar Imagen de Carátula
            $file_name = "default_album.png"; // Imagen por defecto si falla algo
            
            if(isset($_FILES["imagen_album"]) && !empty($_FILES["imagen_album"]["name"])){
                $img = $_FILES["imagen_album"];
                $temp = explode(".", $img["name"]);
                $exten = strtolower(end($temp));
                
                if(in_array($exten, array("jpg", "jpeg", "png", "webp"))){
                    // Nombre único: album_IDARTISTA_TIMESTAMP.jpg
                    $new_name = "album_" . $id_artista . "_" . time() . "." . $exten;
                    $path = "../../../recursos/img/album/" . $new_name;
                    
                    if(move_uploaded_file($img['tmp_name'], $path)){
                        $file_name = $new_name;
                    } else {
                        $_SESSION['message'] = array("type" => "error", "description" => "Error al subir la imagen al servidor.", "title" => "Error Archivo");
                        header('Location: ../../views/panel/album_nuevo.php');
                        exit();
                    }
                } else {
                    $_SESSION['message'] = array("type" => "warning", "description" => "Formato de imagen inválido.", "title" => "Alerta");
                    header('Location: ../../views/panel/album_nuevo.php');
                    exit();
                }
            }

            // 3. Preparar Array
            $data = array(
                "titulo_album" => $titulo,
                "fecha_lanzamiento_album" => $fecha,
                "descripcion_album" => $descripcion,
                "imagen_album" => $file_name,
                "id_artista" => $id_artista,
                "id_genero" => $id_genero,
                "estatus_album" => 2 // 2 = Público/Activo
            );

            // 4. Insertar
            if($tabla_albumes->createAlbum($data)){
                $_SESSION['message'] = array(
                    "type" => "success", 
                    "description" => "El álbum ha sido publicado correctamente.",
                    "title" => "¡Álbum Creado!"
                );
                header('Location: ../../views/panel/albumes.php');
                exit();
            } else {
                $_SESSION['message'] = array(
                    "type" => "error", 
                    "description" => "No se pudo registrar el álbum en la base de datos.",
                    "title" => "Error BD"
                );
                header('Location: ../../views/panel/album_nuevo.php');
                exit();
            }

        } else {
            $_SESSION['message'] = array("type" => "warning", "description" => "Faltan datos obligatorios.", "title" => "Campos vacíos");
            header('Location: ../../views/panel/album_nuevo.php');
            exit();
        }

    } else {
        header('Location: ../../views/panel/albumes.php');
        exit();
    }
?>