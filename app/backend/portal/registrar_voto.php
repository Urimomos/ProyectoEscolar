<?php
    require_once '../../models/Tabla_votos.php';
    
    if (session_status() === PHP_SESSION_NONE) session_start();

    // Validar Sesión
    if(!isset($_SESSION["is_logged"]) || $_SESSION["is_logged"] == false){
        header("location: ../../../index.php");
        exit();
    }

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        if(isset($_POST["id_nominacion"]) && isset($_POST["id_categoria"])){
            
            $id_nominacion = intval($_POST["id_nominacion"]);
            $id_categoria = intval($_POST["id_categoria"]);
            $id_usuario = $_SESSION["id_usuario"];

            $model = new Tabla_votos();

            // Doble chequeo de seguridad (ya votó?)
            if(!$model->haVotado($id_nominacion, $id_usuario)){
                if($model->registrarVoto($id_nominacion, $id_usuario)){
                    // Éxito: volvemos a la categoría
                    header("Location: ../../views/portal/votar.php?categoria=$id_categoria&status=success");
                    exit();
                } else {
                    // Error BD
                    header("Location: ../../views/portal/votar.php?categoria=$id_categoria&status=error");
                    exit();
                }
            } else {
                // Ya había votado
                header("Location: ../../views/portal/votar.php?categoria=$id_categoria");
                exit();
            }
        }
    }
    
    // Si algo falla, volver al inicio
    header("Location: ../../views/portal/index.php");
?>