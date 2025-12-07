<?php
    require_once '../../config/Constants.php';
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';
    require_once '../../models/Tabla_artistas.php';
    require_once '../../models/Tabla_generos.php';

    session_start();

    // Seguridad: Solo Managers (249) y Artistas (379)
    if(!isset($_SESSION["is_logged"]) || !in_array($_SESSION["id_rol"], [249, 379])){
        header("location: ./dashboard.php");
        exit();
    }

    // Buscamos los datos del artista vinculado a este usuario
    $pdo = new Connect();
    $conn = $pdo->connect;
    
    // JOIN para traer datos de usuario y artista juntos
    $sql = "SELECT a.*, u.nombre_usuario, u.ap_usuario, u.email_usuario, u.imagen_usuario 
            FROM artistas a 
            INNER JOIN usuarios u ON a.id_usuario = u.id_usuario 
            WHERE u.id_usuario = :id LIMIT 1";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':id' => $_SESSION['id_usuario']]);
    $mis_datos = $stmt->fetch(PDO::FETCH_OBJ);

    if(!$mis_datos){
        echo "<script>alert('Error: Tu usuario no tiene una ficha de artista asociada.'); window.location.href='./dashboard.php';</script>";
        exit();
    }

    $tabla_generos = new Tabla_generos();
    $generos = $tabla_generos->readAllGeneros();
    
    // Ruta de imagen segura
    $img_src = BASE_URL . "recursos/img/users/user.png";
    $ruta_fisica = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $mis_datos->imagen_usuario;
    $ruta_fisica_art = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $mis_datos->imagen_usuario;

    if(!empty($mis_datos->imagen_usuario)){
        if(file_exists($ruta_fisica)) {
            $img_src = BASE_URL . "recursos/img/users/" . $mis_datos->imagen_usuario;
        } elseif(file_exists($ruta_fisica_art)) {
            $img_src = BASE_URL . "recursos/img/artistas/" . $mis_datos->imagen_usuario;
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>MTV Awards | Mi Perfil</title>
    <link rel="icon" href="<?= BASE_URL ?>recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= BASE_URL ?>recursos/recursos_panel/plugins/toastr/toastr.min.css">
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
            <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                <?= mostrar_menu_lateral("PERFIL") ?>
            </ul></nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Mi Perfil Artístico</h1></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-primary card-outline">
                            <div class="card-body box-profile">
                                <div class="text-center">
                                    <img class="profile-user-img img-fluid img-circle" src="<?= $img_src ?>" alt="Foto de perfil" style="width: 150px; height: 150px; object-fit: cover;">
                                </div>
                                <h3 class="profile-username text-center"><?= $mis_datos->pseudonimo_artista ?></h3>
                                <p class="text-muted text-center"><?= $mis_datos->nacionalidad_artista ?></p>
                                <ul class="list-group list-group-unbordered mb-3">
                                    <li class="list-group-item">
                                        <b>Usuario</b> <a class="float-right"><?= $mis_datos->nombre_usuario . ' ' . $mis_datos->ap_usuario ?></a>
                                    </li>
                                    <li class="list-group-item">
                                        <b>Email</b> <a class="float-right"><?= $mis_datos->email_usuario ?></a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card card-primary">
                            <div class="card-header"><h3 class="card-title">Actualizar Información</h3></div>
                            
                            <form action="../../backend/panel/update_perfil.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id_artista" value="<?= $mis_datos->id_artista ?>">
                                <input type="hidden" name="id_usuario" value="<?= $mis_datos->id_usuario ?>">
                                <input type="hidden" name="img_actual" value="<?= $mis_datos->imagen_usuario ?>">

                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nombre Artístico (Pseudónimo)</label>
                                                <input type="text" name="pseudonimo" class="form-control" value="<?= $mis_datos->pseudonimo_artista ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nacionalidad</label>
                                                <input type="text" name="nacionalidad" class="form-control" value="<?= $mis_datos->nacionalidad_artista ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Género Musical</label>
                                        <select class="form-control" name="id_genero">
                                            <?php foreach($generos as $gen): ?>
                                                <option value="<?= $gen->id_genero ?>" <?= ($gen->id_genero == $mis_datos->id_genero) ? 'selected' : '' ?>>
                                                    <?= $gen->nombre_genero ?>
                                                </option> <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Biografía</label>
                                        <textarea name="biografia" class="form-control" rows="3"><?= $mis_datos->biografia_artista ?></textarea>
                                    </div>

                                    <div class="form-group">
                                        <label>Actualizar Foto (Opcional)</label>
                                        <div class="custom-file">
                                            <input type="file" name="foto_perfil" class="custom-file-input" id="customFile" accept="image/*">
                                            <label class="custom-file-label" for="customFile">Elegir archivo...</label>
                                        </div>
                                    </div>
                                    
                                    <hr>
                                    <h5 class="text-muted">Seguridad</h5>
                                    <div class="form-group">
                                        <label>Nueva Contraseña <small>(Dejar vacío si no quieres cambiarla)</small></label>
                                        <input type="password" name="password" class="form-control" placeholder="*******">
                                    </div>

                                </div>
                                <div class="card-footer text-right">
                                    <button type="submit" class="btn btn-primary">Guardar Cambios</button>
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
<script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="<?= BASE_URL ?>recursos/recursos_panel/js/adminlte.min.js"></script>
<script src="<?= BASE_URL ?>recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
<script>
    $(function () {
        bsCustomFileInput.init();
        <?php if(isset($_SESSION['message'])){ $m = $_SESSION['message']; echo "toastr.{$m['type']}('{$m['description']}', '{$m['title']}');"; unset($_SESSION['message']); } ?>
    });
</script>
</body>
</html>