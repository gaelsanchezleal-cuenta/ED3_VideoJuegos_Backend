<section id="login" class="py-5 bg-light border-top">
    <div class="container">
        <div class="text-center max-w-700 mx-auto mb-4">
            <h2 class="h3 fw-bold text-dark mb-2">Iniciar Sesión</h2>
            <p class="text-muted">Proporciona tus credenciales para acceder al sistema</p>
            
            <!-- Sección de errores -->
            <div class="text-error">
                <?php if (!empty($errors)): ?>
                    <?php foreach($errors as $error): ?>
                        <h5 style="color: #F54927;"><?=$error?></h5>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <form method="post" action="/PU/PU/user/login"> 
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="email" id="email" name="email" class="form-control" placeholder="Proporciona tu correo electrónico" value="<?= htmlspecialchars($email ?? '') ?>" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-6">
                        <input type="password" id="password" name="password" class="form-control" placeholder="Proporciona la contraseña" required>
                    </div>
                </div>
                <div class="row justify-content-center mt-3">
                    <div class="col-md-2">
                        <input type="submit" class="btn btn-outline-primary" value="Iniciar Sesión">
                    </div>
                    <div class="col-md-2">
                        <a href="/PU/PU/" class="btn btn-outline-secondary">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>