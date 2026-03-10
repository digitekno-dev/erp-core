<?php

namespace App\Modules\Utility\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Utility\Models\MenuModel;

class MenuController extends BaseModuleController
{
    protected $menuModels;
    protected string $viewFolder = 'Menu';

    public function __construct()
    {
        $this->menuModels = new MenuModel();
    }

    public function index()
    {
        $data['privs'] = session('menu_privs')['ctrl_menu'] ?? '';
        $this->render('index', $data);
    }

    public function getData()
    {
        $req = $this->request;

        $start  = (int)$req->getPost('start');
        $length = (int)$req->getPost('length');
        $draw   = (int)$req->getPost('draw');

        $search = json_decode($req->getPost('search') ?? '[]', true);

        $result = $this->menuModels->getData($start, $length, $search);

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data' => $result['data'],
        ]);
    }

    public function add()
    {
        $this->render('form', [
            'mode' => 'new',
            'title' => 'Add Menu',
            'menu' => null,
            'privs' => session('menu_privs')['ctrl_menu'] ?? ''
        ]);
    }

    public function edit($id)
    {
        $menu = $this->menuModels->find($id);
        if (!$menu) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

        $this->render('form', [
            'mode' => 'edit',
            'title' => 'Edit Menu',
            'menu' => $menu,
            'privs' => session('menu_privs')['ctrl_menu'] ?? ''
        ]);
    }

    public function save()
    {
        return $this->response->setJSON($this->menuModels->saveFromRequest());
    }

    public function delete()
    {
        return $this->response->setJSON($this->menuModels->deleteFromRequest());
    }

    public function getReference()
    {
        $this->render('reference');
    }

    public function getReferenceData()
    {
        $draw = $this->request->getPost('draw');
        $start = $this->request->getPost('start');
        $length = $this->request->getPost('length');
        $search = json_decode($this->request->getPost('search') ?? '[]', true);
        $columns = $this->request->getPost('columns');

        $result = $this->menuModels->getReferenceTreeData($start, $length, $search, $columns);
        
        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data' => $result['data']
        ]);
    }

    public function generate($parentCode)
    {
        $parent = $this->menuModels->where('child_code', $parentCode)->first();
        if (!$parent) return $this->response->setJSON(['status'=>false]);

        $mGen = service('mgen');

        return $this->response->setJSON([
            'parent_code' => $parentCode,
            'child_code'  => $mGen->nextChild($parentCode),
            'order_no'    => $mGen->nextOrder($parentCode),
            'level'       => $parent['level'] + 1,
            'module_group'=> $parent['module_group']
        ]);
    }
}
