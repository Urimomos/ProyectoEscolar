<?php
    require_once 'header.php';
    require_once '../../config/Connect.php';

    if(!isset($_GET['id'])){ echo "<script>window.location.href='index.php';</script>"; exit(); }
    $id = intval($_GET['id']);

    $pdo = new Connect();
    
    // 1. Datos Álbum + Artista
    $sql = "SELECT al.*, ar.pseudonimo_artista, g.nombre_genero 
            FROM albumes al 
            INNER JOIN artistas ar ON al.id_artista = ar.id_artista 
            INNER JOIN generos g ON al.id_genero = g.id_genero 
            WHERE al.id_album = :id";
    $stmt = $pdo->connect->prepare($sql);
    $stmt->execute([':id' => $id]);
    $alb = $stmt->fetch(PDO::FETCH_OBJ);

    if(!$alb){ echo "<div class='container text-white mt-5'>Álbum no encontrado</div>"; exit(); }

    // 2. Canciones
    $sqlCanciones = "SELECT * FROM canciones WHERE id_album = :id ORDER BY id_cancion ASC";
    $stmtC = $pdo->connect->prepare($sqlCanciones);
    $stmtC->execute([':id' => $id]);
    $canciones = $stmtC->fetchAll(PDO::FETCH_OBJ);

    // Imagen
    $img = BASE_URL . "recursos/img/system/album.png";
    $rf = ROOT_PATH . "recursos" . DS . "img" . DS . "album" . DS . $alb->imagen_album;
    if(!empty($alb->imagen_album) && file_exists($rf)) $img = BASE_URL . "recursos/img/album/" . $alb->imagen_album;
?>

<div class="content-wrapper" style="background-color: #121212;">
    <div class="container py-5">
        <div class="row">
            <div class="col-md-4 text-center mb-4">
                <img src="<?= $img ?>" class="img-fluid rounded shadow-lg mb-3" style="max-width: 300px; border: 1px solid #333;">
                <h2 class="text-white font-weight-bold"><?= $alb->titulo_album ?></h2>
                <h4 class="text-warning mb-3">
                    <a href="artista_detalle.php?id=<?= $alb->id_artista ?>" class="text-warning"><?= $alb->pseudonimo_artista ?></a>
                </h4>
                <span class="badge badge-secondary p-2"><?= $alb->nombre_genero ?></span>
                <span class="badge badge-light p-2"><?= date("d M Y", strtotime($alb->fecha_lanzamiento_album)) ?></span>
                <p class="text-muted mt-3"><?= $alb->descripcion_album ?></p>
            </div>

            <div class="col-md-8">
                <div class="card bg-dark text-white border-warning">
                    <div class="card-header border-bottom border-secondary">
                        <h3 class="card-title"><i class="fas fa-music mr-2"></i> Tracklist</h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-hover table-dark mb-0" style="background-color: transparent;">
                            <thead>
                                <tr>
                                    <th style="width: 50px;">#</th>
                                    <th>Título</th>
                                    <th class="text-right">Duración</th>
                                    <th class="text-center" style="width: 100px;">Escuchar</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($canciones)): ?>
                                    <?php $count=1; foreach($canciones as $track): ?>
                                    <tr>
                                        <td><?= $count++ ?></td>
                                        <td><strong><?= $track->nombre_cancion ?></strong></td>
                                        <td class="text-right"><?= $track->duracion_cancion ?></td>
                                        <td class="text-center">
                                            <?php if(!empty($track->url_cancion)): ?>
                                                <a href="<?= $track->url_cancion ?>" target="_blank" class="text-success mx-1" title="Spotify"><i class="fab fa-spotify fa-lg"></i></a>
                                            <?php endif; ?>
                                            <?php if(!empty($track->url_video_cancion)): ?>
                                                <a href="<?= $track->url_video_cancion ?>" target="_blank" class="text-danger mx-1" title="YouTube"><i class="fab fa-youtube fa-lg"></i></a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr><td colspan="4" class="text-center text-muted">No hay canciones registradas.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php require_once 'footer.php'; ?>