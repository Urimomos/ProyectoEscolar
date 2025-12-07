<?php
    require_once '../../models/Tabla_canciones.php';
    session_start();

    if($_SERVER["REQUEST_METHOD"] == "POST"){
        
        if(isset($_POST["id_cancion"]) && isset($_POST["nombre_cancion"])){

            $tabla = new Tabla_canciones();
            
            $id = intval($_POST["id_cancion"]);
            $id_album = intval($_POST["id_album"]);
            $nombre = filter_var($_POST["nombre_cancion"], FILTER_SANITIZE_STRING);
            $duracion = $_POST["duracion"];
            $id_genero = intval($_POST["id_genero"]);
            $fecha = $_POST["fecha_lanzamiento"];
            
            $url_cancion = isset($_POST["url_cancion"]) ? filter_var($_POST["url_cancion"], FILTER_SANITIZE_URL) : "";
            $url_video = isset($_POST["url_video"]) ? filter_var($_POST["url_video"], FILTER_SANITIZE_URL) : "";

            $data = array(
                "nombre_cancion" => $nombre,
                "fecha_lanzamiento_cancion" => $fecha,
                "duracion_cancion" => $duracion,
                "url_cancion" => $url_cancion,
                "url_video_cancion" => $url_video,
                "id_album" => $id_album,
                "id_genero" => $id_genero
            );

            if($tabla->updateCancion($id, $data)){
                $_SESSION['message'] = array("type" => "success", "description" => "Datos de la canción actualizados.", "title" => "Actualizado");
            } else {
                $_SESSION['message'] = array("type" => "error", "description" => "No se pudo actualizar la canción.", "title" => "Error");
            }
            
            header('Location: ../../views/panel/canciones.php');
            exit();

        } else {
            header('Location: ../../views/panel/canciones.php');
            exit();
        }
    } else {
        header('Location: ../../views/panel/canciones.php');
        exit();
    }
?>