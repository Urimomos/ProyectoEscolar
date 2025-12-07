<?php
    // app/backend/panel/update_artista.php

    require_once '../../models/Tabla_usuarios.php';
    require_once '../../models/Tabla_artistas.php';

    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        // Verificamos IDs obligatorios
        if(isset($_POST["id_artista"]) && isset($_POST["id_usuario"])){

            $id_artista = intval($_POST["id_artista"]);
            $id_usuario = intval($_POST["id_usuario"]);
            $tabla_usuario = new Tabla_usuarios();
            $tabla_artista = new Tabla_artistas();

            // 1. RECOLECCIÓN DE DATOS
            $nombre = filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
            $ap = filter_var($_POST["ap_usuario"], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $sexo = isset($_POST["sexo"]) ? $_POST["sexo"] : 1;
            
            $pseudonimo = filter_var($_POST["pseudonimo"], FILTER_SANITIZE_STRING);
            $nacionalidad = filter_var($_POST["nacionalidad"], FILTER_SANITIZE_STRING);
            $id_genero = intval($_POST["id_genero"]);
            $biografia = filter_var($_POST["biografia"], FILTER_SANITIZE_STRING);

            // 2. LOGICA DE IMAGEN
            $file_name = $_POST["img_actual"]; // Por defecto mantenemos la actual
            
            if(isset($_FILES["foto_perfil"]) && !empty($_FILES["foto_perfil"]["name"])){
                $img = $_FILES["foto_perfil"];
                $temp = explode(".", $img["name"]);
                $exten = strtolower(end($temp));
                
                if(in_array($exten, array("jpg", "jpeg", "png", "webp"))){
                    $new_name = "art_" . time() . "_" . rand(100,999) . "." . $exten;
                    $path = "../../../recursos/img/users/" . $new_name;
                    
                    if(move_uploaded_file($img['tmp_name'], $path)){
                        // Si subió bien, borramos la vieja si existe y no es default
                        if(!empty($file_name) && file_exists("../../../recursos/img/users/" . $file_name) && $file_name != "user.png"){
                            unlink("../../../recursos/img/users/" . $file_name);
                        }
                        $file_name = $new_name; // Actualizamos variable
                    }
                }
            }

            // 3. ACTUALIZAR USUARIO
            $data_user = array(
                "nombre_usuario" => $nombre,
                "ap_usuario" => $ap,
                "sexo_usuario" => $sexo,
                "email_usuario" => $email,
                "imagen_usuario" => $file_name
            );

            // Solo agregamos pass si el usuario escribió algo
            if(!empty($_POST["password"])){
                $data_user["password_usuario"] = $_POST["password"]; // El modelo encriptará
            }

            $updateUser = $tabla_usuario->updateUser($id_usuario, $data_user);

            // 4. ACTUALIZAR ARTISTA
            $data_artista = array(
                "pseudonimo_artista" => $pseudonimo,
                "nacionalidad_artista" => $nacionalidad,
                "biografia_artista" => $biografia,
                "id_genero" => $id_genero
            );

            $updateArtista = $tabla_artista->updateArtista($id_artista, $data_artista);

            if($updateUser || $updateArtista){
                $_SESSION['message'] = array(
                    "type" => "success", 
                    "description" => "La información del artista ha sido actualizada.",
                    "title" => "¡Actualización Exitosa!"
                );
                header('Location: ../../views/panel/artistas.php');
                exit();
            } else {
                $_SESSION['message'] = array(
                    "type" => "info", 
                    "description" => "No se detectaron cambios o hubo un error interno.",
                    "title" => "Sin Cambios"
                );
                header('Location: ../../views/panel/artistas.php');
                exit();
            }

        } else {
            header('Location: ../../views/panel/artistas.php');
            exit();
        }

    } else {
        header('Location: ../../views/panel/artistas.php');
        exit();
    }
?>