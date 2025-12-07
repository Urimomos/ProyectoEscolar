<?php
    require_once 'header.php';
    require_once '../../config/Connect.php';

    if(!isset($_GET['id'])){ echo "<script>window.location.href='index.php';</script>"; exit(); }
    $id = intval($_GET['id']);

    $pdo = new Connect();
    
    // 1. Datos Artista
    $sql = "SELECT a.*, u.imagen_usuario, g.nombre_genero 
            FROM artistas a 
            INNER JOIN usuarios u ON a.id_usuario = u.id_usuario 
            INNER JOIN generos g ON a.id_genero = g.id_genero 
            WHERE a.id_artista = :id";
    $stmt = $pdo->connect->prepare($sql);
    $stmt->execute([':id' => $id]);
    $art = $stmt->fetch(PDO::FETCH_OBJ);

    if(!$art){ echo "<div class='container text-white mt-5'>Artista no encontrado</div>"; exit(); }

    // 2. Álbumes (Trayectoria)
    $sqlAlb = "SELECT * FROM albumes WHERE id_artista = :id ORDER BY fecha_lanzamiento_album DESC";
    $stmtAlb = $pdo->connect->prepare($sqlAlb);
    $stmtAlb->execute([':id' => $id]);
    $albumes = $stmtAlb->fetchAll(PDO::FETCH_OBJ);

    // Imagen
    $img = BASE_URL . "recursos/img/users/user.png";
    $rf_a = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS . $art->imagen_usuario;
    $rf_u = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS . $art->imagen_usuario;
    if(file_exists($rf_a)) $img = BASE_URL . "recursos/img/artistas/" . $art->imagen_usuario;
    elseif(file_exists($rf_u)) $img = BASE_URL . "recursos/img/users/" . $art->imagen_usuario;
?>

<div class="content-wrapper" style="background-color: #121212;">
    <div class="position-relative" style="height: 350px; overflow: hidden;">
        <img src="<?= $img ?>" style="width: 100%; height: 100%; object-fit: cover; filter: blur(5px) brightness(0.5);">
        <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center flex-column" style="top:0; left:0;">
            <img src="<?= $img ?>" class="rounded-circle shadow-lg mb-3" style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #ffd700;">
            <h1 class="text-white font-weight-bold display-4"><?= $art->pseudonimo_artista ?></h1>
            <span class="badge badge-warning text-lg"><?= $art->nombre_genero ?></span>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-8 offset-md-2 text-center text-white mb-5">
                <h3 class="text-warning border-bottom border-secondary pb-2 mb-3">Biografía</h3>
                <p class="lead"><?= !empty($art->biografia_artista) ? $art->biografia_artista : "Sin biografía disponible." ?></p>
                <p class="text-muted"><i class="fas fa-flag"></i> Nacionalidad: <?= $art->nacionalidad_artista ?></p>
            </div>
        </div>

        <h3 class="text-white text-center mb-4 text-uppercase">Discografía</h3>
        <div class="row justify-content-center">
            <?php if(!empty($albumes)): ?>
                <?php foreach($albumes as $alb): ?>
                    <?php
                        $img_alb = BASE_URL . "recursos/img/system/album.png";
                        $rf_alb = ROOT_PATH . "recursos" . DS . "img" . DS . "album" . DS . $alb->imagen_album;
                        if(!empty($alb->imagen_album) && file_exists($rf_alb)) $img_alb = BASE_URL . "recursos/img/album/" . $alb->imagen_album;
                    ?>
                    <div class="col-md-3 mb-4">
                        <div class="card bg-black border-secondary h-100 card-voto" onclick="window.location.href='album_detalle.php?id=<?= $alb->id_album ?>'">
                            <img src="<?= $img_alb ?>" class="card-img-top" style="height: 200px; object-fit: cover;">
                            <div class="card-body text-center">
                                <h5 class="text-white text-truncate"><?= $alb->titulo_album ?></h5>
                                <p class="text-muted text-sm"><?= date("Y", strtotime($alb->fecha_lanzamiento_album)) ?></p>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="text-muted">Este artista aún no tiene álbumes registrados.</p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>