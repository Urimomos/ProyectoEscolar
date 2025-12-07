<?php
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';
    require_once '../../models/Tabla_generos.php';
    require_once '../../models/Tabla_albumes.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    $tabla_generos = new Tabla_generos();
    $generos = $tabla_generos->readAllGeneros();

    $tabla_albumes = new Tabla_albumes();
    $lista_albumes = array();
    $es_admin = ($_SESSION['id_rol'] == 749);

    if($es_admin){
        $lista_albumes = $tabla_albumes->readAllAlbumes();
    } else {
        $pdo = new Connect();
        $conn = $pdo->connect;
        $stmt = $conn->prepare("SELECT id_artista FROM artistas WHERE id_usuario = :id LIMIT 1");
        $stmt->execute([':id' => $_SESSION['id_usuario']]);
        $mi_perfil = $stmt->fetch(PDO::FETCH_OBJ);
        if($mi_perfil){
            $lista_albumes = $tabla_albumes->readAlbumesByArtista($mi_perfil->id_artista);
        }
    }

    $album_preseleccionado = isset($_GET['id_album']) ? intval($_GET['id_album']) : 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Nueva Canción</title>
    <link rel="icon" href="../../../recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/toastr/toastr.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li></ul>
        <ul class="navbar-nav ml-auto"><li class="nav-item"><a class="nav-link" href="../../backend/panel/liberate_user.php"><i class="fas fa-sign-out-alt"></i></a></li></ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="./dashboard.php" class="brand-link"><img src="../../../recursos/img/system/mtv-logo.jpg" class="brand-image elevation-3" style="opacity: .8"><span class="brand-text font-weight-light">MTV Awards</span></a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image"><img src="../../../recursos/img/users/<?= $_SESSION["img"] ?>" class="img-circle elevation-2"></div>
                <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
            </div>
            <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"><?= mostrar_menu_lateral("CANCIONES") ?></ul></nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Subir Nueva Pista</h1></div>
                    <div class="col-sm-6"><?php echo mostrar_breadcrumb('Nueva Canción', array(array('tarea'=>'Canciones','href'=>'./canciones.php'), array('tarea'=>'Nueva','href'=>'#'))); ?></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card card-danger">
                            <div class="card-header"><h3 class="card-title">Detalles del Track</h3></div>
                            
                            <form action="../../backend/panel/create_cancion.php" method="post">
                                <div class="card-body">
                                    
                                    <div class="form-group">
                                        <label>Pertenece al Álbum: <span class="text-danger">*</span></label>
                                        <select class="form-control" name="id_album" required>
                                            <option value="">-- Seleccionar Álbum --</option>
                                            <?php foreach($lista_albumes as $alb): ?>
                                                <?php 
                                                    $selected = ($alb->id_album == $album_preseleccionado) ? "selected" : "";
                                                    $info_extra = isset($alb->pseudonimo_artista) ? " - " . $alb->pseudonimo_artista : "";
                                                ?>
                                                <option value="<?= $alb->id_album ?>" <?= $selected ?>>
                                                    <?= $alb->titulo_album . $info_extra ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Título de la Canción <span class="text-danger">*</span></label>
                                        <input type="text" name="nombre_cancion" class="form-control" placeholder="Ej: Blinding Lights" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Duración <span class="text-danger">*</span></label>
                                                <input type="time" name="duracion" class="form-control" step="1" value="00:03:00" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Género <span class="text-danger">*</span></label>
                                                <select class="form-control" name="id_genero" required>
                                                    <option value="">-- Seleccionar --</option>
                                                    <?php foreach($generos as $gen): ?>
                                                        <option value="<?= $gen->id_genero ?>"><?= $gen->nombre_genero ?></option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Lanzamiento <span class="text-danger">*</span></label>
                                                <input type="date" name="fecha_lanzamiento" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>URL Spotify (Opcional)</label>
                                                <input type="url" name="url_cancion" class="form-control" placeholder="https://open.spotify.com/...">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>URL YouTube (Opcional)</label>
                                                <input type="url" name="url_video" class="form-control" placeholder="https://youtube.com/...">
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer text-right">
                                    <a href="./canciones.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-danger">Guardar Canción</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
    <footer class="main-footer"><div class="float-right d-none d-sm-block"><b>Versión</b> 1.0.0</div><strong>Copyright © 2025 MTV Awards.</strong></footer>
</div>
<script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
<script>
    $(function () {
        <?php 
            if(isset($_SESSION['message'])){
                if(function_exists('mostrar_alerta_mensaje')){
                    echo mostrar_alerta_mensaje($_SESSION['message']["type"], $_SESSION['message']["description"],$_SESSION['message']["title"]);
                }
                unset($_SESSION['message']);         
            }
        ?>
    });
</script>
</body>
</html>