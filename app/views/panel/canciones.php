<?php
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';
    require_once '../../models/Tabla_canciones.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    $tabla_canciones = new Tabla_canciones();
    $canciones = array();
    $filtro_titulo = "Catálogo Completo";
    
    // --- LÓGICA DE FILTRADO ---
    if(isset($_GET['id_album'])){
        $id_album = intval($_GET['id_album']);
        $canciones = $tabla_canciones->readCancionesByAlbum($id_album);
        if(!empty($canciones)){
            $filtro_titulo = "Pistas del álbum: " . $canciones[0]->titulo_album;
        }
    }
    else if($_SESSION['id_rol'] == 749){ // Admin
        $canciones = $tabla_canciones->readAllCanciones();
    }
    else { // Artista/Manager
        $pdo = new Connect();
        $conn = $pdo->connect;
        $stmt = $conn->prepare("SELECT id_artista FROM artistas WHERE id_usuario = :id LIMIT 1");
        $stmt->execute([':id' => $_SESSION['id_usuario']]);
        $art = $stmt->fetch(PDO::FETCH_OBJ);
        
        if($art){
            $canciones = $tabla_canciones->readCancionesByArtista($art->id_artista);
            $filtro_titulo = "Mis Pistas";
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Canciones</title>
    <link rel="icon" href="../../../recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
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
             <?php
    // 1. Imagen por defecto
                $img_perfil_url = BASE_URL . "recursos/img/users/user.png"; 
                
                if(isset($_SESSION["img"]) && !empty($_SESSION["img"])){
                    $foto_sess = $_SESSION["img"];
                    // Rutas Físicas
                    $ruta_fisica_u = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $foto_sess;
                    $ruta_fisica_a = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $foto_sess;
                
                    // Verificar dónde existe
                    if(file_exists($ruta_fisica_u)){
                        $img_perfil_url = BASE_URL . "recursos/img/users/" . $foto_sess;
                    } elseif(file_exists($ruta_fisica_a)){
                        $img_perfil_url = BASE_URL . "recursos/img/artistas/" . $foto_sess;
                    }
                }
            ?>
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
              <div class="image">
                    <img src="<?= $img_perfil_url ?>" class="img-circle elevation-2" style="width: 35px; height: 35px; object-fit: cover;" alt="User Image">
                </div>
                <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
            </div>
            <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"><?= mostrar_menu_lateral("CANCIONES") ?></ul></nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Biblioteca Musical</h1></div>
                    <div class="col-sm-6"><?php echo mostrar_breadcrumb('Canciones', array(array('tarea'=>'Gestión Musical','href'=>'#'), array('tarea'=>'Canciones','href'=>'#'))); ?></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="card card-outline card-danger">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-list"></i> <?= $filtro_titulo ?></h3>
                    <div class="card-tools">
                        <?php $param_album = isset($_GET['id_album']) ? "?id_album=".$_GET['id_album'] : ""; ?>
                        <a href="./cancion_nueva.php<?= $param_album ?>" class="btn btn-danger btn-sm"><i class="fas fa-music"></i> Nueva Canción</a>
                    </div>
                </div>
                
                <div class="card-body">
                    <table id="table-canciones" class="table table-bordered table-striped table-hover">
                        <thead>
                            <tr>
                                <th style="width: 10px">#</th>
                                <th>Título</th>
                                <th>Álbum / Artista</th>
                                <th>Duración</th>
                                <th>Género</th>
                                <th>Recursos</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!empty($canciones)): $count=0; foreach($canciones as $track): $count++; ?>
                                <tr>
                                    <td><?= $count ?></td>
                                    <td><strong><?= $track->nombre_cancion ?></strong></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <?php $img_alb = !empty($track->imagen_album) ? "../../../recursos/img/album/".$track->imagen_album : "../../../recursos/img/system/album.png"; ?>
                                            <img src="<?= $img_alb ?>" class="mr-2" style="width: 30px; height: 30px; border-radius: 3px;">
                                            <div><?= $track->titulo_album ?><br><small class="text-muted"><?= $track->pseudonimo_artista ?></small></div>
                                        </div>
                                    </td>
                                    <td><?= $track->duracion_cancion ?></td>
                                    <td><span class="badge badge-light"><?= $track->nombre_genero ?></span></td>
                                    <td class="text-center">
                                        <?php if(!empty($track->url_cancion)): ?><a href="<?= $track->url_cancion ?>" target="_blank" class="text-success mr-2"><i class="fab fa-spotify"></i></a><?php endif; ?>
                                        <?php if(!empty($track->url_video_cancion)): ?><a href="<?= $track->url_video_cancion ?>" target="_blank" class="text-danger"><i class="fab fa-youtube"></i></a><?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="./cancion_detalles.php?id=<?= $track->id_cancion ?>" class="btn btn-xs btn-warning text-white" title="Editar"><i class="fas fa-edit"></i></a>
                                            <a href="../../backend/panel/delete_cancion.php?id=<?= $track->id_cancion ?>" class="btn btn-xs btn-danger" onclick="return confirm('¿Eliminar esta canción?');" title="Eliminar"><i class="fas fa-trash"></i></a>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </section>
    </div>
    <footer class="main-footer"><div class="float-right d-none d-sm-block"><b>Versión</b> 1.0.0</div><strong>Copyright © 2025 MTV Awards.</strong></footer>
</div>
<script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
<script>
    $(function () {
        $('#table-canciones').DataTable({ "responsive": true, "autoWidth": false, "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json" } });
        <?php if(isset($_SESSION['message'])){ if(function_exists('mostrar_alerta_mensaje')){ echo mostrar_alerta_mensaje($_SESSION['message']["type"], $_SESSION['message']["description"],$_SESSION['message']["title"]); } unset($_SESSION['message']); } ?>
    });
</script>
</body>
</html>