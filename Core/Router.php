<?php

namespace Core;

class Router
{
    protected $routes = [];

    public function __construct()
    {
        $this->initRoutes();
        $this->run($this->getUrl());
    }

    public function getRoutes()
    {
        return $this->routes;
    }

    public function setRoutes(array $routes)
    {
        $this->routes = $routes;
    }

    protected function initRoutes()
    {
        $routes['home'] = [
            'route' => '/',
            'controller' => 'carController',
            'action' => 'index'
        ];

        $routes['novo'] = [
            'route' => '/novo',
            'controller' => 'carController',
            'action' => 'cadastro'
        ];

        $routes['editar'] = [
            'route' => '/editar',
            'controller' => 'carController',
            'action' => 'editar'
        ];

        $routes['salvar'] = [
            'route' => '/salvar',
            'controller' => 'carController',
            'action' => 'salvar'           
        ];

        $routes['atualizar'] = [
            'route' => '/atualizar',
            'controller' => 'carController',
            'action' => 'atualizar'           
        ];

        $routes['deletar'] = [
            'route' => '/deletar',
            'controller' => 'carController',
            'action' => 'deletar'
        ];


        $this->setRoutes($routes);
    }

    protected function run($url)
    {
        foreach ($this->routes as $route) {
            if ($url === $route['route']) {
                $controllerClass = "App\\Controllers\\" . $route['controller'];
                $controller = new $controllerClass();
                $metodo = $route['action'];
                $controller->$metodo();
                return;
            }
        }

        http_response_code(404);
        echo "404 - Página não encontrada";
    }

    public function getUrl()
    {
        return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    }
}
