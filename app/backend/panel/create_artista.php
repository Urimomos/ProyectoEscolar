<?php
    // app/backend/panel/create_artista.php

    require_once '../../models/Tabla_usuarios.php';
    require_once '../../models/Tabla_artistas.php';
    require_once '../../config/Connect.php'; // Para acceder a PDO si necesitamos consultas extra

    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        // Verificamos campos obligatorios de ambas tablas
        if(isset($_POST["pseudonimo"]) && isset($_POST["nacionalidad"]) && isset($_POST["id_genero"]) &&
           isset($_POST["nombre"]) && isset($_POST["email"]) && isset($_POST["password"])) {

            $tabla_usuario = new Tabla_usuarios();
            $tabla_artista = new Tabla_artistas();

            // ----------------------------------------------------
            // 1. RECOLECCIÓN Y SANITIZACIÓN DE DATOS
            // ----------------------------------------------------
            
            // Datos Usuario
            $nombre = filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
            $ap = filter_var($_POST["ap_usuario"], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $pass = $_POST["password"]; 
            $sexo = isset($_POST["sexo"]) ? $_POST["sexo"] : 1;
            
            // Datos Artista
            $pseudonimo = filter_var($_POST["pseudonimo"], FILTER_SANITIZE_STRING);
            $nacionalidad = filter_var($_POST["nacionalidad"], FILTER_SANITIZE_STRING);
            $id_genero = filter_var($_POST["id_genero"], FILTER_VALIDATE_INT);
            $biografia = isset($_POST["biografia"]) ? filter_var($_POST["biografia"], FILTER_SANITIZE_STRING) : "";

            // ----------------------------------------------------
            // 2. PROCESAR IMAGEN (Se guarda como 'imagen_usuario')
            // ----------------------------------------------------
            $file_name = NULL;
            if(isset($_FILES["foto_perfil"]) && !empty($_FILES["foto_perfil"]["name"])){
                $img = $_FILES["foto_perfil"];
                $temp = explode(".", $img["name"]);
                $exten = strtolower(end($temp));
                
                if(in_array($exten, array("jpg", "jpeg", "png"))){
                    $new_name = "art_" . time() . "_" . rand(100,999) . "." . $exten;
                    // Guardamos en la misma carpeta de usuarios para simplificar
                    $path = "../../../recursos/img/users/" . $new_name;
                    if(move_uploaded_file($img['tmp_name'], $path)){
                        $file_name = $new_name;
                    }
                }
            }

            // ----------------------------------------------------
            // 3. INSERTAR USUARIO (ROL 379 = ARTISTA)
            // ----------------------------------------------------
            $data_user = array(
                "nombre_usuario" => $nombre,
                "ap_usuario" => $ap,
                "sexo_usuario" => $sexo,
                "email_usuario" => $email,
                "password_usuario" => $pass,
                "imagen_usuario" => $file_name,
                "id_rol" => 379, // ID fijo para Artista según PDF/SQL
                "estatus_usuario" => 2
            );

            if($tabla_usuario->createUser($data_user)){
                
                // ----------------------------------------------------
                // 4. RECUPERAR EL ID DEL USUARIO CREADO
                // ----------------------------------------------------
                // Como createUser devuelve bool, buscamos el ID por email
                $connClass = new Connect();
                $pdo = $connClass->connect;
                
                $stmt = $pdo->prepare("SELECT id_usuario FROM usuarios WHERE email_usuario = :email LIMIT 1");
                $stmt->execute([':email' => $email]);
                $user_recuperado = $stmt->fetch(PDO::FETCH_ASSOC);

                if($user_recuperado){
                    $id_usuario_nuevo = $user_recuperado['id_usuario'];

                    // ----------------------------------------------------
                    // 5. INSERTAR ARTISTA
                    // ----------------------------------------------------
                    $data_artista = array(
                        "pseudonimo_artista" => $pseudonimo,
                        "nacionalidad_artista" => $nacionalidad,
                        "biografia_artista" => $biografia,
                        "id_usuario" => $id_usuario_nuevo,
                        "id_genero" => $id_genero,
                        "estatus_artista" => 2 // Activo por defecto
                    );

                    if($tabla_artista->createArtista($data_artista)){
                        $_SESSION['message'] = array(
                            "type" => "success", 
                            "description" => "El Artista y su Usuario han sido registrados correctamente.",
                            "title" => "¡Artista Creado!"
                        );
                        header('Location: ../../views/panel/artistas.php');
                        exit();
                    } else {
                        // Falló insertar artista (Usuario huérfano, idealmente haríamos rollback)
                        $_SESSION['message'] = array(
                            "type" => "warning", 
                            "description" => "Usuario creado, pero hubo un error al crear la ficha de Artista.",
                            "title" => "Registro Parcial"
                        );
                        header('Location: ../../views/panel/artistas.php');
                        exit();
                    }

                } else {
                    $_SESSION['message'] = array("type" => "error", "description" => "Error al recuperar ID de usuario.", "title" => "Error Interno");
                    header('Location: ../../views/panel/artista_nuevo.php');
                    exit();
                }

            } else {
                $_SESSION['message'] = array(
                    "type" => "error", 
                    "description" => "No se pudo registrar el usuario. El correo podría estar duplicado.",
                    "title" => "Error Usuario"
                );
                header('Location: ../../views/panel/artista_nuevo.php');
                exit();
            }

        } else {
            $_SESSION['message'] = array("type" => "warning", "description" => "Faltan datos obligatorios.", "title" => "Alerta");
            header('Location: ../../views/panel/artista_nuevo.php');
            exit();
        }

    } else {
        header('Location: ../../views/panel/artistas.php');
        exit();
    }
?>