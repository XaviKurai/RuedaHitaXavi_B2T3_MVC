<?php
// HomeController fixa el codi HTTP 404 i passa la ruta per poder-la identificar aquí.
require __DIR__ . '/../layouts/header.php';
?>

<section class="empty-state text-center">
    <span class="error-code">404</span>
    <h1 class="h2 mt-3">No hem trobat aquesta pàgina</h1>
    <p class="text-secondary mb-4">La ruta no existeix o la tasca que busques ja no hi és.</p>
    <div class="route-preview mb-4">
        <span class="d-block small fw-semibold mb-1">Ruta provada</span>
        <!-- La ruta prové de la petició; s'escapa abans de mostrar-la al navegador. -->
        <code><?= View::escape($requestedPath) ?></code>
    </div>
    <a class="btn btn-primary" href="<?= View::escape(View::url('/tasques')) ?>">
        <i class="bi bi-list-task me-2" aria-hidden="true"></i>Torna a les tasques
    </a>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
