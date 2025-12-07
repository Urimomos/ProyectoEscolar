<?php
    // Importar librerias y helpers
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';

    // Importar Modelo
    require_once '../../models/Tabla_artistas.php';

    // Validar Sesión
    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    // Instancia del Objeto y lectura de artistas
    $tabla_artistas = new Tabla_artistas();
    $artistas = $tabla_artistas->readAllArtistas();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Gestión de Artistas</title>
    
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
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
                </li>
                <li class="nav-item d-none d-sm-inline-block">
                    <a href="./dashboard.php" class="nav-link">Inicio</a>
                </li>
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
                <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                    <div class="image">
                        <img src="../../../recursos/img/users/<?= $_SESSION["img"] ?>" class="img-circle elevation-2" alt="User Image">
                    </div>
                    <div class="info">
                        <a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a>
                    </div>
                </div>

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                        <?= mostrar_menu_lateral("ARTISTAS") ?>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Catálogo de Artistas</h1>
                        </div>
                        <div class="col-sm-6">
                            <?php
                                $breadcrumb = array(
                                    array('tarea' => 'Gestión Musical', 'href' => '#'),
                                    array('tarea' => 'Artistas', 'href' => '#')
                                );    
                                echo mostrar_breadcrumb('Artistas', $breadcrumb); 
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="card card-outline card-success">
                    <div class="card-header">
                        <h3 class="card-title">Listado de Talentos</h3>
                        <div class="card-tools">
                            <a href="./artista_nuevo.php" class="btn btn-success btn-sm">
                                <i class="fas fa-microphone"></i> Nuevo Artista
                            </a>
                        </div>
                    </div>
                    
                    <div class="card-body">
                        <table id="table-artistas" class="table table-bordered table-striped table-hover">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>Imagen</th>
                                    <th>Pseudónimo / Nombre</th>
                                    <th>Nacionalidad</th>
                                    <th>Género</th>
                                    <th>Estatus</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    if(!empty($artistas)){
                                        $count = 0;
                                        foreach ($artistas as $artista) {
                                            $count++;
                                            
                                            // --- Lógica de Imagen (carpeta 'artistas' o 'users') ---
                                            // NOTA: Si guardas fotos de artistas en una carpeta especifica, ajusta aquí.
                                            // Por defecto asumimos que usan la misma de usuarios o una subcarpeta.
                                            // Para este ejemplo, usaremos la de usuarios que ya funciona.
                                            $ruta_img = '../../../recursos/img/users/' . $artista->imagen_usuario;
                                            
                                            if (!empty($artista->imagen_usuario) && file_exists($ruta_img)) {
                                                $img = $ruta_img;
                                            } else {
                                                $img = ($artista->sexo_usuario == 1) ? '../../../recursos/img/users/man.png' : '../../../recursos/img/users/woman.png';
                                            }

                                            // --- Lógica de Estatus (2=Activo, -1=Inactivo) ---
                                            if($artista->estatus_artista == 2){
                                                $badge = '<span class="badge badge-success">Activo</span>';
                                                $btn_estatus = '<a href="../../backend/panel/estatus_artista.php?id='.$artista->id_artista.'&estatus=-1" class="btn btn-outline-secondary btn-xs" title="Retirar"><i class="fas fa-ban"></i></a>';
                                            } else {
                                                $badge = '<span class="badge badge-danger">Retirado</span>';
                                                $btn_estatus = '<a href="../../backend/panel/estatus_artista.php?id='.$artista->id_artista.'&estatus=2" class="btn btn-success btn-xs" title="Activar"><i class="fas fa-check"></i></a>';
                                            }
                                ?>
                                    <tr>
                                        <td><?= $count ?></td>
                                        <td class="text-center">
                                            <img src="<?= $img ?>" class="img-circle elevation-2" style="width: 50px; height: 50px; object-fit: cover;" alt="Artista">
                                        </td>
                                        <td>
                                            <strong><?= $artista->pseudonimo_artista ?></strong><br>
                                            <small class="text-muted"><?= $artista->nombre_usuario . ' ' . $artista->ap_usuario ?></small>
                                        </td>
                                        <td><?= $artista->nacionalidad_artista ?></td>
                                        <td>
                                            <span class="badge badge-info"><?= $artista->nombre_genero ?></span>
                                        </td>
                                        <td class="text-center"><?= $badge ?></td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="./albumes.php?id_artista=<?= $artista->id_artista ?>" class="btn btn-primary btn-xs" title="Ver Discografía">
                                                    <i class="fas fa-compact-disc"></i>
                                                </a>

                                                <?= $btn_estatus ?>
                                                
                                                <a href="./artista_detalles.php?id=<?= $artista->id_artista ?>" class="btn btn-warning btn-xs text-white" title="Editar">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <a href="../../backend/panel/delete_artista.php?id=<?= $artista->id_artista ?>" class="btn btn-danger btn-xs" title="Eliminar" onclick="return confirm('¿Estás seguro? Esto eliminará también sus álbumes y canciones.');">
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
            <div class="float-right d-none d-sm-block">
                <b>Versión</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2025 MTV Awards.</strong> Todos los derechos reservados.
        </footer>
    </div>
    <script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/datatables/jquery.dataTables.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
    
    <script>
        $(function () {
            $('#table-artistas').DataTable({
                "paging": true,
                "lengthChange": false,
                "searching": true,
                "ordering": true,
                "info": true,
                "autoWidth": false,
                "responsive": true,
                "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json" }
            });

            // Mostrar Alertas PHP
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