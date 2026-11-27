<?php
$listVideogame = $listVideogame ?? [];
$errors = $errors ?? [];
?>
<section class="page-hero py-5" aria-labelledby="inventory-title">
    <div class="container">
        <p class="eyebrow"><i class="fa-solid fa-lock me-2"></i>Administración</p>
        <h2 id="inventory-title" class="display-5 fw-bold text-white">Inventario de videojuegos</h2>
        <p class="lead text-white-50 mb-0">Administra títulos, existencias y precios registrados.</p>
    </div>
</section>

<section class="py-5" aria-labelledby="inventory-table-title">
    <div class="container">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                    <p class="mb-1"><?= htmlspecialchars((string)$error, ENT_QUOTES, 'UTF-8') ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 id="inventory-table-title" class="h3 fw-bold mb-1">Productos registrados</h2>
                <p class="text-secondary mb-0"><?= count($listVideogame) ?> videojuegos en inventario</p>
            </div>
            <a class="btn btn-primary" href="<?= $base ?>/inventario/new">
                <i class="fa-solid fa-plus me-2" aria-hidden="true"></i>Agregar videojuego
            </a>
        </div>

        <div class="table-responsive inventory-table-wrap">
            <table class="table align-middle mb-0">
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Título</th>
                        <th scope="col">Plataforma</th>
                        <th scope="col">Género</th>
                        <th scope="col">Stock</th>
                        <th scope="col">Precio</th>
                        <th scope="col" class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($listVideogame)): ?>
                        <tr>
                            <td colspan="7" class="text-center text-secondary py-5">No hay videojuegos registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($listVideogame as $videogame): ?>
                            <tr>
                                <th scope="row"><?= (int)$videogame->getId() ?></th>
                                <td class="fw-semibold"><?= htmlspecialchars((string)$videogame->getTitle(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="badge platform-badge"><?= htmlspecialchars((string)$videogame->getPlatform(), ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars((string)$videogame->getGenre(), ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int)$videogame->getStock() ?></td>
                                <td>$<?= number_format((float)$videogame->getPrice(), 2) ?></td>
                                <td>
                                    <div class="d-flex justify-content-end gap-2">
                                        <form method="post" action="<?= $base ?>/inventario/edit">
                                            <input type="hidden" name="id" value="<?= (int)$videogame->getId() ?>">
                                            <button class="btn btn-sm btn-outline-primary" type="submit" aria-label="Editar <?= htmlspecialchars((string)$videogame->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                                                <i class="fa-solid fa-pen" aria-hidden="true"></i>
                                                <span class="visually-hidden">Editar</span>
                                            </button>
                                        </form>
                                        <form method="post" action="<?= $base ?>/inventario/delete" onsubmit="return confirm('¿Estás seguro de eliminar este videojuego?');">
                                            <input type="hidden" name="id" value="<?= (int)$videogame->getId() ?>">
                                            <button class="btn btn-sm btn-outline-danger" type="submit" aria-label="Eliminar <?= htmlspecialchars((string)$videogame->getTitle(), ENT_QUOTES, 'UTF-8') ?>">
                                                <i class="fa-solid fa-trash" aria-hidden="true"></i>
                                                <span class="visually-hidden">Eliminar</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
