<?php
$listVideogame = $listVideogame ?? [];
$errors = $errors ?? [];
?>
<section class="page-hero py-5" aria-labelledby="catalog-title">
    <div class="container">
        <p class="eyebrow"><i class="fa-solid fa-gamepad me-2"></i>Catálogo público</p>
        <h2 id="catalog-title" class="display-5 fw-bold text-white">Encuentra tu siguiente juego</h2>
        <p class="lead text-white-50 mb-0">Explora títulos, plataformas, géneros y disponibilidad.</p>
    </div>
</section>

<section class="py-5" aria-labelledby="catalog-list-title">
    <div class="container">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-warning" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p class="mb-1"><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <h2 id="catalog-list-title" class="h3 fw-bold mb-1">Todos los videojuegos</h2>
                <p class="text-secondary mb-0"><span id="catalog-count"><?= count($listVideogame) ?></span> títulos</p>
            </div>
            <div class="search-control">
                <label for="videogame-search" class="form-label fw-semibold">Buscar en el catálogo</label>
                <div class="input-group">
                    <span class="input-group-text" aria-hidden="true"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input
                        id="videogame-search"
                        class="form-control"
                        type="search"
                        placeholder="Título, plataforma o género"
                        autocomplete="off">
                </div>
            </div>
        </div>

        <?php if (empty($listVideogame)): ?>
            <div class="empty-state text-center p-5">
                <i class="fa-solid fa-box-open fs-1 text-primary mb-3" aria-hidden="true"></i>
                <h3 class="h5 fw-bold">Aún no hay videojuegos registrados</h3>
                <p class="text-secondary mb-0">Vuelve pronto para descubrir títulos del inventario.</p>
            </div>
        <?php else: ?>
            <div id="videogame-grid" class="row g-4">
                <?php foreach ($listVideogame as $videogame): ?>
                    <?php
                    $title = (string)$videogame->getTitle();
                    $platform = (string)$videogame->getPlatform();
                    $genre = (string)$videogame->getGenre();
                    $searchText = mb_strtolower($title . " " . $platform . " " . $genre, "UTF-8");
                    ?>
                    <div
                        class="col-sm-6 col-xl-4"
                        data-videogame-card
                        data-search="<?= htmlspecialchars($searchText, ENT_QUOTES, 'UTF-8') ?>">
                        <article class="card game-card h-100">
                            <div class="game-card-art" aria-hidden="true">
                                <i class="fa-solid fa-gamepad"></i>
                            </div>
                            <div class="card-body d-flex flex-column p-4">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                                    <span class="badge platform-badge">
                                        <?= htmlspecialchars($platform, ENT_QUOTES, 'UTF-8') ?>
                                    </span>
                                    <?php if ($videogame->getStock() > 0): ?>
                                        <span class="badge text-bg-success">Disponible</span>
                                    <?php else: ?>
                                        <span class="badge text-bg-secondary">Agotado</span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="h5 fw-bold"><?= htmlspecialchars($title, ENT_QUOTES, 'UTF-8') ?></h3>
                                <p class="text-secondary mb-4">
                                    <i class="fa-solid fa-tags me-1" aria-hidden="true"></i>
                                    <?= htmlspecialchars($genre, ENT_QUOTES, 'UTF-8') ?>
                                </p>
                                <div class="mt-auto d-flex justify-content-between align-items-end">
                                    <div>
                                        <span class="small text-secondary d-block">Precio</span>
                                        <strong class="game-price">$<?= number_format((float)$videogame->getPrice(), 2) ?></strong>
                                    </div>
                                    <span class="small text-secondary">
                                        <?= (int)$videogame->getStock() ?> en existencia
                                    </span>
                                </div>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
            <p id="catalog-no-results" class="empty-state text-center p-4 mt-4" hidden>
                No se encontraron videojuegos que coincidan con la búsqueda.
            </p>
        <?php endif; ?>
    </div>
</section>
