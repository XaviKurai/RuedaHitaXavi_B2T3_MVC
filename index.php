<?php

// Els missatges flash necessiten la sessió tant quan es creen com quan es mostren.
session_start();

// Carreguem les classes abans de despatxar la petició perquè els controladors
// i les plantilles puguin utilitzar les mateixes dependències.
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/helpers/View.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/Router.php';

// El servidor PHP integrat pot servir els fitxers estàtics sense passar pel router.
// Limitem aquesta excepció a la carpeta d'assets de l'aplicació.
if (PHP_SAPI === 'cli-server') {
    $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $assetRoot = realpath(__DIR__ . '/assets');
    $requestedFile = is_string($requestPath) ? realpath(__DIR__ . $requestPath) : false;

    if (
        $assetRoot !== false
        && $requestedFile !== false
        && strpos($requestedFile, $assetRoot . DIRECTORY_SEPARATOR) === 0
    ) {
        return false;
    }
}

$router = new Router();
// Les vistes fan servir aquesta constant per generar enllaços amb el prefix correcte.
define('APP_BASE_PATH', $router->getBasePath());

// Registrem primer les rutes fixes i després les dinàmiques per evitar coincidències
// accidentals amb valors com "create" o "edit".
$router->addRoute('GET', '/', 'HomeController', 'index');
$router->addRoute('GET', '/tasques', 'TaskController', 'index');
$router->addRoute('GET', '/tasques/create', 'TaskController', 'create');
$router->addRoute('POST', '/tasques', 'TaskController', 'store');
$router->addRoute('GET', '/tasques/{id}/edit', 'TaskController', 'edit');
$router->addRoute('POST', '/tasques/{id}', 'TaskController', 'update');
$router->addRoute('POST', '/tasques/{id}/delete', 'TaskController', 'delete');

try {
    $router->dispatch();
} catch (PDOException $exception) {
    // El detall tècnic queda al registre del servidor; la resposta pública no revela
    // credencials, noms interns ni informació de la consulta.
    error_log('Error de base de dades: ' . $exception->getMessage());
    http_response_code(500);

    View::render('home/error', [
        'pageTitle' => 'Error del servidor',
        'breadcrumbs' => [
            ['label' => 'Inici', 'url' => View::url('/')],
            ['label' => 'Error'],
        ],
    ]);
}
