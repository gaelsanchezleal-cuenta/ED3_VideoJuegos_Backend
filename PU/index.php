<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once("./src/loader.php");
// En qué ruta se ejecuta el script
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ED3_VideoJuegos — Sistema de Inventario</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Hoja de Estilos Personalizada -->
    <link rel="stylesheet" href="<?= $base ?>/resources/style.css">
</head>

<body>

<?php include_once("./view/static/header.php"); ?>
<?php include_once("./view/static/navegador.php"); ?>

    <!-- Contenido Principal -->
    <main id="inicio">
        <?php $frontController->getRoute(); ?>
    </main>

    <!-- Ventana Modal de Iniciar Sesión -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-labelledby="loginModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h3 class="modal-title h5 mb-0" id="loginModalLabel"><i class="fa-solid fa-lock me-2"></i>Iniciar
                        Sesión</h3>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <form id="login-form">
                        <div class="mb-3">
                            <label for="userType" class="form-label fw-semibold">Tipo de Portal</label>
                            <select class="form-select" id="userType">
                                <option value="Estudiantes">Portal Estudiantes</option>
                                <option value="Docentes">Portal Docentes</option>
                                <option value="Administrativo">Administrativo</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="username" class="form-label fw-semibold">Matrícula / Correo</label>
                            <input type="text" class="form-control" id="username" placeholder="Usuario o correo"
                                required>
                        </div>
                        <div class="mb-3">
                            <label for="password" class="form-label fw-semibold">Contraseña</label>
                            <input type="password" class="form-control" id="password" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 fw-bold">Acceder</button>
                    </form>
                    <div id="login-alert" class="mt-3"></div>
                </div>
            </div>
        </div>
    </div>

    <?php include_once("./view/static/footer.php"); ?>

    <!-- Script Bootstrap 5 Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Script Personalizado JS -->
    <script src="<?= $base ?>/resources/main.js"></script>
</body>

</html>