<?php

namespace App\Modules\Master\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\TenantModel;

class TenantController extends BaseModuleController
{
      protected $tenantModels;
      protected string $viewFolder = 'Tenant';

      public function __construct()
      {
            $this->tenantModels = new TenantModel();
      }

        public function index()
        {
            
            $privs = session('menu_privs')['ctrl_tenant'] ?? '';
            $data['privs'] = $privs;
            
            $this->render('index', $data);
        }

      public function getData(){
            $request = $this->request;

            $start  = (int) $request->getPost('start');
            $length = (int) $request->getPost('length');
            $draw   = (int) $request->getPost('draw');

            // custom search dari ModuleTableManager
            $searchJson = $request->getPost('search');
            $search     = $searchJson ? json_decode($searchJson, true) : [];

            // mapping ke query lama: getDataGrid($sqlwhere, $page)
            $result = $this->tenantModels->getData($start, $length, $search);

            return $this->response->setJSON([
                  'draw'            => $draw,
                  'recordsTotal'    => $result['total'],
                  'recordsFiltered' => $result['filtered'],
                  'data'            => $result['data'],
            ]); 
      }

      public function add()
      {
            $privs = session('menu_privs')['ctrl_tenant'] ?? '';
            $data = [
                  'mode'        => 'new',
                  'title'       => 'Edit Tenant',
                  'tenant'        => null,
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $tenant = $this->tenantModels->find($id);

            if (!$tenant) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Tenant not found");
            }

            $privs = session('menu_privs')['ctrl_tenant'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Tenant',
                  'tenant'        => $tenant,
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * SAVE (INSERT/UPDATE)
       */

      public function save()
      {
            return $this->response->setJSON(
                  $this->tenantModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->tenantModels->deleteFromRequest()
            );
      }
}