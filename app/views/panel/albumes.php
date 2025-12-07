<?php
    // Importar librerias y helpers
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';

    // Importar Modelos
    require_once '../../models/Tabla_albumes.php';

    // Validar Sesión
    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    $tabla_albumes = new Tabla_albumes();
    $albumes = array();
    $es_admin = ($_SESSION['id_rol'] == 749);
    $nombre_artista_actual = "";

    // --- LÓGICA DE ROLES ---
    if($es_admin){
        // El admin ve todo
        $albumes = $tabla_albumes->readAllAlbumes();
    } 
    else {
        // Si es Artista o Manager, buscamos su ID de Artista basado en su Usuario
        // Usamos una conexión rápida aquí para resolver la identidad
        $pdo = new Connect();
        $conn = $pdo->connect;
        
        $sql = "SELECT id_artista, pseudonimo_artista FROM artistas WHERE id_usuario = :id_user LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id_user' => $_SESSION['id_usuario']]);
        $mi_perfil_artista = $stmt->fetch(PDO::FETCH_OBJ);

        if($mi_perfil_artista){
            $nombre_artista_actual = $mi_perfil_artista->pseudonimo_artista;
            $albumes = $tabla_albumes->readAlbumesByArtista($mi_perfil_artista->id_artista);
        } else {
            // Es un usuario con rol de artista pero sin ficha creada aún
            $albumes = array(); 
        }
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Discografía</title>
    
    <link rel="icon" href="../../../recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/toastr/toastr.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/datatables-responsive/css/responsive.bootstrap4.min.css">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
                <li class="nav-item d-none d-sm-inline-block"><a href="./dashboard.php" class="nav-link">Inicio</a></li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../../backend/panel/liberate_user.php" title="Cerrar Sesión">
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </li>
            </ul>
        </nav>

        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="./dashboard.php" class="brand-link">
                <img src="../../../recursos/img/system/mtv-logo.jpg" alt="Logo" class="brand-image elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">MTV Awards</span>
            </a>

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

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <?= mostrar_menu_lateral("ALBUMES") ?>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>
                                Catálogo de Álbumes 
                                <?= (!$es_admin && !empty($nombre_artista_actual)) ? "<small>de $nombre_artista_actual</small>" : "" ?>
                            </h1>
                        </div>
                        <div class="col-sm-6">
                            <?php
                                $breadcrumb = array(
                                    array('tarea' => 'Gestión Musical', 'href' => '#'),
                                    array('tarea' => 'Álbumes', 'href' => '#')
                                );    
                                echo mostrar_breadcrumb('Álbumes', $breadcrumb); 
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="card card-outline card-purple">
                    <div class="card-header">
                        <h3 class="card-title">Discografía Registrada</h3>
                        <div class="card-tools">
                            <?php if($es_admin || !empty($nombre_artista_actual)): ?>
                                <a href="./album_nuevo.php" class="btn btn-dark btn-sm">
                                    <i class="fas fa-plus"></i> Nuevo Álbum
                                </a>
                            <?php else: ?>
                                <span class="badge badge-warning">Debes completar tu perfil de Artista primero</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <table id="table-albumes" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th style="width: 80px">Carátula</th>
                                    <th>Información del Álbum</th>
                                    
                                    <?php if($es_admin): ?> <th>Artista</th> <?php endif; ?>
                                    
                                    <th>Género</th>
                                    <th>Lanzamiento</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    if(!empty($albumes)){
                                        $count = 0;
                                        foreach ($albumes as $album) {
                                            $count++;
                                            
                                            // Ruta de imagen (según tu Tree es recursos/img/album/)
                                            $ruta_img = '../../../recursos/img/album/' . $album->imagen_album;
                                            
                                            if (!empty($album->imagen_album) && file_exists($ruta_img)) {
                                                $img = $ruta_img;
                                            } else {
                                                $img = '../../../recursos/img/system/album.png'; // Imagen por defecto si falta
                                            }

                                            // Estatus
                                            if($album->estatus_album == 2){
                                                $badge = '<span class="badge badge-success">Publicado</span>';
                                                $btn_estatus = '<a href="../../backend/panel/estatus_album.php?id='.$album->id_album.'&estatus=-1" class="btn btn-outline-secondary btn-xs" title="Ocultar"><i class="fas fa-eye-slash"></i></a>';
                                            } else {
                                                $badge = '<span class="badge badge-secondary">Oculto</span>';
                                                $btn_estatus = '<a href="../../backend/panel/estatus_album.php?id='.$album->id_album.'&estatus=2" class="btn btn-success btn-xs" title="Publicar"><i class="fas fa-eye"></i></a>';
                                            }
                                ?>
                                    <tr>
                                        <td><?= $count ?></td>
                                        <td class="text-center">
                                            <img src="<?= $img ?>" class="elevation-2" style="width: 60px; height: 60px; object-fit: cover; border-radius: 4px;" alt="Carátula">
                                        </td>
                                        <td>
                                            <strong><?= $album->titulo_album ?></strong><br>
                                            <small class="text-muted"><?= substr($album->descripcion_album, 0, 50) ?>...</small>
                                        </td>

                                        <?php if($es_admin): ?> 
                                            <td><a href="./artistas.php"><?= $album->pseudonimo_artista ?></a></td> 
                                        <?php endif; ?>

                                        <td><span class="badge badge-info"><?= $album->nombre_genero ?></span></td>
                                        <td><?= date("d/m/Y", strtotime($album->fecha_lanzamiento_album)) ?></td>
                                        <td class="text-center"><?= $badge ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="./canciones.php?id_album=<?= $album->id_album ?>" class="btn btn-primary btn-xs" title="Ver Canciones">
                                                    <i class="fas fa-music"></i>
                                                </a>

                                                <?= $btn_estatus ?>
                                                
                                                <a href="./album_detalles.php?id=<?= $album->id_album ?>" class="btn btn-warning btn-xs text-white" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <a href="../../backend/panel/delete_album.php?id=<?= $album->id_album ?>" class="btn btn-danger btn-xs" title="Eliminar" onclick="return confirm('¿Borrar este álbum y todas sus canciones?');">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php
                                        } // end foreach
                                    } // end if !empty
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>

        <footer class="main-footer">
            <div class="float-right d-none d-sm-block"><b>Versión</b> 1.0.0</div>
            <strong>Copyright &copy; 2025 MTV Awards.</strong>
        </footer>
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
            $('#table-albumes').DataTable({
                "paging": true, "lengthChange": false, "searching": true,
                "ordering": true, "info": true, "autoWidth": false, "responsive": true,
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json" }
            });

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