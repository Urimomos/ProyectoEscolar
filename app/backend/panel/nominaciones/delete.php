<?php
    require_once '../../../models/nominaciones/Tabla_nominaciones.php';
    session_start();

    if(isset($_GET["id"])){
        $id = intval($_GET["id"]);
        $tabla = new Tabla_nominaciones();
        
        if($tabla->deleteNominacion($id)){
            $_SESSION['message'] = array("type" => "success", "description" => "Nominación retirada.", "title" => "Eliminado");
        } else {
            $_SESSION['message'] = array("type" => "error", "description" => "Error al eliminar.", "title" => "Error");
        }
    }
    header('Location: ../../../views/panel/nominaciones/index.php');
?>