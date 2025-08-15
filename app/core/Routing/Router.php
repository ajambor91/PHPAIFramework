<?php

namespace App\core\Routing;

use Core\Attributes\Controller;
use Core\Attributes\Route;
use ReflectionClass;


class Router
{
    private array $routes = [];

    public function __construct()
    {
        $this->discoverRoutes();
    }

    private function discoverRoutes(): void
    {
        $files = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator(dirname(__DIR__, 2) . '/src'));
        foreach ($files as $file) {
            if ($file->getExtension() === 'php') {
                $content = file_get_contents($file->getPathname());
                $namespace = $this->getNamespace($content);
                $class = $namespace . '\\' . $file->getBasename('.php');

                if (class_exists($class)) {
                    $reflectionClass = new ReflectionClass($class);
                    $controllerAttributes = $reflectionClass->getAttributes(Controller::class);

                    if (count($controllerAttributes) > 0) {
                        $methods = $reflectionClass->getMethods();
                        foreach ($methods as $method) {
                            $routeAttributes = $method->getAttributes(Route::class, \ReflectionAttribute::IS_INSTANCEOF);
                            foreach ($routeAttributes as $routeAttribute) {
                                /** @var Route $route */
                                $route = $routeAttribute->newInstance();
                                $this->routes[] = [
                                    'path' => $route->getPath(),
                                    'method' => $route->getMethod(),
                                    'class' => $class,
                                    'action' => $method->getName()
                                ];
                            }
                        }
                    }
                }
            }
        }
    }

    private function getNamespace(string $content): ?string
    {
        $matches = [];
        if (preg_match('/namespace\s+([^;]+);/', $content, $matches)) {
            return $matches[1];
        }
        return null;
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}