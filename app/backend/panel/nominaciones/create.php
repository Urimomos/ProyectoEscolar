<?php
    require_once '../../../models/nominaciones/Tabla_nominaciones.php';
    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        if(isset($_POST["id_categoria"]) && isset($_POST["tipo"])){
            
            $id_cat = intval($_POST["id_categoria"]);
            $tipo = $_POST["tipo"];
            
            $id_artista = ($tipo == 'artista' && !empty($_POST["id_artista"])) ? intval($_POST["id_artista"]) : null;
            $id_album = ($tipo == 'album' && !empty($_POST["id_album"])) ? intval($_POST["id_album"]) : null;

            if($id_artista || $id_album){
                $data = array(
                    "id_categoria" => $id_cat,
                    "id_artista" => $id_artista,
                    "id_album" => $id_album
                );

                $tabla = new Tabla_nominaciones();
                if($tabla->createNominacion($data)){
                    $_SESSION['message'] = array("type" => "success", "description" => "Nominación registrada.", "title" => "¡Hecho!");
                } else {
                    $_SESSION['message'] = array("type" => "error", "description" => "Error al guardar.", "title" => "Error");
                }
            } else {
                $_SESSION['message'] = array("type" => "warning", "description" => "Debes seleccionar un Artista o un Álbum.", "title" => "Alerta");
            }
        }
    }
    header('Location: ../../../views/panel/nominaciones/index.php');
?>