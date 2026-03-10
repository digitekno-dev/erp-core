<?php

namespace App\Modules\Dashboard\Config;



$routes->get('/', 'MainController::index', ['filter' => 'authenticate', 'namespace' => '\App\Modules\Dashboard\Controllers']);

$routes->group('dashboard', ['namespace' => '\App\Modules\Dashboard\Controllers'], function($routes) {
        $routes->get('/', 'DashboardController::index');
        $routes->post('visitor', 'DashboardController::getVisitor');
        $routes->post('current-sales', 'DashboardController::getCurrentSales');
        $routes->post('monthly-target', 'DashboardController::getMonthlyTarget');
        $routes->post('sales-report', 'DashboardController::getSalesReport');
});
