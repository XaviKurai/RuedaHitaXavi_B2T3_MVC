<?php

session_start();

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/Tasca.php';
require_once __DIR__ . '/helpers/FlashMessages.php';
require_once __DIR__ . '/helpers/Validator.php';
require_once __DIR__ . '/helpers/View.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/TaskController.php';
require_once __DIR__ . '/Router.php';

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
define('APP_BASE_PATH', $router->getBasePath());

// Les rutes fixes es registren abans de les que contenen paràmetres.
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
