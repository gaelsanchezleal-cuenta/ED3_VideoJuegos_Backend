<?php
$currentPath = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$base = $base ?? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
$relativePath = $currentPath;
if ($base !== "" && ($currentPath === $base || str_starts_with($currentPath, $base . "/"))) {
    $relativePath = substr($currentPath, strlen($base));
}
$relativePath = "/" . trim($relativePath, "/");
?>
<nav class="navbar navbar-expand-lg site-nav sticky-top" aria-label="Navegación principal">
    <div class="container">
        <a class="navbar-brand d-lg-none fw-bold" href="<?= $base ?>/">ED3_VideoJuegos</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 gap-lg-2 fw-semibold">
                <li class="nav-item">
                    <a class="nav-link <?= in_array($relativePath, ["/", "/portada"], true) ? 'active' : '' ?>"
                        href="<?= $base ?>/"><i class="fa-solid fa-house me-1" aria-hidden="true"></i>Portada</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= in_array($relativePath, ["/catalogo", "/inicio"], true) ? 'active' : '' ?>"
                        href="<?= $base ?>/catalogo"><i class="fa-solid fa-gamepad me-1" aria-hidden="true"></i>Catálogo</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= $relativePath === "/lanzamientos" ? 'active' : '' ?>"
                        href="<?= $base ?>/lanzamientos"><i class="fa-solid fa-calendar-days me-1" aria-hidden="true"></i>Lanzamientos</a>
                </li>
                <?php if (!empty($_SESSION["login"])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($relativePath, "/inventario/") === 0 ? 'active' : '' ?>"
                            href="<?= $base ?>/inventario/main"><i class="fa-solid fa-boxes-stacked me-1" aria-hidden="true"></i>Inventario</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= strpos($relativePath, "/user") === 0 ? 'active' : '' ?>"
                            href="<?= $base ?>/user/main"><i class="fa-solid fa-users me-1" aria-hidden="true"></i>Usuarios</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>