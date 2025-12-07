<?php 
    // app/backend/panel/estatus_album.php
    require_once '../../models/Tabla_albumes.php';
    session_start();

    if(isset($_GET['id']) && isset($_GET['estatus'])){
        
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $estatus = filter_var($_GET['estatus'], FILTER_VALIDATE_INT);

        // Seguridad: Solo permitimos 2 o -1
        if($estatus !== 2 && $estatus !== -1){
            header('Location: ../../views/panel/albumes.php');
            exit();
        }

        $tabla = new Tabla_albumes();

        if($tabla->updateAlbum($id, array('estatus_album' => $estatus))){
            $accion = ($estatus == 2) ? "publicado" : "ocultado";
            $_SESSION['message'] = array(
                "type" => "success", 
                "description" => "El álbum ha sido $accion correctamente.",
                "title" => "Estatus Actualizado"
            );
        } else {
            $_SESSION['message'] = array("type" => "error", "description" => "No se pudo cambiar el estatus.", "title" => "Error");
        }
        
        header('Location: ../../views/panel/albumes.php');
        exit();

    } else {
        header('Location: ../../views/panel/albumes.php');
        exit();
    }
?>