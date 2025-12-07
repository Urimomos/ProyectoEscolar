<?php
    // app/backend/panel/update_album.php
    require_once '../../models/Tabla_albumes.php';
    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        if(isset($_POST["id_album"])){

            $tabla = new Tabla_albumes();
            
            $id_album = intval($_POST["id_album"]);
            $titulo = filter_var($_POST["titulo"], FILTER_SANITIZE_STRING);
            $fecha = $_POST["fecha_lanzamiento"];
            $descripcion = filter_var($_POST["descripcion"], FILTER_SANITIZE_STRING);
            $id_genero = intval($_POST["id_genero"]);
            $id_artista = intval($_POST["id_artista"]);

            // Lógica de Imagen
            $file_name = $_POST["img_actual"];
            
            if(isset($_FILES["imagen_album"]) && !empty($_FILES["imagen_album"]["name"])){
                $img = $_FILES["imagen_album"];
                $temp = explode(".", $img["name"]);
                $exten = strtolower(end($temp));
                
                if(in_array($exten, array("jpg", "jpeg", "png", "webp"))){
                    $new_name = "album_" . $id_artista . "_" . time() . "." . $exten;
                    $path = "../../../recursos/img/album/" . $new_name;
                    
                    if(move_uploaded_file($img['tmp_name'], $path)){
                        // Borrar anterior si existe
                        if(!empty($file_name) && file_exists("../../../recursos/img/album/" . $file_name) && $file_name != "default_album.png"){
                            unlink("../../../recursos/img/album/" . $file_name);
                        }
                        $file_name = $new_name;
                    }
                }
            }

            // Datos a actualizar
            $data = array(
                "titulo_album" => $titulo,
                "fecha_lanzamiento_album" => $fecha,
                "descripcion_album" => $descripcion,
                "imagen_album" => $file_name,
                "id_artista" => $id_artista,
                "id_genero" => $id_genero
            );

            if($tabla->updateAlbum($id_album, $data)){
                $_SESSION['message'] = array("type" => "success", "description" => "Álbum actualizado correctamente.", "title" => "Éxito");
            } else {
                $_SESSION['message'] = array("type" => "info", "description" => "No hubo cambios o ocurrió un error.", "title" => "Información");
            }
            
            header('Location: ../../views/panel/albumes.php');
            exit();

        } else {
            header('Location: ../../views/panel/albumes.php');
            exit();
        }
    } else {
        header('Location: ../../views/panel/albumes.php');
        exit();
    }
?>