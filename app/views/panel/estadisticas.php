<?php
    require_once '../../config/Constants.php';
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php");
        exit();
    }

    $pdo = new Connect();
    $conn = $pdo->connect;

    // 1. Obtener todas las categorías
    $sqlCat = "SELECT * FROM categorias_nominaciones WHERE estatus_categoria_nominacion = 2";
    $categorias = $conn->query($sqlCat)->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>MTV Awards | Estadísticas</title>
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
                // Foto de perfil
                $img_p = BASE_URL . "recursos/img/users/user.png"; 
                if(isset($_SESSION["img"]) && !empty($_SESSION["img"])){
                    $rut_u = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $_SESSION["img"];
                    $rut_a = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $_SESSION["img"];
                    if(file_exists($rut_u)) $img_p = BASE_URL . "recursos/img/users/" . $_SESSION["img"];
                    elseif(file_exists($rut_a)) $img_p = BASE_URL . "recursos/img/artistas/" . $_SESSION["img"];
                }
            ?>
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image"><img src="<?= $img_p ?>" class="img-circle elevation-2" style="width: 35px; height: 35px; object-fit: cover;"></div>
                <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
            </div>
            <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"><?= mostrar_menu_lateral("DASHBOARD") ?></ul></nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Resultados de Votación</h1></div>
                    <div class="col-sm-6"><ol class="breadcrumb float-sm-right"><li class="breadcrumb-item"><a href="./dashboard.php">Inicio</a></li><li class="breadcrumb-item active">Estadísticas</li></ol></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                
                <?php if(empty($categorias)): ?>
                    <div class="alert alert-info">No hay categorías registradas.</div>
                <?php else: ?>
                    
                    <div class="row">
                        <?php foreach($categorias as $cat): ?>
                            <?php
                                // Obtener nominados de esta categoría ordenados por votos (Mayor a menor)
                                $sqlNom = "SELECT n.contador_nominacion, ar.pseudonimo_artista, al.titulo_album 
                                           FROM nominaciones n
                                           LEFT JOIN artistas ar ON n.id_artista = ar.id_artista
                                           LEFT JOIN albumes al ON n.id_album = al.id_album
                                           WHERE n.id_categoria_nominacion = :idc
                                           ORDER BY n.contador_nominacion DESC";
                                $stmt = $conn->prepare($sqlNom);
                                $stmt->execute([':idc' => $cat->id_categoria_nominacion]);
                                $nominados = $stmt->fetchAll(PDO::FETCH_OBJ);

                                // Calcular total de votos en la categoría para sacar porcentajes
                                $total_votos_cat = 0;
                                foreach($nominados as $n) $total_votos_cat += $n->contador_nominacion;
                            ?>

                            <div class="col-md-6">
                                <div class="card card-outline card-danger">
                                    <div class="card-header">
                                        <h3 class="card-title text-bold"><?= $cat->nombre_categoria_nominacion ?></h3>
                                        <div class="card-tools">
                                            <span class="badge badge-danger"><?= $total_votos_cat ?> Votos Totales</span>
                                        </div>
                                    </div>
                                    <div class="card-body p-0">
                                        <table class="table table-striped">
                                            <tbody>
                                                <?php if(empty($nominados)): ?>
                                                    <tr><td class="text-center text-muted">Sin nominados</td></tr>
                                                <?php else: ?>
                                                    <?php 
                                                        $posicion = 1; 
                                                        foreach($nominados as $nom): 
                                                            $nombre = !empty($nom->pseudonimo_artista) ? $nom->pseudonimo_artista : $nom->titulo_album;
                                                            // Calcular porcentaje
                                                            $porcentaje = ($total_votos_cat > 0) ? round(($nom->contador_nominacion / $total_votos_cat) * 100, 1) : 0;
                                                            
                                                            // Colores para el Top 3
                                                            $color_badge = "bg-secondary";
                                                            $icono = "";
                                                            if($posicion == 1) { $color_badge = "bg-warning"; $icono = "👑"; }
                                                            if($posicion == 2) { $color_badge = "bg-gray"; }
                                                            if($posicion == 3) { $color_badge = "bg-brown"; } // Simulado bronce
                                                    ?>
                                                    <tr>
                                                        <td style="width: 10px"><span class="badge <?= $color_badge ?>"><?= $posicion ?></span></td>
                                                        <td>
                                                            <?= $icono ?> <strong><?= $nombre ?></strong>
                                                            <div class="progress progress-xs mt-1">
                                                                <div class="progress-bar bg-danger" style="width: <?= $porcentaje ?>%"></div>
                                                            </div>
                                                        </td>
                                                        <td style="width: 40px" class="text-right">
                                                            <span class="badge bg-light"><?= $porcentaje ?>%</span>
                                                            <br>
                                                            <small>(<?= $nom->contador_nominacion ?>)</small>
                                                        </td>
                                                    </tr>
                                                    <?php $posicion++; endforeach; ?>
                                                <?php endif; ?>
                                            </tbody>
                                        </table>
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