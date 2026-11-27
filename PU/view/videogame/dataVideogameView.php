<?php
$errors = $errors ?? [];
$objVideogame = $objVideogame ?? new Videogame();
$titleDlg = $titleDlg ?? "Videojuego";
$submitRoute = $objVideogame->getId() > 0 ? "edit" : "new";
?>
<section class="page-hero py-5" aria-labelledby="videogame-form-title">
    <div class="container">
        <p class="eyebrow"><i class="fa-solid fa-gamepad me-2"></i>Inventario</p>
        <h2 id="videogame-form-title" class="display-6 fw-bold text-white">
            <?= htmlspecialchars((string)$titleDlg, ENT_QUOTES, 'UTF-8') ?>
        </h2>
        <p class="text-white-50 mb-0">Completa los datos del videojuego.</p>
    </div>
</section>

<section class="py-5" aria-labelledby="videogame-form-heading">
    <div class="container">
        <div class="form-panel mx-auto">
            <h3 id="videogame-form-heading" class="h4 fw-bold mb-4">Datos del videojuego</h3>
            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger" role="alert">
                    <?php foreach ($errors as $error): ?>
                        <p class="mb-1"><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></p>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= $base ?>/inventario/<?= $submitRoute ?>">
                <input type="hidden" name="id" value="<?= (int)$objVideogame->getId() ?>">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-semibold" for="title">Título</label>
                        <input
                            class="form-control"
                            id="title"
                            name="title"
                            type="text"
                            maxlength="200"
                            value="<?= htmlspecialchars((string)$objVideogame->getTitle(), ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="platform">Plataforma</label>
                        <input
                            class="form-control"
                                id="platform"
                            name="platform"
                            type="text"
                            maxlength="100"
                            placeholder="Ej. PC, PlayStation, Xbox"
                            value="<?= htmlspecialchars((string)$objVideogame->getPlatform(), ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="genre">Género</label>
                        <input
                            class="form-control"
                            id="genre"
                            name="genre"
                            type="text"
                            maxlength="100"
                            value="<?= htmlspecialchars((string)$objVideogame->getGenre(), ENT_QUOTES, 'UTF-8') ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="stock">Unidades disponibles</label>
                        <input
                            class="form-control"
                            id="stock"
                            name="stock"
                            type="number"
                            min="0"
                            step="1"
                            value="<?= (int)$objVideogame->getStock() ?>"
                            required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold" for="price">Precio unitario</label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input
                                class="form-control"
                                id="price"
                                name="price"
                                type="number"
                                min="0"
                                step="0.01"
                                value="<?= htmlspecialchars((string)$objVideogame->getPrice(), ENT_QUOTES, 'UTF-8') ?>"
                                required>
                        </div>
                    </div>
                </div>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <button class="btn btn-primary" type="submit">
                        <i class="fa-solid fa-floppy-disk me-2" aria-hidden="true"></i>Guardar videojuego
                    </button>
                    <a class="btn btn-outline-secondary" href="<?= $base ?>/inventario/main">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</section>
