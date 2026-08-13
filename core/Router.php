<?php
/**
 * Router — Dispatch les requêtes vers le bon contrôleur et la bonne action.
 * Usage via le paramètre GET ?route=controller/action
 */
class Router
{
    private array $routes = [];

    /**
     * Enregistre une route
     * @param string $route      ex: 'auth/login'
     * @param string $controller ex: 'AuthController'
     * @param string $method     ex: 'loginForm'
     */
    public function add(string $route, string $controller, string $method): void
    {
        $this->routes[$route] = ['controller' => $controller, 'method' => $method];
    }

    /**
     * Résout la route courante et exécute le contrôleur
     */
    public function dispatch(): void
    {
        $route = trim($_GET['route'] ?? 'auth/login');

        if (!isset($this->routes[$route])) {
            // Route inconnue → login par défaut
            $route = 'auth/login';
        }

        $controllerName = $this->routes[$route]['controller'];
        $methodName     = $this->routes[$route]['method'];

        $controllerFile = __DIR__ . '/../app/controllers/' . $controllerName . '.php';

        if (!file_exists($controllerFile)) {
            http_response_code(404);
            die("Contrôleur introuvable : $controllerName");
        }

        require_once $controllerFile;
        $controller = new $controllerName();

        if (!method_exists($controller, $methodName)) {
            http_response_code(404);
            die("Méthode introuvable : $methodName");
        }

        $controller->$methodName();
    }
}
