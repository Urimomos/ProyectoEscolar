<?php
    // Importar librerias
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php'; // Necesario para los conteos

    // Reinstanciar la variable
    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    // --- LOGICA SIMPLE PARA CONTADORES DEL DASHBOARD ---
    // (Idealmente esto iría en un controlador, pero lo ponemos aquí para visualización rápida)
    $total_usuarios = 0;
    $total_artistas = 0;
    $total_nominaciones = 0;
    $total_votos = 0;

    try {
        $pdo = new Connect();
        $conn = $pdo->connect;

        // Contar Usuarios Activos
        $stmt = $conn->query("SELECT count(*) FROM usuarios WHERE estatus_usuario = 2");
        $total_usuarios = $stmt->fetchColumn();

        // Contar Artistas
        $stmt = $conn->query("SELECT count(*) FROM artistas WHERE estatus_artista = 2");
        $total_artistas = $stmt->fetchColumn();

        // Contar Nominaciones
        // (Asumimos que no hay estatus en nominaciones o contamos todas)
        $stmt = $conn->query("SELECT count(*) FROM nominaciones");
        $total_nominaciones = $stmt->fetchColumn();

        // Contar Votos Totales
        $stmt = $conn->query("SELECT count(*) FROM votaciones");
        $total_votos = $stmt->fetchColumn();

    } catch (Exception $e) {
        // Si falla la conexión, los contadores se quedan en 0
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Dashboard</title>

    <link rel="icon" href="../../../recursos/img/system/mtv-logo.jpg" type="image/x-icon">

    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/toastr/toastr.min.css">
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
                    <a class="nav-link" data-widget="fullscreen" href="#" role="button">
                        <i class="fas fa-expand-arrows-alt"></i>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../../backend/panel/liberate_user.php" role="button" 
                        data-toggle="tooltip" data-placement="top" title="Cerrar Sesión" >
                        <i class="fas fa-sign-out-alt"></i>
                    </a>
                </li>
            </ul>
        </nav>
        <aside class="main-sidebar sidebar-dark-primary elevation-4">
            <a href="./dashboard.php" class="brand-link">
                <img src="../../../recursos/img/system/mtv-logo.jpg" alt="Logo"
                    class="brand-image elevation-3" style="opacity: .8">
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
                <div class="info">
                    <a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a>
                </div>
            </div>

                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                        data-accordion="false">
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
                            <?php
                                $breadcrumb = array(
                                    array(
                                        'tarea' => 'Dashboard',   
                                        'href' => '#'   
                                    )
                                );    
                                echo mostrar_breadcrumb('Dashboard', $breadcrumb); 
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
            <div class="container-fluid">
                
                <?php if($_SESSION['id_rol'] == 749): // ADMIN VE TODO ?>
                    <div class="row">
                        <div class="col-lg-3 col-6">
                            <div class="small-box bg-info">
                                <div class="inner"><h3>150</h3><p>Usuarios Registrados</p></div>
                                <div class="icon"><i class="fas fa-users"></i></div>
                            </div>
                        </div>
                        </div>

                <?php else: // MANAGER O ARTISTA VE SUS DATOS ?>
                    
                    <?php
                        // Consulta rápida para estadísticas del artista logueado
                        $pdo = new Connect();
                        $mid = $_SESSION['id_usuario'];
                        
                        // Contar mis álbumes
                        $sqlAlb = "SELECT COUNT(*) FROM albumes al INNER JOIN artistas ar ON al.id_artista = ar.id_artista WHERE ar.id_usuario = $mid";
                        $num_albumes = $pdo->connect->query($sqlAlb)->fetchColumn();

                        // Contar mis nominaciones
                        $sqlNom = "SELECT COUNT(*) FROM nominaciones n INNER JOIN artistas ar ON n.id_artista = ar.id_artista WHERE ar.id_usuario = $mid";
                        $num_nom = $pdo->connect->query($sqlNom)->fetchColumn();
                        
                        // Contar mis votos totales
                        $sqlVotos = "SELECT SUM(contador_nominacion) FROM nominaciones n INNER JOIN artistas ar ON n.id_artista = ar.id_artista WHERE ar.id_usuario = $mid";
                        $num_votos = $pdo->connect->query($sqlVotos)->fetchColumn();
                        $num_votos = $num_votos ? $num_votos : 0;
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
                                <a href="#" class="small-box-footer">Ver premios <i class="fas fa-arrow-circle-right"></i></a>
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
            <strong>Copyright &copy; 2025 <a href="#">MTV Awards System</a>.</strong> Todos los derechos reservados.
        </footer>

    </div>
    <script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function(event) {
            <?php 
                if(isset($_SESSION['message'])){
                    // Aseguramos que la función mostrar_alerta_mensaje esté disponible
                    // Si no, usamos toastr directo
                    if(function_exists('mostrar_alerta_mensaje')){
                        echo mostrar_alerta_mensaje($_SESSION['message']["type"], $_SESSION['message']["description"],$_SESSION['message']["title"]);
                    } else {
                        $tipo = $_SESSION['message']["type"];
                        $titulo = $_SESSION['message']["title"];
                        $desc = $_SESSION['message']["description"];
                        echo "toastr.{$tipo}('{$desc}', '{$titulo}');";
                    }
                    unset($_SESSION['message']);         
                }
            ?>
        });
    </script>
</body>
</html>