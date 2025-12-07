<?php
    // app/backend/panel/create_user.php

    require_once '../../models/Tabla_usuarios.php';

    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        $tabla_usuario = new Tabla_usuarios();

        // 1. Validamos que vengan los datos obligatorios
        if(isset($_POST["nombre"]) && isset($_POST["apellido_paterno"]) && 
           isset($_POST["email"]) && isset($_POST["password"]) && isset($_POST["rol"])) {

            // 2. Validar que las contraseñas coincidan
            if($_POST["password"] != $_POST["repassword"]){
                $_SESSION['message'] = array(
                    "type" => "warning", 
                    "description" => "Las contraseñas no coinciden. Inténtalo de nuevo.",
                    "title" => "Error de Validación"
                );
                header('Location: ../../views/panel/usuario_nuevo.php');
                exit();
            }

            // Recogemos y sanitizamos datos básicos
            $name = filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
            $ap = filter_var($_POST["apellido_paterno"], FILTER_SANITIZE_STRING);
            $am = isset($_POST["apellido_materno"]) ? filter_var($_POST["apellido_materno"], FILTER_SANITIZE_STRING) : null;
            $sexo = isset($_POST["sexo"]) ? $_POST["sexo"] : 1; // 1 por defecto
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $pass = $_POST["password"]; // Se envía plana, el Modelo la encripta
            $rol = $_POST["rol"];

            // 3. Procesamiento de Imagen (Con nombre único para no sobreescribir)
            $file_name = NULL;
            
            if(isset($_FILES["foto_perfil"]) && !empty($_FILES["foto_perfil"]["name"])){
                $img = $_FILES["foto_perfil"];
                $temp = explode(".", $img["name"]);
                $exten = strtolower(end($temp)); // Convertir a minúsculas para validar
                
                $allowed_ext = array("jpg", "jpeg", "png", "gif");

                if(in_array($exten, $allowed_ext)){
                    // Generamos nombre único: usuario_TIMESTAMP_RANDOM.jpg
                    $new_name = "user_" . time() . "_" . rand(100,999) . "." . $exten;
                    $path = "../../../recursos/img/users/" . $new_name;

                    if(move_uploaded_file($img['tmp_name'], $path)){
                        $file_name = $new_name;
                    }
                } else {
                    $_SESSION['message'] = array(
                        "type" => "error", 
                        "description" => "Formato de imagen no válido. Solo JPG, PNG o GIF.",
                        "title" => "Error de Archivo"
                    );
                    header('Location: ../../views/panel/usuario_nuevo.php');
                    exit();
                }
            }

            // 4. Preparamos el array para el Modelo
            // IMPORTANTE: Agregamos "estatus_usuario" => 2 para que nazca Activo
            $data = array(
                "nombre_usuario" => $name,
                "ap_usuario" => $ap,
                "am_usuario" => $am,
                "sexo_usuario" => $sexo,
                "email_usuario" => $email,
                "password_usuario" => $pass, // El modelo aplicará SHA256
                "imagen_usuario" => $file_name,
                "id_rol" => $rol,
                "estatus_usuario" => 2 // <--- VITAL: Usuario habilitado por defecto
            );

            // 5. Insertamos en BD
            if($tabla_usuario->createUser($data)){
                $_SESSION['message'] = array(
                    "type" => "success", 
                    "description" => "El usuario ha sido registrado correctamente.",
                    "title" => "¡Registro Exitoso!"
                );
                header('Location: ../../views/panel/usuarios.php');
                exit();
            } else {
                // Error de BD (probablemente email duplicado u otro constraint)
                $_SESSION['message'] = array(
                    "type" => "error", 
                    "description" => "No se pudo registrar el usuario. Verifique si el correo ya existe.",
                    "title" => "Error de Base de Datos"
                );
                header('Location: ../../views/panel/usuario_nuevo.php');
                exit();
            }

        } else {
            $_SESSION['message'] = array(
                "type" => "warning", 
                "description" => "Todos los campos obligatorios deben ser llenados.",
                "title" => "Campos Faltantes"
            );
            header('Location: ../../views/panel/usuario_nuevo.php');
            exit();
        }

    } else {
        header('Location: ../../views/panel/usuarios.php');
        exit();
    }
?>