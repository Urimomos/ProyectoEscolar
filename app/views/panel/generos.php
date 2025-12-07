<?php
    require_once '../../helpers/menu_lateral.php';
    require_once '../../helpers/funciones_globales.php';
    require_once '../../models/Tabla_generos.php';
    session_start();

    if(!isset($_SESSION["is_logged"]) || ($_SESSION["id_rol"] != 749)){ // Solo Admin
        header("location: ./dashboard.php");
        exit();
    }

    $tabla = new Tabla_generos();
    $generos = $tabla->readAllGeneros();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MTV Awards | Géneros</title>
    <link rel="icon" href="../../../recursos/img/system/mtv-logo.jpg" type="image/x-icon">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/fontawesome-free/css/all.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/css/adminlte.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="../../../recursos/recursos_panel/plugins/toastr/toastr.min.css">
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand navbar-white navbar-light">
        <ul class="navbar-nav"><li class="nav-item"><a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a></li></ul>
    </nav>
    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="./dashboard.php" class="brand-link"><span class="brand-text font-weight-light">MTV Awards</span></a>
        <div class="sidebar">
            <nav class="mt-2"><ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"><?= mostrar_menu_lateral("GENEROS") ?></ul></nav>
        </div>
    </aside>

    <div class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6"><h1>Catálogo de Géneros</h1></div>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-primary">
                            <div class="card-header"><h3 class="card-title">Nuevo Género</h3></div>
                            <form action="../../backend/panel/create_genero.php" method="post">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label>Nombre del Género</label>
                                        <input type="text" name="nombre" class="form-control" placeholder="Ej: K-Pop" required>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <button type="submit" class="btn btn-primary btn-block">Guardar</button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header"><h3 class="card-title">Listado</h3></div>
                            <div class="card-body p-0">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th style="width: 10px">#</th>
                                            <th>Nombre</th>
                                            <th style="width: 40px">Acción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach($generos as $gen): ?>
                                        <tr>
                                            <td><?= $gen->id_genero ?></td>
                                            <td><?= $gen->nombre_genero ?></td>
                                            <td>
                                                <a href="../../backend/panel/delete_genero.php?id=<?= $gen->id_genero ?>" class="btn btn-danger btn-sm" onclick="return confirm('¿Borrar este género?');"><i class="fas fa-trash"></i></a>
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
<script src="../../../recursos/recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../../../recursos/recursos_panel/js/adminlte.min.js"></script>
<script src="../../../recursos/recursos_panel/plugins/toastr/toastr.min.js"></script>
<script>
    $(function () {
        <?php if(isset($_SESSION['message'])){ if(function_exists('mostrar_alerta_mensaje')){ echo mostrar_alerta_mensaje($_SESSION['message']["type"], $_SESSION['message']["description"],$_SESSION['message']["title"]); } unset($_SESSION['message']); } ?>
    });
</script>
</body>
</html>