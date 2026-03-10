<?php

namespace App\Modules\Purchase\Config;

$routes->group('inventory', ['namespace' => '\App\Modules\Inventory\Controllers'], function($routes) {
      $routes->group('meas', function($routes) {
            $routes->get('/', 'MeasureController::index');
            $routes->post('get-data', 'MeasureController::getData');
            $routes->get('add', 'MeasureController::add');
            $routes->get('edit/(:num)', 'MeasureController::edit/$1');
            $routes->post('save', 'MeasureController::save');
            $routes->get('delete/(:num)', 'MeasureController::delete/$1');
      });

      $routes->group('whs', function($routes) {
            $routes->get('/', 'WarehouseController::index');
            $routes->post('get-data', 'WarehouseController::getData');
            $routes->get('add', 'WarehouseController::add');
            $routes->get('edit/(:num)', 'WarehouseController::edit/$1');
            $routes->post('save', 'WarehouseController::save');
            $routes->get('delete/(:num)', 'WarehouseController::delete/$1');
      });

      $routes->group('item-ktg', function($routes) {
            $routes->get('/', 'ProductCategoryController::index');
            $routes->post('get-data', 'ProductCategoryController::getData');
            $routes->get('add', 'ProductCategoryController::add');
            $routes->get('edit/(:num)', 'ProductCategoryController::edit/$1');
            $routes->post('save', 'ProductCategoryController::save');
            $routes->get('delete/(:num)', 'ProductCategoryController::delete/$1');
      });

      $routes->group('item-grp', function($routes) {
            $routes->get('/', 'ProductGroupController::index');
            $routes->post('get-data', 'ProductGroupController::getData');
            $routes->get('add', 'ProductGroupController::add');
            $routes->get('edit/(:num)', 'ProductGroupController::edit/$1');
            $routes->post('save', 'ProductGroupController::save');
            $routes->get('delete/(:num)', 'ProductGroupController::delete/$1');
      });

      $routes->group('item-fam', function($routes) {
            $routes->get('/', 'ProductFamilyController::index');
            $routes->post('get-data', 'ProductFamilyController::getData');
            $routes->get('add', 'ProductFamilyController::add');
            $routes->get('edit/(:num)', 'ProductFamilyController::edit/$1');
            $routes->post('save', 'ProductFamilyController::save');
            $routes->get('delete/(:num)', 'ProductFamilyController::delete/$1');
      });

      $routes->group('item-style', function($routes) {
            $routes->get('/', 'ProductStyleController::index');
            $routes->post('get-data', 'ProductStyleController::getData');
            $routes->get('add', 'ProductStyleController::add');
            $routes->get('edit/(:num)', 'ProductStyleController::edit/$1');
            $routes->post('save', 'ProductStyleController::save');
            $routes->get('delete/(:num)', 'ProductStyleController::delete/$1');
      });

      $routes->group('item-brand', function($routes) {
            $routes->get('/', 'ProductBrandController::index');
            $routes->post('get-data', 'ProductBrandController::getData');
            $routes->get('add', 'ProductBrandController::add');
            $routes->get('edit/(:num)', 'ProductBrandController::edit/$1');
            $routes->post('save', 'ProductBrandController::save');
            $routes->get('delete/(:num)', 'ProductBrandController::delete/$1');
      });

      $routes->group('item-serie', function($routes) {
            $routes->get('/', 'ProductSerieController::index');
            $routes->post('get-data', 'ProductSerieController::getData');
            $routes->get('add', 'ProductSerieController::add');
            $routes->get('edit/(:num)', 'ProductSerieController::edit/$1');
            $routes->post('save', 'ProductSerieController::save');
            $routes->get('delete/(:num)', 'ProductSerieController::delete/$1');
      });

      $routes->group('item', function($routes) {
            $routes->get('/', 'ProductController::index');
            $routes->post('get-data', 'ProductController::getData');
            $routes->get('add', 'ProductController::add');
            $routes->get('edit/(:num)', 'ProductController::edit/$1');
            $routes->post('save', 'ProductController::save');
            $routes->get('delete/(:num)', 'ProductController::delete/$1');
      });
});