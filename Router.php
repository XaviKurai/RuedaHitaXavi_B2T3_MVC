<?php

/**
 * Registra les rutes, resol els paràmetres dinàmics i executa els controladors.
 */
class Router
{
    private array $routes = [];
    private string $basePath;

    /**
     * Calcula el prefix a partir de la ubicació de l'index.php.
     */
    public function __construct(?string $scriptName = null)
    {
        $scriptName = $scriptName ?? ($_SERVER['SCRIPT_NAME'] ?? '/index.php');
        // Normalitzem les barres per obtenir el mateix basePath a Windows i Apache.
        $directory = str_replace('\\', '/', dirname($scriptName));
        $this->basePath = $directory === '/' || $directory === '.' ? '' : rtrim($directory, '/');
    }

    /**
     * Afegeix una ruta HTTP a la taula que consultarà el router.
     */
    public function addRoute(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method' => strtoupper($method),
            'path' => $path,
            'controller' => $controller,
            'action' => $action,
        ];
    }

    /**
     * Retorna el prefix de carpeta que s'ha de posar a les URL internes.
     */
    public function getBasePath(): string
    {
        return $this->basePath;
    }

    /**
     * Troba la ruta corresponent i executa l'acció o mostra un 404.
     */
    public function dispatch(): void
    {
        $requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        // El query string no forma part de la ruta que s'ha de comparar.
        $requestPath = parse_url($requestUri, PHP_URL_PATH);

        if (!is_string($requestPath)) {
            (new HomeController())->notFound();
            return;
        }

        $requestPath = $this->removeBasePath($requestPath);

        foreach ($this->routes as $route) {
            // Una ruta només es pot executar amb el mètode HTTP que declara.
            if ($route['method'] !== $requestMethod) {
                continue;
            }

            $parameters = $this->matchPath($route['path'], $requestPath);

            if ($parameters === null) {
                continue;
            }

            $controllerName = $route['controller'];
            $controller = new $controllerName();
            $action = $route['action'];

            if (!method_exists($controller, $action)) {
                throw new LogicException('La ruta apunta a una acció de controlador inexistent.');
            }

            $controller->$action(...array_values($parameters));
            return;
        }

        (new HomeController())->notFound();
    }

    /**
     * Converteix els segments {parametre} en captures i retorna els valors trobats.
     */
    private function matchPath(string $routePath, string $requestPath): ?array
    {
        // Els noms entre claus es converteixen en captures; cada captura ocupa
        // un sol segment perquè el paràmetre no travessi una altra ruta.
        $parts = preg_split('/\{([a-zA-Z_][a-zA-Z0-9_]*)\}/', $routePath, -1, PREG_SPLIT_DELIM_CAPTURE);

        if ($parts === false) {
            throw new RuntimeException('No s’ha pogut interpretar una ruta.');
        }

        $pattern = '';
        $parameterNames = [];

        foreach ($parts as $index => $part) {
            if ($index % 2 === 1) {
                $pattern .= '(?P<' . $part . '>[^/]+)';
                $parameterNames[] = $part;
            } else {
                // Els separadors i el text fix s'han de tractar literalment, no com regex.
                $pattern .= preg_quote($part, '#');
            }
        }

        $matched = preg_match('#^' . $pattern . '$#', $requestPath, $matches);

        if ($matched === false) {
            throw new RuntimeException('No s’ha pogut comparar la ruta sol·licitada.');
        }

        if ($matched !== 1) {
            return null;
        }

        $parameters = [];
        foreach ($parameterNames as $name) {
            $parameters[] = $matches[$name];
        }

        return $parameters;
    }

    /**
     * Treu el prefix de la carpeta de l'aplicació sense alterar altres rutes.
     */
    private function removeBasePath(string $requestPath): string
    {
        if ($this->basePath === '') {
            return $requestPath;
        }

        // L'arrel de l'aplicació és equivalent a "/" després de retirar el prefix.
        if ($requestPath === $this->basePath) {
            return '/';
        }

        // Exigim la barra final del prefix perquè "/app2" no coincideixi amb "/app".
        $prefix = $this->basePath . '/';
        if (strpos($requestPath, $prefix) === 0) {
            return substr($requestPath, strlen($this->basePath));
        }

        return $requestPath;
    }
}
