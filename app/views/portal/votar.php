<?php
    require_once 'header.php'; 
    require_once '../../models/Tabla_votos.php';

    if(!isset($_GET['categoria'])){
        echo "<script>window.location.href='index.php';</script>";
        exit();
    }
    
    $id_cat = intval($_GET['categoria']);
    $model = new Tabla_votos();
    
    $nombre_categoria = $model->getNombreCategoria($id_cat);
    $nominados = $model->getNominadosPorCategoria($id_cat);
    
    $id_usuario_actual = isset($_SESSION['id_usuario']) ? $_SESSION['id_usuario'] : 0;
?>

<div class="content-wrapper" style="background-color: #121212; min-height: 100vh;">
    
    <div class="content-header">
        <div class="container text-center mt-4 mb-4">
            <h1 class="text-warning display-4 font-weight-bold text-uppercase" style="letter-spacing: 2px;">
                <?= $nombre_categoria ?>
            </h1>
            <p class="text-white lead">Elige a tu favorito. Cada voto cuenta.</p>
            <a href="index.php" class="btn btn-outline-secondary btn-sm mt-2"><i class="fas fa-arrow-left"></i> Volver a Categorías</a>
        </div>
    </div>

    <div class="content">
        <div class="container">
            <div class="row d-flex justify-content-center">
                
                <?php if(!empty($nominados)): ?>
                    <?php foreach($nominados as $nom): ?>
                        <?php 
                            // -----------------------------------------------------------
                            // CORRECCIÓN DE RUTAS FÍSICAS (WINDOWS COMPATIBLE)
                            // -----------------------------------------------------------
                            // Usamos la constante DS (Directory Separator) que es '\' en Windows y '/' en Linux
                            
                            $ruta_fisica_artistas = ROOT_PATH . "recursos" . DS . "img" . DS . "artistas" . DS;
                            $ruta_fisica_users    = ROOT_PATH . "recursos" . DS . "img" . DS . "users" . DS;
                            $ruta_fisica_album    = ROOT_PATH . "recursos" . DS . "img" . DS . "album" . DS;

                            // URL por defecto (Web)
                            $img_url = BASE_URL . "recursos/img/system/mtv-logo.jpg";
                            
                            $nombre_candidato = "Desconocido";
                            $subtitulo = "";
                            
                            // --- CASO A: ARTISTA ---
                            if(!empty($nom->pseudonimo_artista) && empty($nom->titulo_album)){
                                $nombre_candidato = $nom->pseudonimo_artista;
                                $subtitulo = "Artista Nominado";
                                
                                if(!empty($nom->foto_artista)){
                                    $foto = $nom->foto_artista;
                                    
                                    // 1. Buscamos en carpeta 'artistas'
                                    if(file_exists($ruta_fisica_artistas . $foto)){
                                        $img_url = BASE_URL . "recursos/img/artistas/" . $foto;
                                    }
                                    // 2. Buscamos en carpeta 'users'
                                    elseif(file_exists($ruta_fisica_users . $foto)){
                                        $img_url = BASE_URL . "recursos/img/users/" . $foto;
                                    }
                                    // 3. Intento corrección PNG/JPG (Caso The Weeknd)
                                    else {
                                        // Si en BD dice .jpg pero el archivo es .png
                                        $foto_png = str_replace('.jpg', '.png', $foto);
                                        $foto_jpg = str_replace('.png', '.jpg', $foto);

                                        if(file_exists($ruta_fisica_artistas . $foto_png)){
                                            $img_url = BASE_URL . "recursos/img/artistas/" . $foto_png;
                                        } elseif(file_exists($ruta_fisica_users . $foto_png)){
                                            $img_url = BASE_URL . "recursos/img/users/" . $foto_png;
                                        } elseif(file_exists($ruta_fisica_artistas . $foto_jpg)){
                                            $img_url = BASE_URL . "recursos/img/artistas/" . $foto_jpg;
                                        }
                                    }
                                }
                            }
                            // --- CASO B: ÁLBUM ---
                            elseif(!empty($nom->titulo_album)){
                                $nombre_candidato = $nom->titulo_album;
                                $subtitulo = "De: " . $nom->artista_del_album;
                                
                                if(!empty($nom->imagen_album)){
                                    if(file_exists($ruta_fisica_album . $nom->imagen_album)){
                                        $img_url = BASE_URL . "recursos/img/album/" . $nom->imagen_album;
                                    }
                                } else {
                                    $img_url = BASE_URL . "recursos/img/system/album.png";
                                }
                            }

                            // Botón de voto
                            $ya_voto = false;
                            if($is_logged && $is_audiencia){
                                $ya_voto = $model->haVotado($nom->id_nominacion, $id_usuario_actual);
                            }
                        ?>

                        <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                            <div class="card bg-black border-warning shadow-lg h-100" style="border: 1px solid #333;">
                                <div style="height: 250px; overflow: hidden; position: relative;">
                                    <img src="<?= $img_url ?>" class="card-img-top" style="width: 100%; height: 100%; object-fit: cover; filter: brightness(0.9);">
                                    <div class="position-absolute top-0 right-0 bg-warning text-dark px-2 py-1 font-weight-bold">
                                        <?= number_format($nom->contador_nominacion) ?> Votos
                                    </div>
                                </div>
                                
                                <div class="card-body text-center">
                                    <h4 class="text-white font-weight-bold mb-0"><?= $nombre_candidato ?></h4>
                                    <p class="text-muted text-sm"><?= $subtitulo ?></p>
                                    <hr style="border-color: #333;">

                                    <?php if(!$is_logged): ?>
                                        <a href="../../../index.php" class="btn btn-outline-secondary btn-block">Inicia sesión</a>
                                    <?php elseif($ya_voto): ?>
                                        <button class="btn btn-success btn-block disabled" disabled><i class="fas fa-check-circle"></i> Votado</button>
                                    <?php else: ?>
                                        <form action="../../backend/portal/registrar_voto.php" method="post">
                                            <input type="hidden" name="id_nominacion" value="<?= $nom->id_nominacion ?>">
                                            <input type="hidden" name="id_categoria" value="<?= $id_cat ?>">
                                            <button type="submit" class="btn btn-warning btn-block font-weight-bold hover-effect"><i class="fas fa-vote-yea"></i> VOTAR</button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>

                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="col-12 text-center mt-5">
                        <div class="alert alert-dark text-white border-secondary" style="display: inline-block; padding: 20px 40px;">
                            <i class="fas fa-info-circle fa-2x mb-3 text-warning"></i><br>
                            <h5>Aún no hay candidatos nominados en esta categoría.</h5>
                            <p class="mb-0">
                                Por favor, ingresa al <strong>Panel de Administrador</strong> y registra<br> 
                                nominaciones para la categoría: <strong><?= $nombre_categoria ?></strong>.
                            </p>
                        </div>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </div>
    <br><br>
</div>

<?php require_once 'footer.php'; ?>