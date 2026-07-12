<?php

define('LARAVEL_START', microtime(true));

if (isset($_SERVER['HTTP_X_FORWARDED_PREFIX'])) {
    $_SERVER['REQUEST_URI'] = substr($_SERVER['REQUEST_URI'], strlen($_SERVER['HTTP_X_FORWARDED_PREFIX']));
}

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

(require_once __DIR__.'/../bootstrap/app.php')
    ->handleRequest(Illuminate\Http\Request::capture());
