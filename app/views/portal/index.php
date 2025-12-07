<?php
    require_once 'header.php'; // Incluimos la cabecera (mismo directorio)
    
    // CORRECCIÓN: Solo subimos 2 niveles para llegar a 'app'
    require_once '../../models/Tabla_categorias.php';
    
    $modelCat = new Tabla_categorias();
    $categorias = $modelCat->readAllCategorias();
?>

  <div class="content-wrapper">
    
    <div class="hero-section">
        <div class="container">
            <h1 class="display-3 font-weight-bold text-uppercase" style="text-shadow: 2px 2px 8px #000;">Vota por tus favoritos</h1>
            <p class="lead" style="text-shadow: 1px 1px 5px #000;">La noche más importante de la música ha llegado. Tú decides quién gana.</p>
            
            <?php if(!$is_logged): ?>
                <a href="registro.php" class="btn btn-lg btn-warning mt-3 font-weight-bold">¡Regístrate para Votar!</a>
            <?php else: ?>
                <a href="#categorias" class="btn btn-lg btn-primary mt-3 font-weight-bold">Comenzar a Votar</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="content mt-5" id="categorias">
      <div class="container">
        
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="text-uppercase border-bottom border-warning d-inline-block pb-2">Categorías Abiertas</h2>
                <p class="text-muted mt-2">Selecciona una categoría para ver a los nominados</p>
            </div>
        </div>

        <div class="row">
            <?php if(!empty($categorias)): ?>
                <?php foreach($categorias as $cat): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card card-outline card-warning h-100 shadow-sm card-voto" onclick="window.location.href='votar.php?categoria=<?= $cat->id_categoria_nominacion ?>'">
                            <div class="card-body text-center">
                                <i class="fas fa-trophy fa-3x text-warning mb-3"></i>
                                <h4 class="font-weight-bold text-uppercase"><?= $cat->nombre_categoria_nominacion ?></h4>
                                <p class="card-text text-sm"><?= $cat->descripcion_categoria_nominacion ?></p>
                                <p class="text-muted text-xs"><i class="far fa-clock"></i> Cierra: <?= date("d/m/Y", strtotime($cat->fecha_categoria_nominacion)) ?></p>
                            </div>
                            <div class="card-footer bg-warning text-dark font-weight-bold text-center">
                                VER NOMINADOS <i class="fas fa-arrow-right ml-2"></i>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <div class="alert alert-info">Aún no hay categorías disponibles para votación.</div>
                </div>
            <?php endif; ?>
        </div>

      </div></div></div><?php require_once 'footer.php'; ?>