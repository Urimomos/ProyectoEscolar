<?php
    // Rutas de inclusión de PHP (3 niveles hacia atrás para llegar a app)
    require_once '../../../helpers/menu_lateral.php';
    require_once '../../../helpers/funciones_globales.php';
    require_once '../../../config/Connect.php'; // Necesario para crear instancias
    
    require_once '../../../models/nominaciones/Tabla_nominaciones.php';
    require_once '../../../models/Tabla_categorias.php';
    require_once '../../../models/Tabla_artistas.php';
    require_once '../../../models/Tabla_albumes.php';

    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["id_rol"] != 749)){
        header("location: ../dashboard.php");
        exit();
    }

    $modelNominaciones = new Tabla_nominaciones();
    $nominaciones = $modelNominaciones->readAllNominaciones();

    $modelCat = new Tabla_categorias();
    $categorias = $modelCat->readAllCategorias();

    $modelArt = new Tabla_artistas();
    $artistas = $modelArt->readAllArtistas();

    $modelAlb = new Tabla_albumes();
    $albumes = $modelAlb->readAllAlbumes();
    
    // --- SOLUCIÓN DE RUTAS DE IMAGEN ---
    // Estamos en: app/views/panel/nominaciones/
    // Queremos ir a: recursos/
    // Ruta: ../../../../recursos/
    $path_recursos = "../../../../recursos";
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>MTV Awards | Nominaciones</title>
    
    <link rel="icon" href="<?= $path_recursos ?>/img/system/mtv-logo.jpg" type="image/x-icon">
    
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="<?= $path_recursos ?>/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="<?= $path_recursos ?>/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="<?= $path_recursos ?>/recursos_panel/plugins/toastr/toastr.min.css">
    <link rel="stylesheet" href="<?= $path_recursos ?>/recursos_panel/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li></ul>
    </nav>
    
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="../dashboard.php" class="brand-link">
            <img src="<?= $path_recursos ?>/img/system/mtv-logo.jpg" class="brand-image elevation-3" style="opacity: .8">
            <span class="brand-text font-weight-light">MTV Awards</span>
        </a>
        <div class="sidebar">
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="<?= $path_recursos ?>/img/users/<?= $_SESSION["img"] ?>" class="img-circle elevation-2" alt="User">
                </div>
                <div class="info"><a href="#" class="d-block"><?= $_SESSION["nickname"] ?></a></div>
            </div>
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <?= mostrar_menu_lateral("NOMINACIONES") ?>
                </ul>
            </nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Gestión de Nominaciones</h1></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-purple">
                            <div class="card-header"><h3 class="card-title">Nueva Nominación</h3></div>
                            <form action="../../../backend/panel/nominaciones/create.php" method="post">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Categoría</label>
                                        <select class="form-control" name="id_categoria" required>
                                            <option value="">-- Seleccionar --</option>
                                            <?php foreach($categorias as $cat): ?>
                                                <option value="<?= $cat->id_categoria_nominacion ?>"><?= $cat->nombre_categoria_nominacion ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Tipo</label>
                                        <div class="row">
                                            <div class="col-6">
                                                <div class="icheck-primary">
                                                    <input type="radio" id="radioArtista" name="tipo" value="artista" checked onchange="toggleTipo()">
                                                    <label for="radioArtista">Artista</label>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="icheck-primary">
                                                    <input type="radio" id="radioAlbum" name="tipo" value="album" onchange="toggleTipo()">
                                                    <label for="radioAlbum">Álbum</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="form-group" id="groupArtista">
                                        <label>Artista</label>
                                        <select class="form-control" name="id_artista">
                                            <option value="">-- Buscar Artista --</option>
                                            <?php foreach($artistas as $art): ?>
                                                <option value="<?= $art->id_artista ?>"><?= $art->pseudonimo_artista ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>

                                    <div class="form-group" id="groupAlbum" style="display:none;">
                                        <label>Álbum</label>
                                        <select class="form-control" name="id_album">
                                            <option value="">-- Buscar Álbum --</option>
                                            <?php foreach($albumes as $alb): ?>
                                                <option value="<?= $alb->id_album ?>"><?= $alb->titulo_album ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-purple btn-block">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Nominados</h3></div>
                            <div class="card-body">
                                <table id="table-nominaciones" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>Categoría</th>
                                            <th>Nominado</th>
                                            <th>Tipo</th>
                                            <th>Imagen</th>
                                            <th>Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($nominaciones as $nom): ?>
                                            <?php 
                                                $nombre = "";
                                                $tipo = "";
                                                $img = $path_recursos . "/img/system/mtv-logo.jpg"; // Imagen por defecto
                                        
                                                // --- LÓGICA PARA ARTISTA ---
                                                if(!empty($nom->pseudonimo_artista)){
                                                    $nombre = $nom->pseudonimo_artista;
                                                    $tipo = '<span class="badge badge-info">Artista</span>';
                                                    
                                                    if(!empty($nom->foto_artista)){
                                                        // Definimos las rutas relativas físicas para preguntar si existen
                                                        $ruta_en_artistas = "../../../../recursos/img/artistas/" . $nom->foto_artista;
                                                        $ruta_en_users    = "../../../../recursos/img/users/" . $nom->foto_artista;
                                                    
                                                        // 1. Preguntamos: ¿Está en la carpeta de artistas?
                                                        if(file_exists($ruta_en_artistas)){
                                                            $img = $path_recursos . "/img/artistas/" . $nom->foto_artista;
                                                        } 
                                                        // 2. Si no, preguntamos: ¿Está en la carpeta de usuarios?
                                                        elseif(file_exists($ruta_en_users)){
                                                            $img = $path_recursos . "/img/users/" . $nom->foto_artista;
                                                        }
                                                    }
                                                } 
                                                // --- LÓGICA PARA ÁLBUM ---
                                                elseif(!empty($nom->titulo_album)){
                                                    $nombre = $nom->titulo_album;
                                                    $tipo = '<span class="badge badge-warning">Álbum</span>';
                                                    
                                                    if(!empty($nom->imagen_album)){
                                                        // Verificamos si existe en la carpeta album
                                                        $ruta_en_album = "../../../../recursos/img/album/" . $nom->imagen_album;
                                                        if(file_exists($ruta_en_album)){
                                                            $img = $path_recursos . "/img/album/" . $nom->imagen_album;
                                                        } else {
                                                            $img = $path_recursos . "/img/system/album.png";
                                                        }
                                                    } else {
                                                        $img = $path_recursos . "/img/system/album.png";
                                                    }
                                                }
                                            ?>
                                        <tr>
                                            <td><strong><?= $nom->nombre_categoria_nominacion ?></strong></td>
                                            <td><?= $nombre ?></td>
                                            <td><?= $tipo ?></td>
                                            <td class="text-center">
                                                <img src="<?= $img ?>" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; border: 2px solid #6f42c1;" alt="Img">
                                            </td>
                                            <td>
                                                <a href="../../../backend/panel/nominaciones/delete.php?id=<?= $nom->id_nominacion ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Retirar nominación?');"><i class="fas fa-trash"></i></a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<script src="<?= $path_recursos ?>/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="<?= $path_recursos ?>/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= $path_recursos ?>/recursos_panel/js/adminlte.min.js"></script>
<script src="<?= $path_recursos ?>/recursos_panel/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="<?= $path_recursos ?>/recursos_panel/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="<?= $path_recursos ?>/recursos_panel/plugins/toastr/toastr.min.js"></script>

<script>
    function toggleTipo(){
        if(document.getElementById('radioArtista').checked){
            document.getElementById('groupArtista').style.display = 'block';
            document.getElementById('groupAlbum').style.display = 'none';
        } else {
            document.getElementById('groupArtista').style.display = 'none';
            document.getElementById('groupAlbum').style.display = 'block';
        }
    }

    $(function () {
        $('#table-nominaciones').DataTable({ "language": { "url": "//cdn.datatables.net/plug-ins/1.10.21/i18n/Spanish.json" } });
        <?php if(isset($_SESSION['message'])){ if(function_exists('mostrar_alerta_mensaje')){ echo mostrar_alerta_mensaje($_SESSION['message']["type"], $_SESSION['message']["description"],$_SESSION['message']["title"]); } unset($_SESSION['message']); } ?>
    });
</script>
</body>
</html>