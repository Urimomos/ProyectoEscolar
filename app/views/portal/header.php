<?php
    if (session_status() === PHP_SESSION_NONE) session_start();
    
    // CORRECCIÓN: Solo subimos 2 niveles (views -> app -> config)
    // Usamos __DIR__ para que sea a prueba de fallos sin importar desde dónde se incluya este archivo
    require_once __DIR__ . '/../../config/Constants.php';
    
    // Verificamos si hay sesión activa de AUDIENCIA (ID 599)
    $is_logged = isset($_SESSION["is_logged"]) && $_SESSION["is_logged"];
    $is_audiencia = isset($_SESSION["id_rol"]) && $_SESSION["id_rol"] == 599;
    
    // Definimos la URL de recursos
    $url_recursos = BASE_URL . "recursos/";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" href="<?= $url_recursos ?>img/system/mtv-logo.jpg" type="image/x-icon">
  <title>MTV Awards | Votaciones 2025</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="<?= $url_recursos ?>recursos_panel/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= $url_recursos ?>recursos_panel/css/adminlte.min.css">
  
  <style>
      .navbar-mtv { background-color: #000; border-bottom: 3px solid #ffd700; }
      .brand-text { color: #ffd700 !important; font-weight: bold; letter-spacing: 1px; }
      .hero-section {
          background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)), url('<?= $url_recursos ?>img/system/mtvawardsblack.jpg');
          background-size: cover;
          background-position: center;
          height: 400px;
          color: white;
          display: flex;
          align-items: center;
          justify-content: center;
          text-align: center;
      }
      .card-voto:hover { transform: scale(1.05); transition: 0.3s; cursor: pointer; border: 2px solid #ffd700; }
  </style>
</head>
<body class="hold-transition layout-top-nav layout-navbar-fixed dark-mode">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand-md navbar-mtv navbar-dark">
    <div class="container">
      <a href="<?= BASE_URL ?>app/views/portal/index.php" class="navbar-brand">
        <img src="<?= $url_recursos ?>img/system/mtv-logo.jpg" alt="MTV Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text">MTV AWARDS</span>
      </a>

      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <ul class="navbar-nav">
          <li class="nav-item">
            <a href="index.php" class="nav-link">Inicio</a>
          </li>
          <li class="nav-item">
            <a href="#categorias" class="nav-link">Categorías</a>
          </li>
        </ul>
      </div>

      <ul class="order-1 order-md-3 navbar-nav navbar-no-expand ml-auto">
        <?php if($is_logged && $is_audiencia): ?>
            <li class="nav-item dropdown">
                <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="nav-link dropdown-toggle">
                    <?php
                        // --- LÓGICA DE IMAGEN DE USUARIO ---
                        // 1. Imagen por defecto
                        $img_user_url = BASE_URL . "recursos/img/users/user.png"; 
                        
                        if(isset($_SESSION["img"]) && !empty($_SESSION["img"])){
                            $foto_sess = $_SESSION["img"];
                            // Rutas Físicas (para comprobar existencia)
                            $ruta_fisica_u = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $foto_sess;
                            $ruta_fisica_a = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $foto_sess;

                            // Comprobar y asignar URL
                            if(file_exists($ruta_fisica_u)){
                                $img_user_url = BASE_URL . "recursos/img/users/" . $foto_sess;
                            } elseif(file_exists($ruta_fisica_a)){
                                $img_user_url = BASE_URL . "recursos/img/artistas/" . $foto_sess;
                            }
                        }
                    ?>
                    <img src="<?= $img_user_url ?>" class="user-image img-circle elevation-2" style="width: 30px; height: 30px; object-fit: cover;" alt="User Image">
                    <?= $_SESSION['nickname'] ?>
                </a>
                <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0 shadow">
                    <li><a href="../../backend/panel/liberate_user.php" class="dropdown-item text-danger">Cerrar Sesión</a></li>
                </ul>
            </li>
        <?php else: ?>
            <li class="nav-item">
                <a href="../../../login.php" class="btn btn-outline-warning btn-sm mr-2">Iniciar Sesión</a>
            </li>
            <li class="nav-item">
                <a href="registro.php" class="btn btn-warning btn-sm text-dark">Registrarse</a>
            </li>
        <?php endif; ?>
      </ul>
    </div>
  </nav>