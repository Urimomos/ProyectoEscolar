<?php
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../config/Connect.php';
    
    require_once '../../models/Tabla_albumes.php';
    require_once '../../models/Tabla_generos.php';
    require_once '../../models/Tabla_artistas.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["is_logged"] == false)){
        header("location: ../../../index.php");
        exit();
    }

    if(!isset($_GET['id'])){ header("location: ./albumes.php"); exit(); }
    $id_album = intval($_GET['id']);

    // Cargar Datos
    $tabla_albumes = new Tabla_albumes();
    $album = $tabla_albumes->readGetAlbum($id_album);

    if(!$album){ header("location: ./albumes.php"); exit(); }

    $tabla_generos = new Tabla_generos();
    $generos = $tabla_generos->readAllGeneros();

    // Si es admin, cargamos artistas para poder reasignar
    $es_admin = ($_SESSION['id_rol'] == 749);
    $lista_artistas = array();
    if($es_admin){
        $tabla_artistas = new Tabla_artistas();
        $lista_artistas = $tabla_artistas->readAllArtistas();
    }

    // Imagen actual
    $img_src = "../../../recursos/img/system/album.png";
    if(!empty($album->imagen_album) && file_exists("../../../recursos/img/album/".$album->imagen_album)){
        $img_src = "../../../recursos/img/album/".$album->imagen_album;
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Editar Álbum</title>
    <link rel="icon" href="../../../recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/toastr/toastr.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li></ul>
        <ul class="navbar-nav ml-auto"><li class="nav-item"><a class="nav-link" href="../../backend/panel/liberate_user.php"><i class="fas fa-sign-out-alt"></i></a></li></ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="./dashboard.php" class="brand-link"><img src="../../../recursos/img/system/mtv-logo.jpg" class="brand-image elevation-3" style="opacity: .8"><span class="brand-text font-weight-light">MTV Awards</span></a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image"><img src="../../../recursos/img/users/<?= $_SESSION["img"] ?>" class="img-circle elevation-2"></div>
                <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
            </div>
            <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"><?= mostrar_menu_lateral("ALBUMES") ?></ul></nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Editar Álbum</h1></div>
                    <div class="col-sm-6"><?php echo mostrar_breadcrumb('Editar Álbum', array(array('tarea'=>'Álbumes','href'=>'./albumes.php'), array('tarea'=>'Editar','href'=>'#'))); ?></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8 offset-md-2">
                        <div class="card card-warning">
                            <div class="card-header"><h3 class="card-title">Modificar Información</h3></div>
                            
                            <form action="../../backend/panel/update_album.php" method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id_album" value="<?= $album->id_album ?>">
                                <input type="hidden" name="img_actual" value="<?= $album->imagen_album ?>">
                                
                                <div class="card-body">
                                    
                                    <?php if($es_admin): ?>
                                        <div class="form-group">
                                            <label>Artista</label>
                                            <select class="form-control" name="id_artista">
                                                <?php foreach($lista_artistas as $art): ?>
                                                    <option value="<?= $art->id_artista ?>" <?= ($art->id_artista == $album->id_artista) ? 'selected' : '' ?>>
                                                        <?= $art->pseudonimo_artista ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    <?php else: ?>
                                        <input type="hidden" name="id_artista" value="<?= $album->id_artista ?>">
                                    <?php endif; ?>

                                    <div class="form-group">
                                        <label>Título</label>
                                        <input type="text" name="titulo" class="form-control" value="<?= $album->titulo_album ?>" required>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Fecha Lanzamiento</label>
                                                <input type="date" name="fecha_lanzamiento" class="form-control" value="<?= $album->fecha_lanzamiento_album ?>" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label>Género</label>
                                                <select class="form-control" name="id_genero" required>
                                                    <?php foreach($generos as $gen): ?>
                                                        <option value="<?= $gen->id_genero ?>" <?= ($gen->id_genero == $album->id_genero) ? 'selected' : '' ?>>
                                                            <?= $gen->nombre_genero ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Descripción</label>
                                        <textarea name="descripcion" class="form-control" rows="3"><?= $album->descripcion_album ?></textarea>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-8">
                                            <div class="form-group">
                                                <label>Cambiar Carátula</label>
                                                <div class="custom-file">
                                                    <input type="file" name="imagen_album" class="custom-file-input" id="inputFoto" onchange="previsualizar()" accept="image/*">
                                                    <label class="custom-file-label" for="inputFoto">Elegir nueva...</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-center">
                                            <img src="<?= $img_src ?>" id="img-preview" style="max-height: 100px; border-radius: 5px;">
                                        </div>
                                    </div>

                                </div>
                                <div class="card-footer text-right">
                                    <a href="./albumes.php" class="btn btn-secondary">Cancelar</a>
                                    <button type="submit" class="btn btn-warning">Guardar Cambios</button>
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

<script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
<script>
    $(function () { bsCustomFileInput.init(); });
    function previsualizar() {
        var input = document.getElementById('inputFoto');
        var img_preview = document.getElementById('img-preview');
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) { img_preview.src = e.target.result; }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>