<?php

namespace App\Modules\Purchase\Config;

$routes->group('purchase', ['namespace' => '\App\Modules\Purchase\Controllers'], function($routes) {
    $routes->get('/', 'PurchaseController::index');
    $routes->get('create', 'PurchaseController::create');
    $routes->post('store', 'PurchaseController::store');
    $routes->get('edit/(:num)', 'PurchaseController::edit/$1');
    $routes->post('update/(:num)', 'PurchaseController::update/$1');
    $routes->get('delete/(:num)', 'PurchaseController::delete/$1');
});