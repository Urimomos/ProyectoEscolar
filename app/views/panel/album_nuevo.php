<?php
    // Importar librerias
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php'; // Para consulta directa de ID Artista
    
    // Importar Modelos para llenar los selects
    require_once '../../models/Tabla_generos.php';
    require_once '../../models/Tabla_artistas.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php?error=No has iniciado sesión&type=warning");
        exit();
    }

    // 1. Cargar Géneros
    $tabla_generos = new Tabla_generos();
    $generos = $tabla_generos->readAllGeneros();

    // 2. Lógica de Artista según Rol
    $es_admin = ($_SESSION['id_rol'] == 749);
    $lista_artistas = array();
    $id_artista_fijo = 0;

    if($es_admin){
        // Si es admin, cargamos todos los artistas para que elija
        $tabla_artistas = new Tabla_artistas();
        $lista_artistas = $tabla_artistas->readAllArtistas();
    } else {
        // Si es artista/manager, buscamos su ID propio
        $pdo = new Connect();
        $conn = $pdo->connect;
        $sql = "SELECT id_artista FROM artistas WHERE id_usuario = :id_user LIMIT 1";
        $stmt = $conn->prepare($sql);
        $stmt->execute([':id_user' => $_SESSION['id_usuario']]);
        $mi_perfil = $stmt->fetch(PDO::FETCH_OBJ);
        
        if($mi_perfil){
            $id_artista_fijo = $mi_perfil->id_artista;
        } else {
            // Si tiene rol de artista pero no ficha creada
            echo "<script>alert('Error: No tienes un perfil de artista asociado.'); window.location.href='./dashboard.php';</script>";
            exit();
        }
    }
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Nuevo Álbum</title>
    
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
                <li class="nav-item">
                    <a class="nav-link" href="../../backend/panel/liberate_user.php"><i class="fas fa-sign-out-alt"></i></a>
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
                    <div class="image"><img src="../../../recursos/img/users/<?= $_SESSION["img"] ?>" class="img-circle elevation-2"></div>
                    <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
                </div>
                <nav class="mt-2">
                    <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                        <?= mostrar_menu_lateral("ALBUMES") ?>
                    </ul>
                </nav>
            </div>
        </aside>

        <div class="content-wrapper">
            <section class="content-header">
                <div class="container-fluid">
                    <div class="row mb-2">
                        <div class="col-sm-6"><h1>Publicar Nuevo Álbum</h1></div>
                        <div class="col-sm-6">
                            <?php echo mostrar_breadcrumb('Nuevo Álbum', array(array('tarea'=>'Álbumes','href'=>'./albumes.php'), array('tarea'=>'Nuevo','href'=>'#'))); ?>
                        </div>
                    </div>
                </div>
            </section>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <div class="card card-purple">
                                <div class="card-header">
                                    <h3 class="card-title">Detalles del Lanzamiento</h3>
                                </div>
                                
                                <form action="../../backend/panel/create_album.php" method="post" enctype="multipart/form-data">
                                    <div class="card-body">
                                        
                                        <?php if($es_admin): ?>
                                            <div class="form-group">
                                                <label>Artista Propietario <span class="text-danger">*</span></label>
                                                <select class="form-control select2" name="id_artista" required>
                                                    <option value="">-- Seleccionar Artista --</option>
                                                    <?php foreach($lista_artistas as $art): ?>
                                                        <option value="<?= $art->id_artista ?>">
                                                            <?= $art->pseudonimo_artista ?> (<?= $art->nombre_usuario ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        <?php else: ?>
                                            <input type="hidden" name="id_artista" value="<?= $id_artista_fijo ?>">
                                        <?php endif; ?>

                                        <div class="form-group">
                                            <label>Título del Álbum <span class="text-danger">*</span></label>
                                            <input type="text" name="titulo" class="form-control" placeholder="Ej: Un Verano Sin Ti" required>
                                        </div>

                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Fecha de Lanzamiento <span class="text-danger">*</span></label>
                                                    <input type="date" name="fecha_lanzamiento" class="form-control" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Género Principal <span class="text-danger">*</span></label>
                                                    <select class="form-control" name="id_genero" required>
                                                        <option value="">-- Seleccionar --</option>
                                                        <?php foreach($generos as $gen): ?>
                                                            <option value="<?= $gen->id_genero ?>"><?= $gen->nombre_genero ?></option>
                                                        <?php endforeach; ?>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label>Descripción / Reseña (Opcional)</label>
                                            <textarea name="descripcion" class="form-control" rows="3" placeholder="Concepto del álbum..."></textarea>
                                        </div>

                                        <div class="form-group">
                                            <label>Carátula del Álbum (Portada) <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <div class="custom-file">
                                                    <input type="file" name="imagen_album" class="custom-file-input" id="inputFoto" onchange="previsualizar()" accept="image/*" required>
                                                    <label class="custom-file-label" for="inputFoto">Elegir archivo</label>
                                                </div>
                                            </div>
                                            <div class="mt-3 text-center">
                                                <img src="../../../recursos/img/system/album.png" id="img-preview" style="max-height: 200px; border-radius: 5px; box-shadow: 0 2px 5px rgba(0,0,0,0.2);">
                                            </div>
                                        </div>

                                    </div>
                                    <div class="card-footer text-right">
                                        <a href="./albumes.php" class="btn btn-secondary">Cancelar</a>
                                        <button type="submit" class="btn btn-purple bg-purple">Publicar Álbum</button>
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
    <script src="../../../recursos/recursos_panel/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
    <script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
    <script src="../../../recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
    
    <script>
        $(function () {
            bsCustomFileInput.init(); // Para que aparezca el nombre del archivo en el input
        });

        function previsualizar() {
            var input = document.getElementById('inputFoto');
            var img_preview = document.getElementById('img-preview');
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) { img_preview.src = e.target.result; }
                reader.readAsDataURL(input.files[0]);
            }
        }

        // Alertas PHP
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