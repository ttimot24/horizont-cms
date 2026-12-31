<?php

namespace App\Http;

use App\Exceptions\FileNotFoundException;
use Illuminate\Support\Str;

/**
 * @deprecated deprecated since version 1.0.0
 */
class RouteResolver
{
    private $defaultNamespace = "\App\\Controllers\\";

    private $namespace;

    public function __construct()
    {
        $this->resetNamespace();
    }

    public function getNamespace(): string
    {
        return $this->namespace;
    }

    public function resetNamespace(): void
    {
        $this->namespace = $this->defaultNamespace;
    }

    public function changeNamespace(string $namespace): void
    {
        $this->namespace = $namespace;
    }

    public function resolveControllerClass(string $controller): string
    {

        $controller_name = Str::studly($controller).'Controller';

        $controllerClass = $this->namespace.$controller_name;

        if (! class_exists($controllerClass)) {

            throw new FileNotFoundException('<b>'.$controllerClass.'.php'.'</b>');
        }

        return $controllerClass;
    }

    public function resolve(string $controller = 'dashboard', ?string $action = null, string|null|int $args = null)
    {

        $action != '' || $action === null ?: $action = 'index';

        $controllerClass = \App::make($this->resolveControllerClass($controller));

        $action = Str::studly($action);

        if (method_exists($controllerClass, 'before')) {
            $controllerClass->callAction('before', [$args]);
        }

        if (method_exists($controllerClass, $action)) {

            return $controllerClass->callAction($action, [$args]);
        } else {
            throw new \BadMethodCallException("Couldn't find action: <b>".lcfirst($action).'</b>');
        }

    }
}
