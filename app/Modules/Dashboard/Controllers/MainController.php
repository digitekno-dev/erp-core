<?php

namespace App\Modules\Dashboard\Controllers;

use App\Modules\BaseModuleController;

class MainController extends BaseModuleController
{
    public function index()
    {
        $menuService = service('menu');
        $menus = $menuService->getUserMenu();
            //debugCode($menus);  
        return view('App\Modules\Dashboard\Views\index');
    }

}