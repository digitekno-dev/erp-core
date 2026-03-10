<?php

namespace App\Modules\Master\Config;

$routes->group('master', ['namespace' => '\App\Modules\Master\Controllers'], function($routes) {
      $routes->group('tenant', function($routes) {
            $routes->get('/', 'TenantController::index');
            $routes->post('get-data', 'TenantController::getData');
            $routes->get('add', 'TenantController::add');
            $routes->get('edit/(:num)', 'TenantController::edit/$1');
            $routes->post('save', 'TenantController::save');
            $routes->get('delete/(:num)', 'TenantController::delete/$1');
      });

      $routes->group('reference', function($routes) {
            $routes->get('/', 'ReferenceController::index');
            $routes->post('get-data', 'ReferenceController::getData');
            $routes->get('add', 'ReferenceController::add');
            $routes->get('edit/(:num)', 'ReferenceController::edit/$1');
            $routes->post('save', 'ReferenceController::save');
            $routes->get('delete/(:num)', 'ReferenceController::delete/$1');
      });

      $routes->group('role', function($routes) {
            $routes->get('/', 'RoleController::index');
            $routes->post('get-data', 'RoleController::getData');
            $routes->get('add', 'RoleController::add');
            $routes->get('edit/(:num)', 'RoleController::edit/$1');
            $routes->post('save', 'RoleController::save');
            $routes->get('delete/(:num)', 'RoleController::delete/$1');
            $routes->get('perm/(:num)', 'RoleController::perm/$1');
            $routes->post('perm/save', 'RoleController::savePerm');
            $routes->get('perm-general/(:segment)', 'RoleController::generalPerm/$1');
            $routes->post('perm-general/save', 'RoleController::generalPermSave');
            $routes->get('perm/(:segment)/(:segment)', 'RoleController::permMenu/$1/$2');
            $routes->post('perm/apply', 'RoleController::permApply');
      });

      $routes->group('user', function($routes) {
            $routes->get('/', 'UserController::index');
            $routes->post('get-data', 'UserController::getData');
            $routes->get('add', 'UserController::add');
            $routes->get('edit/(:num)', 'UserController::edit/$1');
            $routes->post('save', 'UserController::save');
            $routes->get('delete/(:num)', 'UserController::delete/$1');

            //Child Routes
            $routes->get('location/(:num)', 'UserController::location/$1');
            $routes->get('location/get-data/(:num)', 'UserController::getLocationDatatable/$1');
            
      });

      //Reference Routes
      /*$routes->group('reference', function($routes) {
            $routes->get('store', 'StoreController::getReference');
            $routes->post('store/get-data', 'StoreController::getReferenceData');
            $routes->get('customer', 'CustomerController::getReference');
            $routes->post('customer/get-data', 'CustomerController::getReferenceData');
            $routes->get('warehouse', 'WarehouseController::getReference');
            $routes->post('warehouse/get-data', 'WarehouseController::getReferenceData');
      });*/
});
//General Inventory Master
$routes->group('master', ['namespace' => '\App\Modules\Master\Controllers\Inventory'], function($routes) {
       $routes->group('inventory', function($routes) {
            $routes->group('item', function($routes) {
                  $routes->get('/', 'ItemController::index');
                  $routes->post('get-data', 'ItemController::getData');
                  $routes->get('add', 'ItemController::add');
                  $routes->get('edit/(:num)', 'ItemController::edit/$1');
                  $routes->post('save', 'ItemController::save');
                  $routes->get('delete/(:num)', 'ItemController::delete/$1');
                  $routes->group('category', function($routes) {
                        $routes->get('/', 'ItemCategoryController::index');
                        $routes->post('get-data', 'ItemCategoryController::getData');
                        $routes->get('add', 'ItemCategoryController::add');
                        $routes->get('edit/(:num)', 'ItemCategoryController::edit/$1');
                        $routes->post('save', 'ItemContrItemCategoryControlleroller::save');
                        $routes->get('delete/(:num)', 'ItemCategoryController::delete/$1');
                  });
            });
       });
});