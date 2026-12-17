<?php

declare(strict_types=1);

session_start();

define(
    constant_name: 'ROOT_DIR',
    value: dirname(path: __DIR__) . DIRECTORY_SEPARATOR
);

define(
    constant_name: 'VIEW_PATH',
    value: ROOT_DIR . 'views' . DIRECTORY_SEPARATOR
);

require_once ROOT_DIR . 'vendor' . DIRECTORY_SEPARATOR . 'autoload.php';

$routes = new App\Router();

$routes
    ->get(route: '/', action: [App\Controllers\Home::class, 'index']);

(new App\Main(
    router: $routes,
    request: [
        'URI' => $_SERVER['REQUEST_URI'],
        'METHOD' => $_SERVER['REQUEST_METHOD']
    ],
    envs: App\Tools\Config::getEnv(...[
        'DB_DRIVER',
        'DB_HOST',
        'DB_PORT',
        'DB_NAME',
        'DB_USERNAME',
        'DB_PASSWORD'
    ])
))->run();