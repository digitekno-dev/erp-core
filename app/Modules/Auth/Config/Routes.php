<?php

namespace App\Modules\Auth\Config;

// Add root route inside the module
//$routes->get('/', 'AuthController::login', ['namespace' => '\App\Modules\Auth\Controllers']);

$routes->group('auth', ['namespace' => '\App\Modules\Auth\Controllers', 'filter' => 'redirectIfAuthenticated'], function($routes) {
    $routes->get('login', 'AuthController::index', );
    $routes->post('login', 'AuthController::login');  // Changed to match existing method
    //$routes->get('logout', 'AuthController::logout');
});

$routes->get('auth/logout', 'AuthController::logout', ['namespace' => '\App\Modules\Auth\Controllers']);