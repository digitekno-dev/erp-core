<?php

namespace App\Modules\Purchase\Config;

$routes->group('finance', ['namespace' => '\App\Modules\FInance\Controllers'], function($routes) {
      //Reference Routes
      $routes->group('reference', function($routes) {
            $routes->get('account', 'AccountController::getReference');
            $routes->post('account/get-data', 'AccountController::getReferenceData');
      });
});