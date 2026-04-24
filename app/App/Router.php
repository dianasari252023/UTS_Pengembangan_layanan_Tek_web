<?php

namespace MohamadAbduh\Belajar\PHP\MVC\App;

class Router 
{
 
    private static array $routes = [];

    /* Function untuk URL Mapping */
    public static function add(string $method, string $path, string $controller, string $function):void
    {
        self::$routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'function' => $function
        ];
    }

    /* Function untuk memilih Controller dari Router*/
    public static function run():void
    {
        $path = $_SERVER["PATH_INFO"] ?? '/';

        // Support clean URL from .htaccess: index.php?url2=hello
        if ($path === '/' && isset($_GET["url2"])) {
            $path = '/' . trim($_GET["url2"], '/');
        }

        // Support PHP built-in server route: php -S localhost:8080 -t public public/index.php
        if ($path === '/' && isset($_SERVER["REQUEST_URI"])) {
            $requestPath = parse_url($_SERVER["REQUEST_URI"], PHP_URL_PATH);
            if ($requestPath !== false && $requestPath !== '/index.php') {
                $path = rtrim($requestPath, '/') ?: '/';
            }
        }

        $method = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes as $route) {
            if ($path == $route['path'] && $method == $route['method']) {
               /* echo "CONTROLLER : " . $route['controller'] . ", FUNCTION : " . $route['function']; */

                $function = $route['function'];
                $controller = new $route['controller'];
                $controller->$function();
                return;
            }
        }

        http_response_code(404);
        echo "CONTROLLER NOT FOUND";
    }

    
}
