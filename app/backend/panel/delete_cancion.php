<?php 
    require_once '../../models/Tabla_canciones.php';
    session_start();

    if(isset($_GET['id'])){
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $tabla = new Tabla_canciones();
        
        if($tabla->deleteCancion($id)){
            $_SESSION['message'] = array(
                "type" => "success", 
                "description" => "La canción ha sido eliminada del catálogo.",
                "title" => "Eliminado"
            );
        } else {
            $_SESSION['message'] = array("type" => "error", "description" => "Error al borrar de la BD.", "title" => "Error");
        }
        
        // Si vienes de ver un álbum específico, idealmente volveríamos ahí, 
        // pero por simplicidad volvemos a la lista general
        header('Location: ../../views/panel/canciones.php');
        exit();
    } else {
        header('Location: ../../views/panel/canciones.php');
        exit();
    }
?>