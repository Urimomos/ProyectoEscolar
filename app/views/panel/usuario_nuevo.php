<?php
    // Importar librerias
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';

    // Reinstancias la variable
    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Nuevo Usuario</title>
    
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
                    <a class="nav-link" href="../../backend/panel/liberate_user.php" role="button" 
                        data-toggle="tooltip" data-placement="top" title="Cerrar Sesión" >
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
                        <?= mostrar_menu_lateral("USUARIOS") ?>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6">
                            <h1>Crear Usuario</h1>
                        </div>
                        <div class="col-sm-6">
                            <?php
                                $breadcrumb = array(
                                    array('tarea' => 'Usuarios', 'href' => './usuarios.php'),
                                    array('tarea' => 'Usuario Nuevo', 'href' => '#'),
                                );    
                                echo mostrar_breadcrumb('Usuario Nuevo', $breadcrumb); 
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            
                            <div class="card card-info">
                                <div class="card-header">
                                    <h3 class="card-title">Formulario de registro</h3>
                                </div>
                                
                                <form id="form-usuario" action="../../backend/panel/create_user.php" method="post" enctype="multipart/form-data">
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-12 text-center mb-4">
                                                <img src="../../../recursos/img/users/user.png" class="img-circle elevation-2" alt="Previsualización" id="img-preview" width="150px" height="150px" style="object-fit: cover;">
                                                <p class="text-muted mt-2">Foto de Perfil</p>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Nombre(s) <span class="text-danger">*</span></label>
                                                    <input type="text" name="nombre" class="form-control" placeholder="Ej: Benito Antonio" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Apellido Paterno <span class="text-danger">*</span></label>
                                                    <input type="text" name="apellido_paterno" class="form-control" placeholder="Ej: Martínez" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Apellido Materno</label>
                                                    <input type="text" name="apellido_materno" class="form-control" placeholder="Ej: Ocasio">
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Sexo <span class="text-danger">*</span></label>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="sexo" value="0" id="sexoF">
                                                        <label class="form-check-label" for="sexoF">Femenino</label>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="radio" name="sexo" value="1" id="sexoM" checked>
                                                        <label class="form-check-label" for="sexoM">Masculino</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Rol <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="rol" required>
                                                        <option value="">-- Seleccionar --</option>
                                                        <option value="749">Administrador</option>
                                                        <option value="249">Manager</option>
                                                        <option value="379">Artista</option>
                                                        <option value="599">Audiencia</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Correo electrónico <span class="text-danger">*</span></label>
                                                    <input type="email" name="email" class="form-control" placeholder="correo@mtvawards.com" required>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Contraseña <span class="text-danger">*</span></label>
                                                    <input type="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Repetir Contraseña <span class="text-danger">*</span></label>
                                                    <input type="password" name="repassword" class="form-control" placeholder="Confirmar contraseña" required>
                                                </div>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-group">
                                                    <label>Subir Foto</label>
                                                    <input type="file" name="foto_perfil" onchange="previsualizar_imagen('img-preview','foto-input')" class="form-control-file" id="foto-input" accept="image/*">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer text-right">
                                        <a href="./usuarios.php" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-info">Registrar Usuario</button>
                                    </div>
                                </form>
                            </div>
                            </div>
                    </div>
                    </div>
                </section>
        </div>
        <footer class="main-footer">
            <div class="float-right d-none d-sm-block">
                <b>Version</b> 1.0.0
            </div>
            <strong>Copyright &copy; 2025 MTV Awards.</strong> Todos los derechos reservados.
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
                reader.onload = function(e) {
                    img_preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Mostrar alertas PHP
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