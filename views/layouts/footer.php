    </main>
    <footer class="app-footer py-4">
        <div class="container d-flex flex-column flex-sm-row justify-content-between gap-2">
            <span>Gestor de tasques · M613 B2</span>
            <span>Aplicació PHP amb arquitectura MVC</span>
        </div>
    </footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // El modal és únic per a la llista; cada botó n'actualitza el destí i el nom.
    const deleteTaskModal = document.getElementById('deleteTaskModal');

    if (deleteTaskModal) {
        deleteTaskModal.addEventListener('show.bs.modal', function (event) {
            const trigger = event.relatedTarget;
            const form = deleteTaskModal.querySelector('#deleteTaskForm');

            form.action = trigger.getAttribute('data-delete-url');
            // textContent mostra el nom com a text i no interpreta possibles etiquetes HTML.
            deleteTaskModal.querySelector('#deleteTaskName').textContent =
                trigger.getAttribute('data-task-name');
        });
    }
</script>
</body>
</html>
