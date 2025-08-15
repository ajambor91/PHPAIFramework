<?php
use Core\Container\AppContainer;
use Core\Routing\Router;

require_once __DIR__ . '/../vendor/autoload.php';

$container = new AppContainer();

$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

$router = $container->get(Router::class);
$routes = $router->getRoutes();

$matchedRoute = null;
foreach ($routes as $route) {
    if ($route['path'] === $requestUri && $route['method'] === $requestMethod) {
        $matchedRoute = $route;
        break;
    }
}

if ($matchedRoute) {
    $class = $matchedRoute['class'];
    $action = $matchedRoute['action'];

    $controller = $container->get($class);
    $controller->$action();
} else {
    http_response_code(404);
    echo "404 Not Found";
}