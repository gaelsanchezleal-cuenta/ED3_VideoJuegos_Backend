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
        <nav aria-label="Cuenta de usuario">
            <?php if (empty($_SESSION["login"])): ?>
                <a class="btn btn-outline-light btn-sm" href="<?= $base ?>/login">
                    <i class="fa-solid fa-right-to-bracket me-1" aria-hidden="true"></i>Iniciar sesión
                </a>
            <?php else: ?>
                <span class="text-white-50 me-2"><?= htmlspecialchars((string)($_SESSION["userName"] ?? ""), ENT_QUOTES, 'UTF-8') ?></span>
                <a class="btn btn-outline-light btn-sm" href="<?= $base ?>/logout">
                    <i class="fa-solid fa-right-from-bracket me-1" aria-hidden="true"></i>Cerrar sesión
                </a>
            <?php endif; ?>
        </nav>
    </div>
</header>