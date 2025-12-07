<?php
    // Importar librerias
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';
    
    require_once '../../models/Tabla_generos.php';
    require_once '../../models/Tabla_artistas.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    // 1. Validar ID
    if(!isset($_GET['id']) || empty($_GET['id'])){
        header("location: ./artistas.php");
        exit();
    }
    $id_artista = intval($_GET['id']);

    // 2. Obtener Datos del Artista
    $tabla_artista = new Tabla_artistas();
    $artista = $tabla_artista->readGetArtista($id_artista);

    if(!$artista){
        header("location: ./artistas.php?error=Artista no encontrado");
        exit();
    }

    // 3. Cargar Géneros para el select
    $tabla_generos = new Tabla_generos();
    $generos = $tabla_generos->readAllGeneros();

    // Preparar imagen
    $img_src = "../../../recursos/img/users/user.png";
    if(!empty($artista->imagen_usuario)){
        $ruta_real = "../../../recursos/img/users/" . $artista->imagen_usuario;
        if(file_exists($ruta_real)){
            $img_src = $ruta_real;
        }
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Editar Artista</title>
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
            <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li>
        </ul>
        <ul class="navbar-nav ml-auto">
            <li class="nav-item"><a class="nav-link" href="../../backend/panel/liberate_user.php"><i class="fas fa-sign-out-alt"></i></a></li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="./dashboard.php" class="brand-link">
            <img src="../../../recursos/img/system/mtv-logo.jpg" alt="Logo" class="brand-image elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">MTV Awards</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image"><img src="../../../recursos/img/users/<?= $_SESSION["img"] ?>" class="img-circle elevation-2"></div>
                <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <?= mostrar_menu_lateral("ARTISTAS") ?>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Editar Perfil Artístico</h1></div>
                    <div class="col-sm-6">
                        <?php echo mostrar_breadcrumb('Editar Artista', array(array('tarea'=>'Artistas','href'=>'./artistas.php'), array('tarea'=>'Editar','href'=>'#'))); ?>
                    </div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-12">
                        <div class="card card-warning">
                            <div class="card-header">
                                <h3 class="card-title">Modificar Datos</h3>
                            </div>
                            
                            <form action="../../backend/panel/update_artista.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id_artista" value="<?= $artista->id_artista ?>">
                                <input type="hidden" name="id_usuario" value="<?= $artista->id_usuario ?>">
                                <input type="hidden" name="img_actual" value="<?= $artista->imagen_usuario ?>">

                                <div class="card-body">
                                    
                                    <h5 class="text-warning mb-3"><i class="fas fa-star"></i> Información Artística</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Pseudónimo</label>
                                                <input type="text" name="pseudonimo" class="form-control" value="<?= $artista->pseudonimo_artista ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nacionalidad</label>
                                                <input type="text" name="nacionalidad" class="form-control" value="<?= $artista->nacionalidad_artista ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Género Musical</label>
                                                <select class="form-control" name="id_genero" required>
                                                    <option value="">-- Seleccionar --</option>
                                                    <?php
                                                        foreach($generos as $gen){
                                                            $selected = ($gen->id_genero == $artista->id_genero) ? "selected" : "";
                                                            echo '<option value="'.$gen->id_genero.'" '.$selected.'>'.$gen->nombre_genero.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <label>Biografía</label>
                                                <textarea name="biografia" class="form-control" rows="3"><?= $artista->biografia_artista ?></textarea>
                                            </div>
                                        </div>
                                    </div>

                                    <hr>

                                    <h5 class="text-muted mb-3"><i class="fas fa-user-edit"></i> Datos Personales y Acceso</h5>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Nombre Real</label>
                                                <input type="text" name="nombre" class="form-control" value="<?= $artista->nombre_usuario ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Apellido Paterno</label>
                                                <input type="text" name="ap_usuario" class="form-control" value="<?= $artista->ap_usuario ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label>Correo (Login)</label>
                                                <input type="email" name="email" class="form-control" value="<?= $artista->email_usuario ?>" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Nueva Contraseña <small class="text-danger">(Dejar en blanco para no cambiar)</small></label>
                                                <input type="password" name="password" class="form-control" placeholder="*************">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Sexo</label>
                                                <div class="form-group clearfix">
                                                    <div class="icheck-warning d-inline">
                                                        <input type="radio" id="sexoM" name="sexo" value="1" <?= ($artista->sexo_usuario == 1) ? 'checked' : '' ?>>
                                                        <label for="sexoM">M</label>
                                                    </div>
                                                    <div class="icheck-warning d-inline ml-3">
                                                        <input type="radio" id="sexoF" name="sexo" value="0" <?= ($artista->sexo_usuario == 0) ? 'checked' : '' ?>>
                                                        <label for="sexoF">F</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Cambiar Foto</label>
                                                <div class="custom-file">
                                                    <input type="file" name="foto_perfil" class="custom-file-input" id="foto-input" onchange="previsualizar_imagen('img-preview','foto-input')" accept="image/*">
                                                    <label class="custom-file-label" for="foto-input">Elegir archivo nuevo...</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6 text-center">
                                            <img src="<?= $img_src ?>" class="img-circle elevation-2" alt="Previsualización" id="img-preview" width="100px" height="100px" style="object-fit: cover;">
                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer text-right">
                                    <a href="./artistas.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-warning">Actualizar Datos</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <footer class="main-footer">
        <div class="float-right d-none d-sm-block"><b>Versión</b> 1.0.0</div>
        <strong>Copyright © 2025 MTV Awards.</strong>
    </footer>
</div>

<script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
<script>
    $(function () {
        bsCustomFileInput.init();
        
        <?php 
            if(isset($_SESSION['message'])){
                if(function_exists('mostrar_alerta_mensaje')){
                    echo mostrar_alerta_mensaje($_SESSION['message']["type"], $_SESSION['message']["description"],$_SESSION['message']["title"]);
                }
                unset($_SESSION['message']);         
            }
        ?>
    });

    function previsualizar_imagen(img_target_id, input_id) {
        var input = document.getElementById(input_id);
        var img_preview = document.getElementById(img_target_id);
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { img_preview.src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>