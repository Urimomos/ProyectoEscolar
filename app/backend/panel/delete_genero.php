<?php
    require_once '../../models/Tabla_generos.php';
    session_start();

    if(isset($_GET["id"])){
        $id = intval($_GET["id"]);
        $tabla = new Tabla_generos();
        
        if($tabla->deleteGenero($id)){
            $_SESSION['message'] = array("type" => "success", "description" => "Género eliminado.", "title" => "Éxito");
        } else {
            $_SESSION['message'] = array("type" => "error", "description" => "Error al eliminar.", "title" => "Error");
        }
    }
    header('Location: ../../views/panel/generos.php');
?>