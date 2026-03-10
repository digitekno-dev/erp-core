<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Load module routes
$modules = ['Auth', 'Dashboard','Master','Clinic','Production','Inventory','Sales','Commercial','Finance','Report','Utility'];

foreach ($modules as $module) {
    $routes->group('', [], function($routes) use ($module) {
        $routePath = APPPATH . 'Modules/' . $module . '/Config/Routes.php';
        if (file_exists($routePath)) {
            require $routePath;
        }
    });
}
