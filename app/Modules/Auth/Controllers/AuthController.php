<?php

namespace App\Modules\Auth\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Auth\Models\AuthModel;

class AuthController extends BaseModuleController
{
        public function __construct()
        {
                $this->model = new AuthModel();
                $this->helpers = ['form', 'url'];
        }

        public function index()
        {
                return $this->login();
        }

      public function login()
      {
            if ($this->request->getMethod() === 'POST') {

                  $username = $this->request->getPost('username');
                  $password = $this->request->getPost('password');

                  $dataLogin = $this->model->getLoginData($username, $password);

                  if (is_array($dataLogin)) {

                        $row = $dataLogin[0];

                        // ===== Load Privileges =====
                        $privileges = $this->model->getPrivsByJobs($row['role_code']);

                        $menuPriv = [];
                        foreach ($privileges as $r) {
                        $menuPriv[$r['controller']] = $r['privilege_mask'];
                        }

                        // ===== Build Session =====
                        $this->session->set([
                              'logged_in'   => true,
                              'id'          => $row['digi_user_id'],
                              'tenant_id'          => $row['digi_tenant_id'],
                              'clinic_id'          => $row['digi_clinic_profile_id'],
                              'username'    => $row['username'],
                              'fullname'    => $row['fullname'],
                              'role_code'   => $row['role_code'],
                              'menu_privs'  => $menuPriv,
                        ]);

                        return redirect()->to(base_url(''));
                  }

                  // gagal login
                  return redirect()->back()->with('error', $dataLogin);
            }

            return view('App\Modules\Auth\Views\login');
      }


        public function logout(){
                $this->session->set('logged_in',false);
                $this->session->destroy();
                return redirect()->to(base_url('auth/login'));
        }
        
}