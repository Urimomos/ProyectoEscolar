<?php 
    // app/backend/panel/estatus_artista.php

    require_once '../../models/Tabla_artistas.php';

    session_start();

    // Verificamos que vengan los parámetros
    if(isset($_GET['id']) && isset($_GET['estatus'])){
        
        // 1. Sanitizamos las entradas
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $estatus = filter_var($_GET['estatus'], FILTER_VALIDATE_INT);

        // 2. Validación de Seguridad:
        // Solo permitimos 2 (Activo) y -1 (Retirado)
        if($estatus !== 2 && $estatus !== -1){
            $_SESSION['message'] = array(
                "type" => "error", 
                "description" => "El valor del estatus no es válido.",
                "title" => "Error de Seguridad"
            );
            header('Location: ../../views/panel/artistas.php');
            exit();
        }

        // Instancia del modelo
        $tabla_artista = new Tabla_artistas();

        // 3. Ejecutamos la actualización
        if($tabla_artista->updateArtista($id, array('estatus_artista' => $estatus))){
            
            $accion = ($estatus == 2) ? "activado" : "retirado";

            $_SESSION['message'] = array(
                "type" => "success", 
                "description" => "El artista ha sido $accion correctamente.",
                "title" => "¡Estatus Actualizado!"
            );
            
            header('Location: ../../views/panel/artistas.php');
            exit();

        } else {
            $_SESSION['message'] = array(
                "type" => "warning", 
                "description" => "No se pudo actualizar el registro en la base de datos.",
                "title" => "Error interno"
            );
            header('Location: ../../views/panel/artistas.php');
            exit();
        }

    } else {
        $_SESSION['message'] = array(
            "type" => "error", 
            "description" => "Faltan identificadores para procesar la solicitud.",
            "title" => "Error"
        );

        header('Location: ../../views/panel/artistas.php');
        exit();
    }
?>