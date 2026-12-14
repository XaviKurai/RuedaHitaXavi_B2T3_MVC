<?php
// Aquesta pàgina és genèrica: els detalls de la fallada queden només al registre PHP.
require __DIR__ . '/../layouts/header.php';
?>

<section class="empty-state text-center">
    <span class="error-code"><i class="bi bi-exclamation-triangle" aria-hidden="true"></i></span>
    <h1 class="h2 mt-3">No s'ha pogut completar la petició</h1>
    <p class="text-secondary mb-4">Comprova la connexió amb la base de dades i torna-ho a provar.</p>
    <a class="btn btn-primary" href="<?= View::escape(View::url('/')) ?>">Torna a l'inici</a>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
