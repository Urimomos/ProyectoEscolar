<?php 
    // app/backend/panel/delete_user.php

    require_once '../../models/Tabla_usuarios.php';

    session_start();

    // Verificamos que el ID venga en la URL
    if(isset($_GET['id'])){
        
        $id_usuario = filter_var($_GET['id'], FILTER_VALIDATE_INT);

        // VALIDACIÓN DE SEGURIDAD 1: No borrar al usuario actual
        if($id_usuario == $_SESSION['id_usuario']){
            $_SESSION['message'] = array(
                "type" => "error", 
                "description" => "No puedes eliminar tu propia cuenta mientras estás en sesión.",
                "title" => "Acción Denegada"
            );
            header('Location: ../../views/panel/usuarios.php');
            exit();
        }

        $tabla_usuario = new Tabla_usuarios();
        
        // Obtenemos los datos del usuario para borrar su imagen si tiene
        $user = $tabla_usuario->readGetUser($id_usuario);

        if(!empty($user)){
            
            // BORRAR IMAGEN FÍSICA SI EXISTE
            if(!empty($user->imagen_usuario)){
                $ruta_imagen = '../../../recursos/img/users/' . $user->imagen_usuario;
                if(file_exists($ruta_imagen)){
                    unlink($ruta_imagen); // Borra el archivo físico
                }
            }

            // BORRAR REGISTRO DE LA BD
            if($tabla_usuario->deleteUser($id_usuario)){
                $_SESSION['message'] = array(
                    "type" => "success", 
                    "description" => "El usuario y sus archivos han sido eliminados correctamente.",
                    "title" => "¡Eliminado!"
                );
            } else {
                $_SESSION['message'] = array(
                    "type" => "error", 
                    "description" => "No se pudo eliminar el registro de la base de datos.",
                    "title" => "Error BD"
                );
            }

        } else {
            $_SESSION['message'] = array(
                "type" => "warning", 
                "description" => "El usuario que intentas eliminar no existe.",
                "title" => "Usuario no encontrado"
            );
        }
        
        header('Location: ../../views/panel/usuarios.php');
        exit();

    } else {
        // Si intentan entrar directo sin ID
        header('Location: ../../views/panel/usuarios.php');
        exit();
    }
?>