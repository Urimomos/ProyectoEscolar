<?php
    require_once 'header.php'; 
    require_once '../../models/Tabla_categorias.php';
    require_once '../../config/Connect.php'; // Necesario para consultas extra

    $modelCat = new Tabla_categorias();
    $categorias = $modelCat->readAllCategorias();

    // Consultar Artistas en Tendencia (Top 3 con más votos acumulados)
    $pdo = new Connect();
    $sqlTrend = "SELECT ar.id_artista, ar.pseudonimo_artista, ar.nacionalidad_artista, u.imagen_usuario, SUM(n.contador_nominacion) as total_votos
                 FROM artistas ar
                 INNER JOIN usuarios u ON ar.id_usuario = u.id_usuario
                 INNER JOIN nominaciones n ON ar.id_artista = n.id_artista
                 GROUP BY ar.id_artista
                 ORDER BY total_votos DESC LIMIT 3";
    $artistas_top = $pdo->connect->query($sqlTrend)->fetchAll(PDO::FETCH_OBJ);
?>

<div class="content-wrapper" style="background-color: #000;">
    
    <div class="hero-section">
        <div class="container">
            <h1 class="display-3 font-weight-bold text-uppercase" style="text-shadow: 2px 2px 8px #000; color: #fff;">MTV AWARDS 2025</h1>
            <p class="lead text-white" style="text-shadow: 1px 1px 5px #000;">Celebramos lo mejor de la música global.</p>
            <div class="mt-4">
                <span class="badge badge-warning p-2 text-md mr-2"><i class="far fa-calendar-alt"></i> Votaciones Abiertas: Diciembre 2025</span>
            </div>
            <?php if(!$is_logged): ?>
                <a href="registro.php" class="btn btn-lg btn-outline-light mt-4 font-weight-bold">Regístrate para Votar</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="bg-dark py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <img src="<?= BASE_URL ?>recursos/img/system/mtv-logo.jpg" class="img-fluid rounded shadow-lg" style="border: 2px solid #ffd700;">
                </div>
                <div class="col-md-6 text-white">
                    <h2 class="text-warning text-uppercase font-weight-bold">¿Qué son los MTV Awards?</h2>
                    <p class="lead">
                        Los <strong>MTV Music Awards</strong> son el reconocimiento más prestigioso de la industria musical, donde la voz de la audiencia es la única que importa.
                    </p>
                    <p>
                        Este año, honramos a los artistas que rompieron barreras, los álbumes que definieron el 2025 y los videos que no pudimos dejar de ver. Tu voto decide quién se lleva a casa el codiciado astronauta de plata.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="py-5" style="background-color: #121212;">
        <div class="container">
            <h2 class="text-center text-white text-uppercase mb-5 border-bottom border-warning d-inline-block pb-2">Artistas en Tendencia</h2>
            <div class="row justify-content-center">
                <?php if(!empty($artistas_top)): ?>
                    <?php foreach($artistas_top as $art): ?>
                        <?php
                            // Lógica Imagen
                            $img = BASE_URL . "recursos/img/system/user.png";
                            $ruta_fisica_a = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $art->imagen_usuario;
                            $ruta_fisica_u = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $art->imagen_usuario;
                            
                            if(file_exists($ruta_fisica_a)) $img = BASE_URL . "recursos/img/artistas/" . $art->imagen_usuario;
                            elseif(file_exists($ruta_fisica_u)) $img = BASE_URL . "recursos/img/users/" . $art->imagen_usuario;
                        ?>
                        <div class="col-md-4 mb-4">
                            <div class="card bg-black text-white border-warning h-100 card-voto" onclick="window.location.href='artista_detalle.php?id=<?= $art->id_artista ?>'">
                                <img src="<?= $img ?>" class="card-img-top" style="height: 300px; object-fit: cover; filter: grayscale(20%);">
                                <div class="card-body text-center">
                                    <h4 class="font-weight-bold text-warning"><?= $art->pseudonimo_artista ?></h4>
                                    <p class="text-muted"><?= $art->nacionalidad_artista ?></p>
                                    <span class="badge badge-light"><?= number_format($art->total_votos) ?> Votos Totales</span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-white text-center">Aún no hay tendencias registradas.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="content py-5" id="categorias" style="background-color: #000;">
      <div class="container">
        <h2 class="text-center text-white text-uppercase mb-5 border-bottom border-warning d-inline-block pb-2">Categorías Abiertas</h2>
        <div class="row">
            <?php if(!empty($categorias)): ?>
                <?php foreach($categorias as $cat): ?>
                    <div class="col-md-3 mb-4">
                        <div class="card card-outline card-warning h-100 shadow-sm card-voto bg-dark" onclick="window.location.href='votar.php?categoria=<?= $cat->id_categoria_nominacion ?>'">
                            <div class="card-body text-center">
                                <i class="fas fa-trophy fa-2x text-warning mb-3"></i>
                                <h5 class="font-weight-bold text-uppercase text-white"><?= $cat->nombre_categoria_nominacion ?></h5>
                                <p class="text-muted text-xs">Cierra: <?= date("d/m/Y", strtotime($cat->fecha_categoria_nominacion)) ?></p>
                            </div>
                            <div class="card-footer bg-warning text-dark font-weight-bold text-center text-sm">
                                VOTAR <i class="fas fa-arrow-right ml-1"></i>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
      </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>