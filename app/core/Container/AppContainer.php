<?php

namespace Core\Container;

use Core\Attributes\Controller;
use Core\Attributes\Service;
use Psr\Container\ContainerInterface;
use ReflectionClass;
use RecursiveIteratorIterator;
use RecursiveDirectoryIterator;
use ReflectionParameter;

class AppContainer implements ContainerInterface
{
    private array $services = [];

    public function __construct()
    {
        $this->discoverServices();
    }

    public function get(string $id)
    {
        if (!$this->has($id)) {
            throw new class extends \Exception implements \Psr\Container\NotFoundExceptionInterface {};
        }

        $service = $this->services[$id];

        if (is_callable($service)) {
            return $service($this);
        }

        return $service;
    }

    public function has(string $id): bool
    {
        return isset($this->services[$id]);
    }

    private function discoverServices(): void
    {
        $path = realpath(__DIR__ . '/../../');
        $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($path));
        $phpFiles = new \RegexIterator($iterator, '/\.php$/');

        foreach ($phpFiles as $phpFile) {
            $content = file_get_contents($phpFile->getRealPath());
            $tokens = token_get_all($content);
            $namespace = '';
            for ($index = 0; isset($tokens[$index]); $index++) {
                if ($tokens[$index][0] === T_NAMESPACE) {
                    for ($j = $index + 1; isset($tokens[$j]); $j++) {
                        if ($tokens[$j][0] === T_STRING || $tokens[$j][0] === T_NS_SEPARATOR) {
                            $namespace .= $tokens[$j][1];
                        } else if ($tokens[$j] === '{' || $tokens[$j] === ';') {
                            break;
                        }
                    }
                }

                if ($tokens[$index][0] === T_CLASS) {
                    $className = $namespace . '\\' . $tokens[$index + 2][1];
                    if (class_exists($className)) {
                        $reflection = new ReflectionClass($className);
                        $isController = count($reflection->getAttributes(Controller::class)) > 0;
                        $isService = count($reflection->getAttributes(Service::class)) > 0;

                        if (($isController || $isService) && !$reflection->isAbstract()) {
                            $this->registerService($className);
                        }
                    }
                }
            }
        }
    }

    private function registerService(string $className): void
    {
        $reflection = new ReflectionClass($className);
        $constructor = $reflection->getConstructor();

        $dependencies = [];
        if ($constructor) {
            foreach ($constructor->getParameters() as $param) {
                $dependencies[] = $this->resolveDependency($param);
            }
        }

        $this->services[$className] = fn() => new $className(...$dependencies);
    }

    private function resolveDependency(ReflectionParameter $param)
    {
        $type = $param->getType();

        if ($type && !$type->isBuiltin()) {
            return $this->get($type->getName());
        }

        // In a real-world scenario, you'd handle built-in types, default values, or throw an error.
        // For this example, we'll return null for unresolvable dependencies.
        return null;
    }
}