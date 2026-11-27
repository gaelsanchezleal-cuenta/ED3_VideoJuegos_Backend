<?php
$currentPath = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
$base = $base ?? "/PU/PU";
?>

<!-- Navegación Principal -->
<nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top shadow-sm" aria-label="Navegación Principal">
    <div class="container">
        <h2 class="visually-hidden">Navegación Principal</h2>
        <a class="navbar-brand d-lg-none fw-bold" href="<?= $base ?>/">UPEMOR</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain"
            aria-controls="navbarMain" aria-expanded="false" aria-label="Alternar navegación">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0 w-100 justify-content-around fw-semibold">
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPath === "$base/" || $currentPath === "$base/index.php") ? 'active' : '' ?>"
                        href="<?= $base ?>/"><i class="fa-solid fa-house me-1"></i> Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPath === "$base/ofertaAcademica" || $currentPath === "$base/ofertaAcademica/main") ? 'active' : '' ?>"
                        href="<?= $base ?>/ofertaAcademica/main"><i class="fa-solid fa-graduation-cap me-1"></i> Oferta Académica</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPath === "$base/admisiones") ? 'active' : '' ?>"
                        href="<?= $base ?>/admisiones"><i class="fa-solid fa-file-pen me-1"></i> Admisiones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPath === "$base/noticias") ? 'active' : '' ?>"
                        href="<?= $base ?>/noticias"><i class="fa-solid fa-newspaper me-1"></i> Noticias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= ($currentPath === "$base/metricas") ? 'active' : '' ?>"
                        href="<?= $base ?>/metricas"><i class="fa-solid fa-chart-line me-1"></i> Métricas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?= (str_starts_with($currentPath, "$base/user")) ? 'active' : '' ?>"
                        href="<?= $base ?>/user/main"><i class="fa-solid fa-users me-1"></i> Usuarios</a>
                </li>
            </ul>
        </div>
    </div>
</nav>