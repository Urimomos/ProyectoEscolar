<?php
    require_once '../../models/Tabla_usuarios.php';
    require_once '../../models/Tabla_artistas.php';
    session_start();

    // Seguridad extra: verificar que quien envía el form es quien dice ser
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        // Verificar que el ID de usuario del form coincida con la sesión (evitar hackeos)
        if($_POST["id_usuario"] != $_SESSION["id_usuario"]){
            die("Acceso no autorizado.");
        }

        $id_artista = intval($_POST["id_artista"]);
        $id_usuario = intval($_POST["id_usuario"]);
        
        $tabla_usuario = new Tabla_usuarios();
        $tabla_artista = new Tabla_artistas();

        // Recolección
        $pseudonimo = filter_var($_POST["pseudonimo"], FILTER_SANITIZE_STRING);
        $nacionalidad = filter_var($_POST["nacionalidad"], FILTER_SANITIZE_STRING);
        $id_genero = intval($_POST["id_genero"]);
        $biografia = filter_var($_POST["biografia"], FILTER_SANITIZE_STRING);

        // Lógica de Imagen
        $file_name = $_POST["img_actual"];
        if(isset($_FILES["foto_perfil"]) && !empty($_FILES["foto_perfil"]["name"])){
            $img = $_FILES["foto_perfil"];
            $ext = strtolower(pathinfo($img["name"], PATHINFO_EXTENSION));
            if(in_array($ext, ["jpg","jpeg","png","webp"])){
                $new_name = "art_" . time() . "_" . rand(100,999) . "." . $ext;
                // Guardamos en la carpeta 'users' que es la estándar para nuevos registros
                $path = "../../../recursos/img/users/" . $new_name;
                if(move_uploaded_file($img['tmp_name'], $path)){
                    $file_name = $new_name;
                    // Actualizamos la foto en sesión para que se vea reflejado al instante en el sidebar
                    $_SESSION['img'] = $new_name;
                }
            }
        }

        // Update Usuario (Solo foto y password, no permitimos cambiar email/nombre por seguridad aquí)
        $data_user = array("imagen_usuario" => $file_name);
        if(!empty($_POST["password"])){
            $data_user["password_usuario"] = $_POST["password"];
        }
        $tabla_usuario->updateUser($id_usuario, $data_user);

        // Update Artista
        $data_artista = array(
            "pseudonimo_artista" => $pseudonimo,
            "nacionalidad_artista" => $nacionalidad,
            "biografia_artista" => $biografia,
            "id_genero" => $id_genero
        );
        $tabla_artista->updateArtista($id_artista, $data_artista);

        $_SESSION['message'] = array("type" => "success", "description" => "Perfil actualizado correctamente.", "title" => "Guardado");
        header('Location: ../../views/panel/perfil.php');
        exit();

    } else {
        header('Location: ../../views/panel/dashboard.php');
        exit();
    }
?>