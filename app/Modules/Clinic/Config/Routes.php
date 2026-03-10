<?php

namespace App\Modules\Clinic\Config;

$routes->group('master', ['namespace' => '\App\Modules\Clinic\Controllers'], function($routes) {
      //Master Clinic Routes
      $routes->group('clinic', function($routes) {
            //Master Clinic Profile
            $routes->group('profile', function($routes) {
                  $routes->get('/', 'ProfileController::index');
                  $routes->post('get-data', 'ProfileController::getData');
                  $routes->get('add', 'ProfileController::add');
                  $routes->get('edit/(:num)', 'ProfileController::edit/$1');
                  $routes->post('save', 'ProfileController::save');
                  $routes->get('delete/(:num)', 'ProfileController::delete/$1');
            });
            //Master Clinic Unit
            $routes->group('unit', function($routes) {
                  $routes->get('/', 'UnitController::index');
                  $routes->post('get-data', 'UnitController::getData');
                  $routes->get('add', 'UnitController::add');
                  $routes->get('edit/(:num)', 'UnitController::edit/$1');
                  $routes->post('save', 'UnitController::save');
                  $routes->get('delete/(:num)', 'UnitController::delete/$1');
            });
            //Master Clinic Doctor
            $routes->group('doctor', function($routes) {
                  $routes->get('/', 'DoctorController::index');
                  $routes->post('get-data', 'DoctorController::getData');
                  $routes->get('add', 'DoctorController::add');
                  $routes->get('edit/(:num)', 'DoctorController::edit/$1');
                  $routes->post('save', 'DoctorController::save');
                  $routes->get('delete/(:num)', 'DoctorController::delete/$1');
            });
            //Master Clinic Patient
            $routes->group('patient', function($routes) {
                  $routes->get('/', 'PatientController::index');
                  $routes->post('get-data', 'PatientController::getData');
                  $routes->get('add', 'PatientController::add');
                  $routes->get('edit/(:num)', 'PatientController::edit/$1');
                  $routes->post('save', 'PatientController::save');
                  $routes->get('delete/(:num)', 'PatientController::delete/$1');
            });
      });
});