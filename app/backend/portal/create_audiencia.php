<?php
    // app/backend/portal/create_audiencia.php

    // Subimos 2 niveles para llegar a models (portal -> backend -> app -> models)
    // Ajusta si tu estructura de carpetas es diferente, pero esto debería funcionar
    require_once '../../models/Tabla_usuarios.php';

    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        // 1. Validar Contraseñas
        if($_POST["password"] != $_POST["repassword"]){
            $_SESSION['message'] = array("type" => "error", "description" => "Las contraseñas no coinciden.", "title" => "Error");
            header('Location: ../../views/portal/registro.php');
            exit();
        }

        // 2. Recoger datos
        $nombre = filter_var($_POST["nombre"], FILTER_SANITIZE_STRING);
        $ap = filter_var($_POST["ap_usuario"], FILTER_SANITIZE_STRING);
        $am = isset($_POST["am_usuario"]) ? filter_var($_POST["am_usuario"], FILTER_SANITIZE_STRING) : "";
        $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
        $sexo = $_POST["sexo"];
        $password = $_POST["password"]; // El modelo la encripta

        // 3. Preparar Array para el Modelo
        $data = array(
            "nombre_usuario" => $nombre,
            "ap_usuario" => $ap,
            "am_usuario" => $am,
            "sexo_usuario" => $sexo,
            "email_usuario" => $email,
            "password_usuario" => $password,
            "imagen_usuario" => "user.png", // Imagen por defecto
            "id_rol" => 599, // <--- ID ROL AUDIENCIA
            "estatus_usuario" => 2 // Activo
        );

        $tabla_usuario = new Tabla_usuarios();

        // 4. Crear Usuario
        if($tabla_usuario->createUser($data)){
            // Si se crea con éxito, lo mandamos al login principal con mensaje
            // Ojo: ruta relativa desde este archivo hacia el index raíz
            header('Location: ../../../login.php?error=Registro exitoso. Inicia sesión ahora.&type=success');
            exit();
        } else {
            $_SESSION['message'] = array("type" => "error", "description" => "El correo ya está registrado o hubo un error.", "title" => "Error BD");
            header('Location: ../../views/portal/registro.php');
            exit();
        }

    } else {
        header('Location: ../../views/portal/registro.php');
        exit();
    }
?>