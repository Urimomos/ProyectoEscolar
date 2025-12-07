<?php 
    // app/backend/panel/delete_album.php
    require_once '../../models/Tabla_albumes.php';
    session_start();

    if(isset($_GET['id'])){
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $tabla = new Tabla_albumes();
        
        // 1. Obtener datos para borrar la imagen
        $album = $tabla->readGetAlbum($id);

        if(!empty($album)){
            // Borrar archivo físico si existe y no es el default
            if(!empty($album->imagen_album) && $album->imagen_album != "default_album.png"){
                $ruta_imagen = '../../../recursos/img/album/' . $album->imagen_album;
                if(file_exists($ruta_imagen)){
                    unlink($ruta_imagen); 
                }
            }

            // 2. Borrar registro
            if($tabla->deleteAlbum($id)){
                $_SESSION['message'] = array(
                    "type" => "success", 
                    "description" => "El álbum y sus canciones han sido eliminados.",
                    "title" => "Eliminado"
                );
            } else {
                $_SESSION['message'] = array("type" => "error", "description" => "Error al borrar de la BD.", "title" => "Error");
            }
        } else {
            $_SESSION['message'] = array("type" => "warning", "description" => "Álbum no encontrado.", "title" => "Error");
        }
        
        header('Location: ../../views/panel/albumes.php');
        exit();
    } else {
        header('Location: ../../views/panel/albumes.php');
        exit();
    }
?>