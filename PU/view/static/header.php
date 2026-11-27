<?php
$base = $base ?? "/PU/PU";
?>
<!-- Cabecera Principal -->
<header class="bg-dark text-white py-3 border-bottom border-warning border-3">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-3">
            <img src="<?=$base?>/resources/images/logo.jpeg" alt="Logotipo oficial UPEMOR" class="logo-upemor" width="50">
            <h1 class="h4 mb-0 fw-bold text-light">Universidad Politécnica del Estado de Morelos</h1>
        </div>
        <nav aria-label="Portales institucionales">
            <ul class="nav align-items-center gap-2">
                <?php if (empty($_SESSION)) { ?>
                    <li class="nav-item"><a href="<?=$base?>/user/login" class="btn btn-sm btn-outline-warning ms-2"><i class="fa-solid fa-right-to-bracket me-1"></i>Iniciar sesión</a></li>
                <?php } else {
                    $username = $_SESSION["userName"] ?? "";
                    $useremail = $_SESSION["userEmail"] ?? "";
                ?>
                    <li class="nav-item"><a href="<?=$base?>/user/logout" class="btn btn-sm btn-outline-light ms-2"><i class="fa-solid fa-right-from-bracket me-1"></i><?=$username?> | Logout</a></li>
                <?php } ?>
            </ul>
        </nav>
    </div>
</header>