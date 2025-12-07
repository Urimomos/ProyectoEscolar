<?php
    require_once '../../config/Constants.php';
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';

    session_start();

    // Seguridad: Solo Managers y Artistas
    if(!isset($_SESSION["is_logged"]) || !in_array($_SESSION["id_rol"], [249, 379])){
        header("location: ./dashboard.php");
        exit();
    }

    $pdo = new Connect();
    $conn = $pdo->connect;
    $id_user = $_SESSION['id_usuario'];

    // 1. Obtener ID de Artista
    $sqlArt = "SELECT id_artista FROM artistas WHERE id_usuario = :uid LIMIT 1";
    $stmt = $conn->prepare($sqlArt);
    $stmt->execute([':uid' => $id_user]);
    $artista = $stmt->fetch(PDO::FETCH_OBJ);

    $mis_nominaciones = array();

    if($artista){
        $id_artista = $artista->id_artista;
        
        // 2. Consulta Inteligente:
        // Trae nominaciones donde el nominado sea YO (id_artista) 
        // O donde el nominado sea uno de MIS ÁLBUMES (id_album -> id_artista)
        $sql = "SELECT 
                    n.contador_nominacion,
                    c.nombre_categoria_nominacion,
                    c.fecha_categoria_nominacion,
                    CASE 
                        WHEN n.id_artista IS NOT NULL THEN 'Por Artista'
                        WHEN n.id_album IS NOT NULL THEN 'Por Álbum'
                    END as tipo_nominacion,
                    al.titulo_album
                FROM nominaciones n
                INNER JOIN categorias_nominaciones c ON n.id_categoria_nominacion = c.id_categoria_nominacion
                LEFT JOIN albumes al ON n.id_album = al.id_album
                WHERE n.id_artista = :id 
                   OR al.id_artista = :id
                ORDER BY n.contador_nominacion DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id' => $id_artista]);
        $mis_nominaciones = $stmt->fetchAll(PDO::FETCH_OBJ);
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>MTV Awards | Mis Premios</title>
    <link rel="icon" href="<?= BASE_URL ?>recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/css/adminlte.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li></ul>
        <ul class="navbar-nav ml-auto"><li class="nav-item"><a class="nav-link" href="../../backend/panel/liberate_user.php"><i class="fas fa-sign-out-alt"></i></a></li></ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="./dashboard.php" class="brand-link">
            <img src="<?= BASE_URL ?>recursos/img/system/mtv-logo.jpg" class="brand-image elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">MTV Awards</span>
        </a>
        <div class="sidebar">
            <?php
                $img_perfil_url = BASE_URL . "recursos/img/users/user.png"; 
                if(isset($_SESSION["img"]) && !empty($_SESSION["img"])){
                    $foto_sess = $_SESSION["img"];
                    $ruta_fisica_u = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $foto_sess;
                    $ruta_fisica_a = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $foto_sess;
                    if(file_exists($ruta_fisica_u)){ $img_perfil_url = BASE_URL . "recursos/img/users/" . $foto_sess; } 
                    elseif(file_exists($ruta_fisica_a)){ $img_perfil_url = BASE_URL . "recursos/img/artistas/" . $foto_sess; }
                }
            ?>
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image"><img src="<?= $img_perfil_url ?>" class="img-circle elevation-2" style="width: 35px; height: 35px; object-fit: cover;"></div>
                <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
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
                    <div class="col-sm-6"><h1>Mis Nominaciones</h1></div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="./dashboard.php">Inicio</a></li>
                            <li class="breadcrumb-item active">Premios</li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                
                <?php if(empty($mis_nominaciones)): ?>
                    <div class="alert alert-info">
                        <h5><i class="icon fas fa-info"></i> Sin Novedades</h5>
                        Aún no tienes nominaciones activas para esta edición de los premios.
                    </div>
                <?php else: ?>
                    
                    <div class="row">
                        <?php foreach($mis_nominaciones as $nom): ?>
                        <div class="col-md-4">
                            <div class="card card-outline card-warning">
                                <div class="card-header">
                                    <h3 class="card-title text-bold text-uppercase">
                                        <i class="fas fa-trophy text-warning mr-1"></i> 
                                        <?= $nom->nombre_categoria_nominacion ?>
                                    </h3>
                                </div>
                                <div class="card-body">
                                    <p>
                                        <strong>Detalle:</strong> 
                                        <?php 
                                            if($nom->tipo_nominacion == 'Por Álbum'){
                                                echo "Nominado por el álbum <em>'{$nom->titulo_album}'</em>";
                                            } else {
                                                echo "Nominado como Artista";
                                            }
                                        ?>
                                    </p>
                                    <p class="text-muted text-sm">Cierre de votaciones: <?= date("d/m/Y", strtotime($nom->fecha_categoria_nominacion)) ?></p>
                                    
                                    <div class="info-box bg-light">
                                        <span class="info-box-icon bg-warning"><i class="fas fa-vote-yea"></i></span>
                                        <div class="info-box-content">
                                            <span class="info-box-text">Votos Actuales</span>
                                            <span class="info-box-number text-xl"><?= number_format($nom->contador_nominacion) ?></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>

                <?php endif; ?>

            </div>
        </section>
    </div>
    <footer class="main-footer"><div class="float-right d-none d-sm-block"><b>Versión</b> 1.0.0</div><strong>Copyright © 2025 MTV Awards.</strong></footer>
</div>
<script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>recursos/recursos_panel/js/adminlte.min.js"></script>
</body>
</html>