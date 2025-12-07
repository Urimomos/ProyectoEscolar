<?php
    // app/backend/panel/create_cancion.php

    require_once '../../models/Tabla_canciones.php';
    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        // Validar campos obligatorios
        if(isset($_POST["id_album"]) && isset($_POST["nombre_cancion"]) && 
           isset($_POST["duracion"]) && isset($_POST["id_genero"])) {

            $tabla = new Tabla_canciones();

            // 1. Sanitización de datos
            $id_album = intval($_POST["id_album"]);
            $nombre = filter_var($_POST["nombre_cancion"], FILTER_SANITIZE_STRING);
            $duracion = $_POST["duracion"];
            $id_genero = intval($_POST["id_genero"]);
            $fecha = $_POST["fecha_lanzamiento"];
            
            // URLs opcionales (pero existen en la BD)
            $url_cancion = isset($_POST["url_cancion"]) ? filter_var($_POST["url_cancion"], FILTER_SANITIZE_URL) : "";
            $url_video = isset($_POST["url_video"]) ? filter_var($_POST["url_video"], FILTER_SANITIZE_URL) : "";

            // 2. Preparar Array (Sin MP3 porque no está en la tabla)
            $data = array(
                "nombre_cancion" => $nombre,
                "fecha_lanzamiento_cancion" => $fecha,
                "duracion_cancion" => $duracion,
                "url_cancion" => $url_cancion,        // Campo existe en SQL
                "url_video_cancion" => $url_video,    // Campo existe en SQL
                "id_album" => $id_album,
                "id_genero" => $id_genero,
                "estatus_cancion" => 2
            );

            // 3. Insertar
            if($tabla->createCancion($data)){
                $_SESSION['message'] = array(
                    "type" => "success", 
                    "description" => "La canción se agregó correctamente.",
                    "title" => "¡Guardado!"
                );
                header('Location: ../../views/panel/canciones.php?id_album=' . $id_album);
                exit();
            } else {
                $_SESSION['message'] = array(
                    "type" => "error", 
                    "description" => "Error al registrar en base de datos. Verifica los datos.",
                    "title" => "Error BD"
                );
                header('Location: ../../views/panel/cancion_nueva.php');
                exit();
            }

        } else {
            $_SESSION['message'] = array("type" => "warning", "description" => "Faltan datos obligatorios.", "title" => "Alerta");
            header('Location: ../../views/panel/cancion_nueva.php');
            exit();
        }

    } else {
        header('Location: ../../views/panel/canciones.php');
        exit();
    }
?>