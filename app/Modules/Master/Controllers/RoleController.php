<?php

namespace App\Modules\Master\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\RoleModel;

class RoleController extends BaseModuleController
{
    protected $roleModel;
    protected string $viewFolder = 'Role';

    public function __construct()
    {
        $this->roleModel = new RoleModel();
    }

    public function index()
    {
        $data['privs'] = session('menu_privs')['ctrl_role'] ?? '';
        $this->render('index', $data);
    }

    public function getData()
    {
        $start  = (int) $this->request->getPost('start');
        $length = (int) $this->request->getPost('length');
        $draw   = (int) $this->request->getPost('draw');
        $search = json_decode($this->request->getPost('search') ?? '[]', true);

        $result = $this->roleModel->getData($start, $length, $search);

        return $this->response->setJSON([
            'draw'=>$draw,
            'recordsTotal'=>$result['total'],
            'recordsFiltered'=>$result['filtered'],
            'data'=>$result['data']
        ]);
    }

    public function add()
    {
        $this->render('form', [
            'mode'=>'new',
            'role'=>null,
            'privs'=>session('menu_privs')['ctrl_role'] ?? ''
        ]);
    }

    public function edit($id)
    {
        $role = $this->roleModel->find($id);
        
        if(!$role) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Role not found");

        $this->render('form', [
            'mode'=>'edit',
            'role'=>$role,
            'privs'=>session('menu_privs')['ctrl_role'] ?? ''
        ]);
    }

    public function save()
    {
        return $this->response->setJSON(
            $this->roleModel->saveFromRequest()
        );
    }

    public function delete()
    {
        return $this->response->setJSON(
            $this->roleModel->deleteFromRequest()
        );
    }

    /* =======================
       PERMISSION SECTION
       ======================= */

    public function perm($id)
    {
        $r = $this->roleModel->find($id);

        return $this->render('permission', [
            'role_id'   => $r['digi_role_id'],
            'role_code' => $r['role_code'],
            'role_name' => $r['role_name']
        ]);
    }

    public function permMenu($group, $roleCode)
    {
        return $this->response->setJSON(
            $this->roleModel->buildPermissionTree($group, $roleCode)
        );
    }

    public function permApply()
    {
        $roleCode = $this->request->getPost('role_code');
        $payload  = $this->request->getPost('payload');

        if(!$roleCode || !$payload){
            return $this->response->setJSON(['status'=>false,'error'=>'Invalid payload']);
        }

        $this->roleModel->applyPermission($roleCode, $payload);

        return $this->response->setJSON(['status'=>true]);
    }

    public function generalPerm($role){
    return $this->response->setJSON(
        $this->roleModel->getGeneralPerm($role)
    );
}

public function generalPermSave(){
    $role = $this->request->getPost('role_code');
    $data = $this->request->getPost();
    unset($data['role_code'], $data['_token']);

    return $this->response->setJSON([
        'status'=>$this->roleModel->saveGeneralPerm($role,$data)
    ]);
}

}
