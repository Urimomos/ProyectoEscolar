<?php
    require_once '../../models/Tabla_generos.php';
    session_start();

    if(isset($_POST["nombre"])){
        $nombre = filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
        $tabla = new Tabla_generos();
        
        if($tabla->createGenero($nombre)){
            $_SESSION['message'] = array("type" => "success", "description" => "Género agregado.", "title" => "Éxito");
        } else {
            $_SESSION['message'] = array("type" => "error", "description" => "Error al guardar.", "title" => "Error");
        }
    }
    header('Location: ../../views/panel/generos.php');
?>