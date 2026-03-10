<?php

namespace App\Modules\Master\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\UserModel;
use App\Modules\Master\Models\RoleModel;

class UserController extends BaseModuleController
{
    protected $userModels;
    protected $roleModels;
    protected string $viewFolder = 'User';

    public function __construct()
    {
        $this->userModels = new UserModel();
        $this->roleModels = new RoleModel();
    }

    public function index()
    {
        $data['privs'] = session('menu_privs')['ctrl_user'] ?? '';
        $this->render('index', $data);
    }

    public function getData()
    {
        $start  = (int)$this->request->getPost('start');
        $length = (int)$this->request->getPost('length');
        $draw   = (int)$this->request->getPost('draw');

        $search = json_decode($this->request->getPost('search'), true) ?? [];

        $result = $this->userModels->getData($start, $length, $search);

        return $this->response->setJSON([
            'draw' => $draw,
            'recordsTotal' => $result['total'],
            'recordsFiltered' => $result['filtered'],
            'data' => $result['data'],
        ]);
    }

      public function add()
      {
            $data = [
                  'mode'  => 'new',
                  'user'  => null,
                  'roles' => $this->roleModels->getAllRoles(),
                  'userRoles' => [],
                  'privs' => session('menu_privs')['ctrl_user'] ?? ''
            ];
            $this->render('form', $data);
      }

      public function edit($id)
      {
            $user = $this->userModels->find($id);
            if (!$user) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();

            $data = [
                  'mode'  => 'edit',
                  'user'  => $user,
                  'roles' => $this->roleModels->getAllRoles(),
                  'userRoles' => $this->userModels->getUserRoles($id),
                  'privs' => session('menu_privs')['ctrl_user'] ?? ''
            ];
            $this->render('form', $data);
      }

      public function save()
      {
            return $this->response->setJSON(
                  $this->userModels->saveUserWithRoles($this->request->getPost())
            );
      }

      public function delete()
      {
            return $this->response->setJSON($this->userModels->deleteFromRequest());
      }
}
