<section class="cover-hero py-5 py-lg-6" aria-labelledby="cover-title">
    <div class="container py-lg-3">
        <div class="row align-items-center g-4 g-xl-5">
            <div class="col-lg-7">
                <p class="cover-eyebrow"><i class="fa-solid fa-graduation-cap me-2" aria-hidden="true"></i>Universidad Politécnica del Estado de Morelos (UPEMOR)</p>
                <h2 id="cover-title" class="display-4 fw-bold text-white mb-3">
                    ED3_VideoJuegos <span class="cover-title-divider">—</span><br>
                    <span class="cover-title-sub">Sistema de Inventario</span>
                </h2>
                <p class="cover-subtitle mb-4">
                    Evidencia de Desempeño Unidad 3: Desarrollo de Back-end con PHP y MariaDB
                </p>
                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-cover-primary btn-lg" href="<?= $base ?>/catalogo">
                        <i class="fa-solid fa-gamepad me-2" aria-hidden="true"></i>Entrar al Catálogo
                    </a>
                    <?php if (!empty($_SESSION["login"])): ?>
                        <a class="btn btn-cover-secondary btn-lg" href="<?= $base ?>/inventario/main">
                            <i class="fa-solid fa-boxes-stacked me-2" aria-hidden="true"></i>Ir al Inventario
                        </a>
                    <?php else: ?>
                        <a class="btn btn-cover-secondary btn-lg" href="<?= $base ?>/login">
                            <i class="fa-solid fa-lock me-2" aria-hidden="true"></i>Iniciar sesión (Admin)
                        </a>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-lg-5">
                <article class="cover-summary-card p-4 p-xl-5">
                    <p class="cover-card-label mb-2">Proyecto académico</p>
                    <h3 class="h4 text-white fw-bold mb-3">Ingeniería en Tecnologías de la Información</h3>
                    <p class="text-white-50 mb-4">Desarrollo Web</p>
                    <div class="cover-summary-rule"></div>
                    <p class="small text-white-50 mb-1">Asignatura</p>
                    <p class="text-white fw-semibold mb-0">Aplicaciones Web</p>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="py-5" aria-labelledby="project-facts-title">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <article class="cover-panel h-100 p-4 p-xl-5">
                    <p class="cover-eyebrow cover-eyebrow-dark">Ficha técnica</p>
                    <h2 id="project-facts-title" class="h3 fw-bold mb-4">Tecnología y arquitectura</h2>
                    <dl class="cover-tech-list mb-4">
                        <div>
                            <dt><i class="fa-brands fa-php me-2" aria-hidden="true"></i>Backend</dt>
                            <dd>PHP 8+</dd>
                        </div>
                        <div>
                            <dt><i class="fa-solid fa-database me-2" aria-hidden="true"></i>Base de datos</dt>
                            <dd>MariaDB · <code>ed3_videojuegos</code></dd>
                        </div>
                        <div>
                            <dt><i class="fa-solid fa-diagram-project me-2" aria-hidden="true"></i>Arquitectura</dt>
                            <dd>MVC + Patrón Repository</dd>
                        </div>
                        <div>
                            <dt><i class="fa-brands fa-bootstrap me-2" aria-hidden="true"></i>Interfaz</dt>
                            <dd>Bootstrap 5</dd>
                        </div>
                    </dl>
                    <a
                        class="btn btn-github-cover"
                        href="https://github.com/gaelsanchezleal-cuenta/ED3_VideoJuegos_Backend"
                        target="_blank"
                        rel="noopener noreferrer">
                        <i class="fa-brands fa-github me-2" aria-hidden="true"></i>Ver repositorio en GitHub
                    </a>
                </article>
            </div>
            <div class="col-lg-7">
                <article class="cover-panel h-100 p-4 p-xl-5">
                    <p class="cover-eyebrow cover-eyebrow-dark">Datos de entrega</p>
                    <h2 class="h3 fw-bold mb-2">Alumno / equipo</h2>
                    <p class="text-secondary mb-4">Personaliza los campos antes de presentar la evidencia.</p>
                    <!-- PERSONALIZAR: sustituye los valores de ejemplo por los datos del alumno o equipo. -->
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="cover-students">Nombre del alumno(s)</label>
                            <input class="form-control cover-editable-field" id="cover-students" type="text" value="Nombre del alumno(s)">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="cover-enrollment">Matrícula</label>
                            <input class="form-control cover-editable-field" id="cover-enrollment" type="text" value="Matrícula">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" for="cover-group">Cuatrimestre / Grupo</label>
                            <input class="form-control cover-editable-field" id="cover-group" type="text" value="Cuatrimestre / Grupo">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold" for="cover-professor">Profesor(a) de la asignatura</label>
                            <input class="form-control cover-editable-field" id="cover-professor" type="text" value="Nombre del profesor(a)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" for="cover-date">Fecha de entrega</label>
                            <input class="form-control cover-editable-field" id="cover-date" type="text" value="Noviembre 2026">
                        </div>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
