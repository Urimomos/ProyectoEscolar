<?php
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';
    
    require_once '../../models/Tabla_canciones.php';
    require_once '../../models/Tabla_albumes.php';
    require_once '../../models/Tabla_generos.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php");
        exit();
    }

    if(!isset($_GET['id'])){ header("location: ./canciones.php"); exit(); }
    $id_cancion = intval($_GET['id']);

    // 1. Cargar Datos Canción
    $tabla_canciones = new Tabla_canciones();
    $cancion = $tabla_canciones->readGetCancion($id_cancion);

    if(!$cancion){ header("location: ./canciones.php"); exit(); }

    // 2. Cargar Géneros
    $tabla_generos = new Tabla_generos();
    $generos = $tabla_generos->readAllGeneros();

    // 3. Cargar Álbumes (Según Rol)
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
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Editar Canción</title>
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
                    <div class="col-sm-6"><h1>Editar Pista</h1></div>
                    <div class="col-sm-6"><?php echo mostrar_breadcrumb('Editar Canción', array(array('tarea'=>'Canciones','href'=>'./canciones.php'), array('tarea'=>'Editar','href'=>'#'))); ?></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card card-warning">
                            <div class="card-header"><h3 class="card-title">Modificar Datos</h3></div>
                            
                            <form action="../../backend/panel/update_cancion.php" method="post">
                                <input type="hidden" name="id_cancion" value="<?= $cancion->id_cancion ?>">
                                
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Álbum: <span class="text-danger">*</span></label>
                                        <select class="form-control" name="id_album" required>
                                            <?php foreach($lista_albumes as $alb): ?>
                                                <?php 
                                                    $selected = ($alb->id_album == $cancion->id_album) ? "selected" : "";
                                                    $info_extra = isset($alb->pseudonimo_artista) ? " - " . $alb->pseudonimo_artista : "";
                                                ?>
                                                <option value="<?= $alb->id_album ?>" <?= $selected ?>>
                                                    <?= $alb->titulo_album . $info_extra ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Título</label>
                                        <input type="text" name="nombre_cancion" class="form-control" value="<?= $cancion->nombre_cancion ?>" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Duración</label>
                                                <input type="time" name="duracion" class="form-control" step="1" value="<?= $cancion->duracion_cancion ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Género</label>
                                                <select class="form-control" name="id_genero" required>
                                                    <?php foreach($generos as $gen): ?>
                                                        <option value="<?= $gen->id_genero ?>" <?= ($gen->id_genero == $cancion->id_genero) ? 'selected' : '' ?>>
                                                            <?= $gen->nombre_genero ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Lanzamiento</label>
                                                <input type="date" name="fecha_lanzamiento" class="form-control" value="<?= $cancion->fecha_lanzamiento_cancion ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>URL Spotify</label>
                                                <input type="url" name="url_cancion" class="form-control" value="<?= $cancion->url_cancion ?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>URL YouTube</label>
                                                <input type="url" name="url_video" class="form-control" value="<?= $cancion->url_video_cancion ?>">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-footer text-right">
                                    <a href="./canciones.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-warning">Actualizar</button>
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