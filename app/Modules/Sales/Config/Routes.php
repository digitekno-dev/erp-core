<?php

namespace App\Modules\Sales\Config;

// Add root route inside the module
$routes->group('sales', ['namespace' => '\App\Modules\Sales\Controllers', 'filter' => 'authenticate'], function($routes) {
        $routes->get('', 'SalesController::index', );
        $routes->get('list', 'SalesController::list', );
});
