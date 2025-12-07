<?php
    if (session_status() === PHP_SESSION_NONE) session_start();
    require_once '../../config/Constants.php';
    
    $url_recursos = BASE_URL . "recursos/";
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MTV Awards | Registro de Fans</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link rel="stylesheet" href="<?= $url_recursos ?>recursos_panel/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="<?= $url_recursos ?>recursos_panel/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <link rel="stylesheet" href="<?= $url_recursos ?>recursos_panel/css/adminlte.min.css">
  <link rel="stylesheet" href="<?= $url_recursos ?>recursos_panel/plugins/toastr/toastr.min.css">

  <style>
      body {
          background-image: url('<?= $url_recursos ?>img/system/mtvawardsblack.jpg');
          background-size: cover;
          background-position: center;
      }
      .register-box { width: 400px; margin-top: 50px; }
      .card { border: 2px solid #ffd700; background-color: rgba(0,0,0,0.85) !important; }
      .register-logo a { color: #ffd700 !important; font-weight: bold; text-shadow: 2px 2px 4px #000; }
      .btn-warning { background-color: #ffd700; border-color: #ffd700; color: #000; font-weight: bold; }
      .login-box-msg { color: #fff; }
  </style>
</head>
<body class="hold-transition register-page">
<div class="register-box">
  <div class="register-logo">
    <a href="./index.php"><b>MTV</b> AWARDS</a>
  </div>

  <div class="card">
    <div class="card-body register-card-body text-white" style="background: transparent;">
      <p class="login-box-msg">Regístrate para votar por tus ídolos</p>

      <form action="../../backend/portal/create_audiencia.php" method="post">
        
        <div class="input-group mb-3">
          <input type="text" name="nombre" class="form-control" placeholder="Nombre" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-user"></span></div>
          </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="input-group mb-3">
                    <input type="text" name="ap_usuario" class="form-control" placeholder="Apellido P." required>
                </div>
            </div>
            <div class="col-6">
                <div class="input-group mb-3">
                    <input type="text" name="am_usuario" class="form-control" placeholder="Apellido M.">
                </div>
            </div>
        </div>

        <div class="form-group text-center">
            <div class="icheck-warning d-inline mr-3">
                <input type="radio" id="sexoM" name="sexo" value="1" checked>
                <label for="sexoM">Masculino</label>
            </div>
            <div class="icheck-warning d-inline">
                <input type="radio" id="sexoF" name="sexo" value="0">
                <label for="sexoF">Femenino</label>
            </div>
        </div>

        <div class="input-group mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-envelope"></span></div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>

        <div class="input-group mb-3">
          <input type="password" name="repassword" class="form-control" placeholder="Repetir contraseña" required>
          <div class="input-group-append">
            <div class="input-group-text"><span class="fas fa-lock"></span></div>
          </div>
        </div>

        <div class="row">
          <div class="col-12">
            <button type="submit" class="btn btn-warning btn-block">Crear Cuenta</button>
          </div>
        </div>
      </form>

      <div class="social-auth-links text-center">
        <p>- O -</p>
        <a href="../../../index.php" class="text-warning">Ya tengo cuenta, iniciar sesión</a>
        <br>
        <a href="./index.php" class="text-light"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
      </div>
    </div>
  </div>
</div>

<script src="<?= $url_recursos ?>recursos_panel/plugins/jquery/jquery.min.js"></script>
<script src="<?= $url_recursos ?>recursos_panel/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?= $url_recursos ?>recursos_panel/js/adminlte.min.js"></script>
<script src="<?= $url_recursos ?>recursos_panel/plugins/toastr/toastr.min.js"></script>
<script>
    $(function () {
        <?php 
            if(isset($_SESSION['message'])){
                $type = $_SESSION['message']["type"];
                $title = $_SESSION['message']["title"];
                $desc = $_SESSION['message']["description"];
                echo "toastr.{$type}('{$desc}', '{$title}');";
                unset($_SESSION['message']);         
            }
        ?>
    });
</script>
</body>
</html>