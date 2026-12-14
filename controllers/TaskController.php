<?php

/**
 * Coordina les peticions CRUD i les vistes de les tasques.
 */
class TaskController
{
    private ?Tasca $taskModel = null;

    /**
     * Mostra totes les tasques i el nombre total registrat.
     */
    public function index(): void
    {
        $tasks = $this->getTaskModel()->getAll();

        View::render('tasques/index', [
            'pageTitle' => 'Tasques',
            'breadcrumbs' => [
                ['label' => 'Inici', 'url' => View::url('/')],
                ['label' => 'Tasques'],
            ],
            'tasks' => $tasks,
            'total' => count($tasks),
        ]);
    }

    /**
     * Mostra el formulari buit per crear una tasca.
     */
    public function create(): void
    {
        View::render('tasques/create', [
            'pageTitle' => 'Nova tasca',
            'breadcrumbs' => [
                ['label' => 'Inici', 'url' => View::url('/')],
                ['label' => 'Tasques', 'url' => View::url('/tasques')],
                ['label' => 'Nova tasca'],
            ],
            'name' => '',
            'error' => null,
        ]);
    }

    /**
     * Valida i desa una tasca nova; si hi ha errors conserva el valor escrit.
     */
    public function store(): void
    {
        $name = $this->submittedName();
        $error = Validator::validateName($name);

        if ($error !== null) {
            $this->renderCreateForm($name, $error);
            return;
        }

        try {
            $this->getTaskModel()->create(trim($name));
            FlashMessages::add('success', 'La tasca s’ha creat correctament.');
        } catch (PDOException $exception) {
            error_log('No s’ha pogut crear la tasca: ' . $exception->getMessage());
            FlashMessages::add('error', 'No s’ha pogut desar la tasca. Torna-ho a provar.');
        }

        $this->redirect('/tasques');
    }

    /**
     * Mostra el formulari d'edició si l'identificador i la tasca són vàlids.
     */
    public function edit(string $id): void
    {
        $taskId = Validator::validateId($id);

        if ($taskId === null) {
            (new HomeController())->notFound();
            return;
        }

        $task = $this->getTaskModel()->find($taskId);

        if ($task === null) {
            (new HomeController())->notFound();
            return;
        }

        $this->renderEditForm($taskId, (string) $task['nom']);
    }

    /**
     * Valida i actualitza una tasca, tornant al formulari si el nom no és vàlid.
     */
    public function update(string $id): void
    {
        $taskId = Validator::validateId($id);

        if ($taskId === null) {
            (new HomeController())->notFound();
            return;
        }

        $task = $this->getTaskModel()->find($taskId);

        if ($task === null) {
            (new HomeController())->notFound();
            return;
        }

        $name = $this->submittedName();
        $error = Validator::validateName($name);

        if ($error !== null) {
            $this->renderEditForm($taskId, $name, $error);
            return;
        }

        try {
            if ($this->getTaskModel()->update($taskId, trim($name))) {
                FlashMessages::add('success', 'La tasca s’ha actualitzat correctament.');
            } else {
                FlashMessages::add('error', 'No s’ha pogut actualitzar la tasca.');
            }
        } catch (PDOException $exception) {
            error_log('No s’ha pogut actualitzar la tasca: ' . $exception->getMessage());
            FlashMessages::add('error', 'No s’ha pogut actualitzar la tasca. Torna-ho a provar.');
        }

        $this->redirect('/tasques');
    }

    /**
     * Elimina una tasca existent només després d'una petició POST confirmada.
     */
    public function delete(string $id): void
    {
        $taskId = Validator::validateId($id);

        if ($taskId === null) {
            (new HomeController())->notFound();
            return;
        }

        $task = $this->getTaskModel()->find($taskId);

        if ($task === null) {
            (new HomeController())->notFound();
            return;
        }

        try {
            if ($this->getTaskModel()->delete($taskId)) {
                FlashMessages::add('success', 'La tasca s’ha eliminat correctament.');
            } else {
                FlashMessages::add('warning', 'La tasca ja no existia i no s’ha eliminat.');
            }
        } catch (PDOException $exception) {
            error_log('No s’ha pogut eliminar la tasca: ' . $exception->getMessage());
            FlashMessages::add('error', 'No s’ha pogut eliminar la tasca. Torna-ho a provar.');
        }

        $this->redirect('/tasques');
    }

    /**
     * Crea el model només quan una acció necessita accedir a la base de dades.
     */
    private function getTaskModel(): Tasca
    {
        if ($this->taskModel === null) {
            $connection = Database::getInstance()->getConnection();
            $this->taskModel = new Tasca($connection);
        }

        return $this->taskModel;
    }

    /**
     * Llegeix el camp nom sense convertir arrays enviats com a entrada.
     */
    private function submittedName(): string
    {
        $name = $_POST['nom'] ?? '';

        return is_string($name) ? $name : '';
    }

    /**
     * Torna a mostrar el formulari de creació amb el valor i l'error.
     */
    private function renderCreateForm(string $name, string $error): void
    {
        View::render('tasques/create', [
            'pageTitle' => 'Nova tasca',
            'breadcrumbs' => [
                ['label' => 'Inici', 'url' => View::url('/')],
                ['label' => 'Tasques', 'url' => View::url('/tasques')],
                ['label' => 'Nova tasca'],
            ],
            'name' => $name,
            'error' => $error,
        ]);
    }

    /**
     * Torna a mostrar el formulari d'edició amb el valor i l'error.
     */
    private function renderEditForm(int $id, string $name, ?string $error = null): void
    {
        View::render('tasques/edit', [
            'pageTitle' => 'Editar tasca',
            'breadcrumbs' => [
                ['label' => 'Inici', 'url' => View::url('/')],
                ['label' => 'Tasques', 'url' => View::url('/tasques')],
                ['label' => 'Editar tasca'],
            ],
            'id' => $id,
            'name' => $name,
            'error' => $error,
        ]);
    }

    /**
     * Redirigeix a una ruta interna i acaba la petició actual.
     */
    private function redirect(string $path): void
    {
        header('Location: ' . View::url($path));
        exit;
    }
}
