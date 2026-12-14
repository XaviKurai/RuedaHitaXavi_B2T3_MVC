<?php
// El controlador comprova l'ID i passa el nom actual abans de renderitzar el formulari.
require __DIR__ . '/../layouts/header.php';
?>

<section class="form-panel">
    <span class="eyebrow">Tasca #<?= (int) $id ?></span>
    <h1 class="h2 mt-2">Edita la tasca</h1>
    <p class="text-secondary mb-4">Canvia el nom i desa els canvis.</p>

    <?php if ($error !== null): ?>
        <div class="alert alert-danger" role="alert"><?= View::escape($error) ?></div>
    <?php endif; ?>

    <form method="post" action="<?= View::escape(View::url('/tasques/' . (int) $id)) ?>">
        <div class="mb-4">
            <label class="form-label fw-semibold" for="nom">Nom de la tasca</label>
            <!-- El valor i l'acció s'escapen o es converteixen abans de generar HTML. -->
            <input class="form-control form-control-lg" id="nom" name="nom" type="text" maxlength="255" value="<?= View::escape($name) ?>" required autofocus>
            <div class="form-text">Fins a 255 caràcters.</div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <button class="btn btn-primary" type="submit">
                <i class="bi bi-check2 me-1" aria-hidden="true"></i>Desar canvis
            </button>
            <a class="btn btn-outline-secondary" href="<?= View::escape(View::url('/tasques')) ?>">Cancel·lar</a>
        </div>
    </form>
</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
