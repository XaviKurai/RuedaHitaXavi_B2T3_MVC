<?php
// La pàgina d'inici només presenta l'aplicació i enllaça amb el llistat principal.
require __DIR__ . '/../layouts/header.php';
?>

<section class="hero-panel p-4 p-lg-5 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-8">
            <span class="eyebrow"><i class="bi bi-kanban me-2" aria-hidden="true"></i>Organitza el teu dia</span>
            <h1 class="display-5 fw-bold mt-3">Les teves tasques, en un sol lloc.</h1>
            <p class="lead mb-0">Crea, consulta, actualitza i elimina tasques de manera senzilla.</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            <a class="btn btn-light btn-lg" href="<?= View::escape(View::url('/tasques')) ?>">
                Veure tasques <i class="bi bi-arrow-right ms-2" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>

<section class="row g-3">
    <div class="col-md-4">
        <article class="feature-card h-100">
            <i class="bi bi-plus-circle feature-icon" aria-hidden="true"></i>
            <h2 class="h5 mt-3">Afegeix tasques</h2>
            <p class="mb-0">Anota el que tens pendent i conserva-ho a la base de dades.</p>
        </article>
    </div>
    <div class="col-md-4">
        <article class="feature-card h-100">
            <i class="bi bi-pencil-square feature-icon" aria-hidden="true"></i>
            <h2 class="h5 mt-3">Edita quan calgui</h2>
            <p class="mb-0">Canvia el nom d'una tasca sense perdre la resta de la llista.</p>
        </article>
    </div>
    <div class="col-md-4">
        <article class="feature-card h-100">
            <i class="bi bi-check2-circle feature-icon" aria-hidden="true"></i>
            <h2 class="h5 mt-3">Mantén-ho al dia</h2>
            <p class="mb-0">Elimina tasques amb una confirmació abans de fer el canvi.</p>
        </article>
    </div>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
