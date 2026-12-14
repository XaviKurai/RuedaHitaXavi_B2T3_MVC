<?php
// El controlador ja ha carregat les tasques; aquí només decidim com presentar-les.
require __DIR__ . '/../layouts/header.php';
?>

<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <span class="eyebrow">Llista de feina</span>
        <h1 class="h2 mt-2 mb-1">Tasques</h1>
        <p class="text-secondary mb-0"><?= $total ?> tasques registrades</p>
    </div>
    <a class="btn btn-primary" href="<?= View::escape(View::url('/tasques/create')) ?>">
        <i class="bi bi-plus-lg me-2" aria-hidden="true"></i>Nova tasca
    </a>
</div>

<?php if ($tasks === []): ?>
    <?php // L'estat buit evita deixar la pàgina sense una acció útil quan no hi ha registres. ?>
    <section class="empty-state">
        <i class="bi bi-inbox empty-icon" aria-hidden="true"></i>
        <h2 class="h4 mt-3">Encara no hi ha tasques</h2>
        <p class="text-secondary">Crea la primera i apareixerà aquí.</p>
        <a class="btn btn-primary" href="<?= View::escape(View::url('/tasques/create')) ?>">Crear una tasca</a>
    </section>
<?php else: ?>
    <?php // Cada fila té el seu ID a les accions, però comparteix el mateix modal de confirmació. ?>
    <div class="task-list">
        <?php foreach ($tasks as $task): ?>
            <article class="task-card">
                <div class="task-description">
                    <span class="task-id">#<?= (int) $task['id'] ?></span>
                    <h2 class="h5 mb-0"><?= View::escape((string) $task['nom']) ?></h2>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a class="btn btn-outline-primary btn-sm" href="<?= View::escape(View::url('/tasques/' . (int) $task['id'] . '/edit')) ?>">
                        <i class="bi bi-pencil me-1" aria-hidden="true"></i>Editar
                    </a>
                    <button class="btn btn-outline-danger btn-sm" type="button"
                        data-bs-toggle="modal" data-bs-target="#deleteTaskModal"
                        data-delete-url="<?= View::escape(View::url('/tasques/' . (int) $task['id'] . '/delete')) ?>"
                        data-task-name="<?= View::escape((string) $task['nom']) ?>">
                            <i class="bi bi-trash me-1" aria-hidden="true"></i>Eliminar
                    </button>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="modal fade" id="deleteTaskModal" tabindex="-1" aria-labelledby="deleteTaskTitle" aria-describedby="deleteTaskMessage" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <!-- El formulari s'envia per POST; JavaScript només hi posa la URL de la tasca escollida. -->
        <form class="modal-content" id="deleteTaskForm" method="post">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="deleteTaskTitle">Confirma l'eliminació</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tanca"></button>
            </div>
            <div class="modal-body">
                <p id="deleteTaskMessage" class="mb-2">Vols eliminar aquesta tasca?</p>
                <p class="delete-task-name mb-0" id="deleteTaskName"></p>
                <p class="small text-secondary mt-3 mb-0">Aquesta acció no es pot desfer.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel·lar</button>
                <button type="submit" class="btn btn-danger">
                    <i class="bi bi-trash me-1" aria-hidden="true"></i>Eliminar tasca
                </button>
            </div>
        </form>
    </div>
</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
