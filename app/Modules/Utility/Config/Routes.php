<?php

namespace App\Modules\Purchase\Config;

$routes->group('utility', ['namespace' => '\App\Modules\Utility\Controllers'], function($routes) {
      $routes->group('menu', function($routes) {
            $routes->get('/', 'MenuController::index');
            $routes->post('get-data', 'MenuController::getData');
            $routes->get('add', 'MenuController::add');
            $routes->get('edit/(:num)', 'MenuController::edit/$1');
            $routes->post('save', 'MenuController::save');
            $routes->get('delete/(:num)', 'MenuController::delete/$1');

            $routes->get('reference', 'MenuController::getReference');
            $routes->post('reference/get-data', 'MenuController::getReferenceData');
            $routes->get('generate/(:segment)', 'MenuController::generate/$1');
      });
});