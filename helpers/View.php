<?php

/**
 * Carrega les plantilles i centralitza l'escapat i les URL de l'aplicació.
 */
class View
{
    /**
     * Carrega una plantilla interna i li passa les dades que necessita.
     */
    public static function render(string $viewName, array $data = []): void
    {
        $viewPath = __DIR__ . '/../views/' . $viewName . '.php';

        if (!is_file($viewPath)) {
            throw new RuntimeException('No s’ha trobat la vista sol·licitada.');
        }

        // EXTR_SKIP evita que les dades de la vista sobreescriguin variables locals.
        extract($data, EXTR_SKIP);
        require $viewPath;
    }

    /**
     * Escapa text abans d'inserir-lo en una pàgina HTML.
     */
    public static function escape(string $value): string
    {
        // ENT_QUOTES protegeix tant els atributs HTML com el text davant cometes.
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    /**
     * Afegeix el prefix de la instal·lació a una ruta interna.
     */
    public static function url(string $path = '/'): string
    {
        $basePath = defined('APP_BASE_PATH') ? APP_BASE_PATH : '';

        return $basePath . '/' . ltrim($path, '/');
    }
}
