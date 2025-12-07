<?php 
    // app/backend/panel/delete_artista.php

    require_once '../../models/Tabla_artistas.php';
    require_once '../../models/Tabla_usuarios.php'; // Necesario para borrar el usuario padre

    session_start();

    if(isset($_GET['id'])){
        
        $id_artista = filter_var($_GET['id'], FILTER_VALIDATE_INT);

        $tabla_artista = new Tabla_artistas();
        $tabla_usuario = new Tabla_usuarios();
        
        // 1. Obtenemos los datos del artista para saber cuál es su ID de Usuario y su foto
        $artista = $tabla_artista->readGetArtista($id_artista);

        if(!empty($artista)){
            
            // 2. BORRAR IMAGEN FÍSICA
            // La imagen está asociada al usuario, no directamente a la tabla artista en tu lógica actual
            if(!empty($artista->imagen_usuario)){
                $ruta_imagen = '../../../recursos/img/users/' . $artista->imagen_usuario;
                if(file_exists($ruta_imagen)){
                    unlink($ruta_imagen); 
                }
            }

            // 3. BORRAR EL USUARIO PADRE
            // Al borrar el usuario, la base de datos (ON DELETE CASCADE) borrará al artista, 
            // sus álbumes y sus canciones automáticamente.
            if($tabla_usuario->deleteUser($artista->id_usuario)){
                $_SESSION['message'] = array(
                    "type" => "success", 
                    "description" => "El artista y toda su discografía han sido eliminados.",
                    "title" => "¡Eliminado!"
                );
            } else {
                $_SESSION['message'] = array(
                    "type" => "error", 
                    "description" => "No se pudo eliminar el registro principal del usuario.",
                    "title" => "Error BD"
                );
            }

        } else {
            $_SESSION['message'] = array(
                "type" => "warning", 
                "description" => "El artista que intentas eliminar no existe.",
                "title" => "No encontrado"
            );
        }
        
        header('Location: ../../views/panel/artistas.php');
        exit();

    } else {
        header('Location: ../../views/panel/artistas.php');
        exit();
    }
?>