<?php
    require_once '../../config/Constants.php';
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    // Instancia de conexión para consultas rápidas de conteo
    $pdo = new Connect();
    $conn = $pdo->connect;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Dashboard</title>
    
    <link rel="icon" href="<?= BASE_URL ?>recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/plugins/toastr/toastr.min.css">
</head>

<body class="hold-transition sidebar-mini">
    <div class="wrapper">
        
        <nav class="main-header navbar navbar-expand navbar-white navbar-light">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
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
                <img src="<?= BASE_URL ?>recursos/img/system/mtv-logo.jpg" alt="Logo" class="brand-image elevation-3" style="opacity: .8">
                <span class="brand-text font-weight-light">MTV Awards</span>
            </a>

            <div class="sidebar">
                <?php
                    $img_perfil_url = BASE_URL . "recursos/img/users/user.png"; 
                    if(isset($_SESSION["img"]) && !empty($_SESSION["img"])){
                        $foto_sess = $_SESSION["img"];
                        $ruta_fisica_u = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $foto_sess;
                        $ruta_fisica_a = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $foto_sess;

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
                    <div class="info">
                        <a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a>
                    </div>
                </div>

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <?= mostrar_menu_lateral("DASHBOARD") ?>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Panel de Control</h1>
                        </div>
                        <div class="col-sm-6">
                            <?php echo mostrar_breadcrumb('Dashboard', array(array('tarea' => '', 'href' => '#'))); ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    
                    <?php if($_SESSION['id_rol'] == 749): ?>
                        
                        <?php
                            // CONSULTAS REALES PARA EL ADMIN
                            // 1. Usuarios Totales
                            $total_users = $conn->query("SELECT COUNT(*) FROM usuarios")->fetchColumn();
                            
                            // 2. Artistas Totales
                            $total_artistas = $conn->query("SELECT COUNT(*) FROM artistas")->fetchColumn();
                            
                            // 3. Nominaciones Totales
                            $total_nom = $conn->query("SELECT COUNT(*) FROM nominaciones")->fetchColumn();
                            
                            // 4. Votos Totales (Suma de contadores)
                            // Si la columna contador_nominacion es NULL, devuelve 0
                            $total_votos = $conn->query("SELECT SUM(contador_nominacion) FROM nominaciones")->fetchColumn();
                            if(!$total_votos) $total_votos = 0;
                        ?>

                        <div class="row">
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-info">
                                    <div class="inner">
                                        <h3><?= $total_users ?></h3>
                                        <p>Usuarios Registrados</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <a href="./usuarios.php" class="small-box-footer">Ver lista <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-success">
                                    <div class="inner">
                                        <h3><?= $total_artistas ?></h3>
                                        <p>Artistas</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-microphone-alt"></i>
                                    </div>
                                    <a href="./artistas.php" class="small-box-footer">Gestionar <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-warning">
                                    <div class="inner">
                                        <h3><?= $total_nom ?></h3>
                                        <p>Nominaciones Activas</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-trophy"></i>
                                    </div>
                                    <a href="./nominaciones/index.php" class="small-box-footer">Ver detalles <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            
                            <div class="col-lg-3 col-6">
                                <div class="small-box bg-danger">
                                    <div class="inner">
                                        <h3><?= number_format($total_votos) ?></h3>
                                        <p>Votos Totales</p>
                                    </div>
                                    <div class="icon">
                                        <i class="fas fa-vote-yea"></i>
                                    </div>
                                    <a href="./estadisticas.php" class="small-box-footer">Estadísticas <i class="fas fa-chart-bar"></i></a>
                                </div>
                            </div>
                        </div>

                    <?php else: ?>
                        
                        <?php
                            // CONSULTAS REALES PARA EL ARTISTA
                            $mid = $_SESSION['id_usuario'];
                            
                            // Mis Álbumes
                            $sqlAlb = "SELECT COUNT(*) FROM albumes al INNER JOIN artistas ar ON al.id_artista = ar.id_artista WHERE ar.id_usuario = $mid";
                            $num_albumes = $conn->query($sqlAlb)->fetchColumn();

                            // Mis Nominaciones
                            $sqlNom = "SELECT COUNT(*) FROM nominaciones n INNER JOIN artistas ar ON n.id_artista = ar.id_artista WHERE ar.id_usuario = $mid";
                            $num_nom = $conn->query($sqlNom)->fetchColumn();
                            
                            // Mis Votos
                            $sqlVotos = "SELECT SUM(contador_nominacion) FROM nominaciones n INNER JOIN artistas ar ON n.id_artista = ar.id_artista WHERE ar.id_usuario = $mid";
                            $num_votos = $conn->query($sqlVotos)->fetchColumn();
                            if(!$num_votos) $num_votos = 0;
                        ?>

                        <div class="alert alert-dark">
                            <h5><i class="icon fas fa-music"></i> ¡Bienvenido a tu Panel de Control!</h5>
                            Desde aquí puedes gestionar tu carrera, subir música y ver tu progreso en los premios.
                        </div>

                        <div class="row">
                            <div class="col-lg-4 col-6">
                                <div class="small-box bg-purple">
                                    <div class="inner"><h3><?= $num_albumes ?></h3><p>Mis Álbumes</p></div>
                                    <div class="icon"><i class="fas fa-compact-disc"></i></div>
                                    <a href="./albumes.php" class="small-box-footer">Ver detalles <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-6">
                                <div class="small-box bg-warning">
                                    <div class="inner"><h3><?= $num_nom ?></h3><p>Nominaciones</p></div>
                                    <div class="icon"><i class="fas fa-trophy"></i></div>
                                    <a href="./mis_nominaciones.php" class="small-box-footer">Ver premios <i class="fas fa-arrow-circle-right"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-4 col-12">
                                <div class="small-box bg-success">
                                    <div class="inner"><h3><?= number_format($num_votos) ?></h3><p>Votos Recibidos</p></div>
                                    <div class="icon"><i class="fas fa-vote-yea"></i></div>
                                </div>
                            </div>
                        </div>

                    <?php endif; ?>

                </div>
            </section>
        </div>

        <footer class="main-footer">
            <div class="float-right d-none d-sm-block">
                <b>Versión</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2025 MTV Awards System.</strong> Todos los derechos reservados.
        </footer>
    </div>

    <script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
    <script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= BASE_URL ?>recursos/recursos_panel/js/adminlte.min.js"></script>
    
    <script>
        // Alertas PHP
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