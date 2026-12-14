<?php

/**
 * Gestiona la pàgina principal i les respostes 404.
 */
class HomeController
{
    /**
     * Mostra la pàgina d'inici del gestor.
     */
    public function index(): void
    {
        View::render('home/index', [
            'pageTitle' => 'Inici',
        ]);
    }

    /**
     * Retorna la pàgina 404 tant per a rutes com per a tasques inexistents.
     */
    public function notFound(): void
    {
        // La mateixa vista cobreix tant les rutes incorrectes com els IDs inexistents.
        http_response_code(404);
        // Mostrem només el camí, sense query string, per identificar què s'ha provat.
        $requestPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);

        View::render('home/404', [
            'pageTitle' => 'Pàgina no trobada',
            'requestedPath' => is_string($requestPath) ? $requestPath : '/',
            'breadcrumbs' => [
                ['label' => 'Inici', 'url' => View::url('/')],
                ['label' => 'Pàgina no trobada'],
            ],
        ]);
    }
}
