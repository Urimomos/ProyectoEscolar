<?php 
    // app/backend/panel/estatus_user.php

    require_once '../../models/Tabla_usuarios.php';

    session_start();

    // Verificamos que vengan los parámetros
    if(isset($_GET['id']) && isset($_GET['estatus'])){
        
        // 1. Sanitizamos las entradas
        $id = filter_var($_GET['id'], FILTER_VALIDATE_INT);
        $estatus = filter_var($_GET['estatus'], FILTER_VALIDATE_INT);

        // 2. Validación de Seguridad:
        // Solo permitimos 2 (Habilitar) y -1 (Deshabilitar) según tu base de datos
        if($estatus !== 2 && $estatus !== -1){
            $_SESSION['message'] = array(
                "type" => "error", 
                "description" => "El valor del estatus no es válido.",
                "title" => "Error de Seguridad"
            );
            header('Location: ../../views/panel/usuarios.php');
            exit();
        }

        // Instancia del modelo
        $tabla_usuario = new Tabla_usuarios();

        // 3. Ejecutamos la actualización
        // Pasamos el array con el nombre exacto de la columna en la BD: 'estatus_usuario'
        if($tabla_usuario->updateUser($id, array('estatus_usuario' => $estatus))){
            
            // Definimos el texto del mensaje según la acción
            $accion = ($estatus == 2) ? "habilitado" : "suspendido";

            $_SESSION['message'] = array(
                "type" => "success", 
                "description" => "El usuario ha sido $accion correctamente.",
                "title" => "¡Estatus Actualizado!"
            );
            
            header('Location: ../../views/panel/usuarios.php');
            exit();

        } else {
            $_SESSION['message'] = array(
                "type" => "warning", 
                "description" => "No se pudo actualizar el registro en la base de datos.",
                "title" => "Error interno"
            );
            header('Location: ../../views/panel/usuarios.php');
            exit();
        }

    } else {
        // Si faltan parámetros
        $_SESSION['message'] = array(
            "type" => "error", 
            "description" => "Faltan identificadores para procesar la solicitud.",
            "title" => "Error"
        );

        header('Location: ../../views/panel/usuarios.php');
        exit();
    }
?>