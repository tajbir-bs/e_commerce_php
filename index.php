<?php

session_start();


define('ROOT_PATH', __DIR__);
define('BASE_URL', '/e_commerce');


require_once ROOT_PATH . '/config/Config.php';

spl_autoload_register(function ($class) {
    $paths = [
        ROOT_PATH . '/app/controllers/' . $class . '.php',
        ROOT_PATH . '/app/models/' . $class . '.php',
        ROOT_PATH . '/app/core/' . $class . '.php',
    ];

    foreach ($paths as $path) {
        if (file_exists($path)) {
            require_once $path;
            return;
        }
    }
});

$router = new Router();
$router->dispatch();

