<?php
$base = $base ?? rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>
<header class="site-header">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 py-3">
        <a class="site-brand text-decoration-none" href="<?= $base ?>/">
            <span class="site-brand-icon" aria-hidden="true"><i class="fa-solid fa-gamepad"></i></span>
            <span>
                <span class="site-brand-title">ED3_VideoJuegos — Sistema de Inventario</span>
                <span class="site-brand-subtitle">Universidad Politécnica del Estado de Morelos</span>
            </span>
        </a>
        <nav class="d-flex align-items-center gap-2" aria-label="Cuenta de usuario">
            <?php if (empty($_SESSION["login"])): ?>
                <a class="btn btn-outline-light btn-sm header-action-btn" href="<?= $base ?>/login">
                    <i class="fa-solid fa-right-to-bracket me-1" aria-hidden="true"></i>Iniciar sesión
                </a>
            <?php else: ?>
                <span class="text-white-50 me-2"><?= htmlspecialchars((string)($_SESSION["userName"] ?? ""), ENT_QUOTES, 'UTF-8') ?></span>
                <a class="btn btn-outline-light btn-sm header-action-btn" href="<?= $base ?>/logout">
                    <i class="fa-solid fa-right-from-bracket me-1" aria-hidden="true"></i>Cerrar sesión
                </a>
            <?php endif; ?>
            <a
                class="btn btn-outline-light btn-sm header-action-btn"
                href="https://github.com/gaelsanchezleal-cuenta/ED3_VideoJuegos_Backend.git"
                target="_blank"
                rel="noopener noreferrer">
                <svg aria-hidden="true" width="16" height="16" viewBox="0 0 16 16" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                    <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38v-1.33c-2.23.49-2.7-.95-2.7-.95-.36-.92-.89-1.17-.89-1.17-.73-.5.06-.49.06-.49.8.06 1.22.82 1.22.82.72 1.23 1.9.87 2.36.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.96 0-.88.31-1.6.82-2.16-.08-.2-.36-1.02.08-2.13 0 0 .67-.21 2.2.82A7.65 7.65 0 0 1 8 4.98c.68 0 1.36.09 2 .27 1.53-1.03 2.2-.82 2.2-.82.44 1.11.16 1.93.08 2.13.51.56.82 1.28.82 2.16 0 3.08-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48v1.06c0 .21.15.46.55.38A8.01 8.01 0 0 0 16 8c0-4.42-3.58-8-8-8Z"/>
                </svg>
                <span class="ms-1">GitHub</span>
            </a>
        </nav>
    </div>
</header>