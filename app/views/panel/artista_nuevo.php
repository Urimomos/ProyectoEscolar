<?php
    // Importar librerias
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    
    // Importar Modelos necesarios
    require_once '../../models/Tabla_generos.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    // Cargamos los géneros para el select
    $tabla_generos = new Tabla_generos();
    $generos = $tabla_generos->readAllGeneros();
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Nuevo Artista</title>
    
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
                <li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a></li>
                <li class="nav-item d-none d-sm-inline-block"><a href="./dashboard.php" class="nav-link">Inicio</a></li>
            </ul>
            <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                    <a class="nav-link" href="../../backend/panel/liberate_user.php" role="button" title="Cerrar Sesión">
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
                    <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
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
                        <div class="col-sm-6"><h1>Registrar Nuevo Artista</h1></div>
                        <div class="col-sm-6">
                            <?php
                                $breadcrumb = array(
                                    array('tarea' => 'Artistas', 'href' => './artistas.php'),
                                    array('tarea' => 'Nuevo Artista', 'href' => '#'),
                                );    
                                echo mostrar_breadcrumb('Nuevo Artista', $breadcrumb); 
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card card-success">
                                <div class="card-header">
                                    <h3 class="card-title">Ficha Técnica y Usuario</h3>
                                </div>
                                
                                <form id="form-artista" action="../../backend/panel/create_artista.php" method="post" enctype="multipart/form-data">
                                    <div class="card-body">
                                        
                                        <h5 class="text-success mb-3"><i class="fas fa-star"></i> Información Artística</h5>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Pseudónimo / Nombre Artístico <span class="text-danger">*</span></label>
                                                    <input type="text" name="pseudonimo" class="form-control" placeholder="Ej: The Weeknd" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Nacionalidad <span class="text-danger">*</span></label>
                                                    <input type="text" name="nacionalidad" class="form-control" placeholder="Ej: Canadiense" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Género Musical <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="id_genero" required>
                                                        <option value="">-- Seleccionar Género --</option>
                                                        <?php
                                                            if(!empty($generos)){
                                                                foreach($generos as $genero){
                                                                    echo '<option value="'.$genero->id_genero.'">'.$genero->nombre_genero.'</option>';
                                                                }
                                                            }
                                                        ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label>Biografía / Reseña (Opcional)</label>
                                                    <textarea name="biografia" class="form-control" rows="3" placeholder="Breve descripción de la trayectoria..."></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <hr>

                                        <h5 class="text-info mb-3"><i class="fas fa-user-lock"></i> Datos de Acceso y Personales</h5>
                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Nombre Real <span class="text-danger">*</span></label>
                                                    <input type="text" name="nombre" class="form-control" placeholder="Nombre(s)" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Apellido Paterno <span class="text-danger">*</span></label>
                                                    <input type="text" name="ap_usuario" class="form-control" placeholder="Apellido" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Correo (Login) <span class="text-danger">*</span></label>
                                                    <input type="email" name="email" class="form-control" placeholder="artista@mtv.com" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Contraseña <span class="text-danger">*</span></label>
                                                    <input type="password" name="password" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Sexo</label>
                                                    <div class="form-group clearfix">
                                                        <div class="icheck-primary d-inline">
                                                            <input type="radio" id="sexoM" name="sexo" value="1" checked>
                                                            <label for="sexoM">M</label>
                                                        </div>
                                                        <div class="icheck-primary d-inline ml-3">
                                                            <input type="radio" id="sexoF" name="sexo" value="0">
                                                            <label for="sexoF">F</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Foto Promocional (Perfil)</label>
                                                    <input type="file" name="foto_perfil" onchange="previsualizar_imagen('img-preview','foto-input')" class="form-control-file" id="foto-input" accept="image/*">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-12 text-center">
                                                <img src="../../../recursos/img/users/user.png" class="img-circle elevation-2" alt="Previsualización" id="img-preview" width="120px" height="120px" style="object-fit: cover;">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-footer text-right">
                                        <a href="./artistas.php" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-success">Registrar Artista</button>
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
            <strong>Copyright &copy; 2025 MTV Awards.</strong>
        </footer>
    </div>

    <script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
    <script>
        function previsualizar_imagen(img_target_id, input_id) {
            var input = document.getElementById(input_id);
            var img_preview = document.getElementById(img_target_id);
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) { img_preview.src = e.target.result; }
                reader.readAsDataURL(input.files[0]);
            }
        }
        document.addEventListener("DOMContentLoaded", function(event) {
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