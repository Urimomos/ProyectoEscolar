<?php
    // Ajustamos la ruta para llegar al modelo
    require_once '../../models/Tabla_usuarios.php';

    // Iniciar la sesión
    session_start();

    $message = '';
    $type = '';

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        $tabla_usuario = new Tabla_usuarios();

        if(isset($_POST["email"]) && isset($_POST["password"])){
            
            
            $email = filter_var($_POST["email"], FILTER_SANITIZE_EMAIL);
            $pass = $_POST["password"]; 
            $data = $tabla_usuario->validateUser($email, $pass);
            if (!empty($data) && is_object($data)) {
                
                if($data->estatus_usuario != 2){
                    $type = 'warning';
                    $message = 'El usuario está inactivo o deshabilitado.';
                    header('Location: ../../../login.php?error='.$message.'&type='.$type);
                    exit();
                }

                // 4. Guardar variables de sesión
                $_SESSION["is_logged"] = true;
                $_SESSION["id_usuario"] = $data->id_usuario; 
                $_SESSION["id_rol"] = $data->id_rol;         
                $_SESSION["email"] = $data->email_usuario;
                
                // Concatenamos nombre y apellido si existen
                $nombre = isset($data->nombre_usuario) ? $data->nombre_usuario : '';
                $apellido = isset($data->ap_usuario) ? $data->ap_usuario : '';
                $_SESSION["nickname"] = trim($nombre . ' ' . $apellido);
                
                $_SESSION["img"] = (empty($data->imagen_usuario)) ? (($data->sexo_usuario == 1) ? 'man.png' : 'woman.png' ) : $data->imagen_usuario;

                $_SESSION['message'] = array("type" => "info", "description" => "Bienvenido al sistema", "title" => "Inicio de sesión éxitoso");

                switch ($data->id_rol) {
                    case 749: // Admin
                    case 249: // Manager
                    case 379: // Artista
                        header('Location: ../../views/panel/dashboard.php');
                        break;
                    
                    case 599: // Audiencia
                        header('Location: ../../views/portal/index.php'); 
                        break;
                        
                    default:
                        // Fallback por seguridad
                        header('Location: ../../views/panel/dashboard.php'); 
                        break;
                }
                exit();

            } else {
                // Usuario no encontrado o clave incorrecta
                session_unset();
                session_destroy();

                $type = 'danger';
                $message = 'Correo electrónico o contraseña son incorrectas.';
                header('Location: ../../../login.php?error='.$message.'&type='.$type);
                exit();
            }
        } else {
            $type = 'warning';
            $message = 'Las credenciales de acceso son requeridas.';
            header('Location: ../../../login.php?error='.$message.'&type='.$type);
            exit();
        }
    } else {
        $type = 'warning';
        $message = 'Error al procesar los datos...';
        header('Location: ../../../login.php?error='.$message.'&type='.$type);
        exit();
    }
?>