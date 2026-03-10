<?php

namespace App\Modules\Master\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\UserModel;
use App\Modules\Master\Models\JobModel;
use App\Modules\Master\Models\StoreModel;
use App\Modules\Master\Models\CustomerModel;

class UserController extends BaseModuleController
{
      protected $userModels;
      protected $jobModels;
      public $storeModels;
      public $customerModels;
      protected string $viewFolder = 'User';

      public function __construct()
      {
            $this->userModels = new UserModel();
            $this->jobModels = new JobModel();
            $this->storeModels = new StoreModel();
            $this->customerModels = new CustomerModel();
      }

        public function index()
        {
            
            $privs = session('menu_privs')['ctrl_user'] ?? '';
            $data['privs'] = $privs;
            //debugCode($data['privs']);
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
            $result = $this->userModels->getData($start, $length, $search);

            return $this->response->setJSON([
                  'draw'            => $draw,
                  'recordsTotal'    => $result['total'],
                  'recordsFiltered' => $result['filtered'],
                  'data'            => $result['data'],
            ]); 
      }

      public function add()
      {
            //debugCode(session('usercode'));
            $privs = session('menu_privs')['ctrl_user'] ?? '';
            $data = [
                  'mode'        => 'new',
                  'title'       => 'Edit User',
                  'user'        => null,
                  'jobOptions'   => $this->jobModels->getJobOptions(),
                  'storeOptions' => $this->storeModels->getStoreOptions(),
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $user = $this->userModels->find($id);

            if (!$user) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("User not found");
            }

            $privs = session('menu_privs')['ctrl_user'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit User',
                  'user'        => $user,
                  'jobOptions'   => $this->jobModels->getJobOptions(),
                  'storeOptions' => $this->storeModels->getStoreOptions(),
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
                  $this->userModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->userModels->deleteFromRequest()
            );
      }

      /**
       * CHILD ROUTE: LOCATION
       */
      public function location($userId)
      {
            $user = $this->userModels->find($userId);
            
            if (!$user) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("User not found");
            }
            $data = [
                  'user'  => $user,
                  'title' => 'User Location - ' . $user['username']
            ];         
            $this->render('location', $data);    
      }

      public function getLocationDatatable($userId)
      {
            $request = service('request');

            $start  = (int) $request->getGet('start');
            $length = (int) $request->getGet('length');
            $draw   = (int) $request->getGet('draw');

            $locations = $this->userModels->userLocations($userId, $length, $start);

            $total = $this->userModels->countUserLocations($userId);

            $rows = [];
            $no = $start + 1;

            foreach ($locations as $row) {
                  $rows[] = [
                        $no++,
                        esc($row['store_code']),
                        esc($row['store_name']),
                        esc($row['created_by']),
                        esc($row['created_at']),
                        '<button class="btn btn-sm btn-info edit-location" data-id="'.$row['id'].'">
                        <i class="fa fa-sm fa-pencil"></i>
                        </button> 
                        <button class="btn btn-sm btn-danger delete-location" data-id="'.$row['id'].'">
                        <i class="fa fa-sm fa-trash"></i>
                        </button>'
                  ];
            }

            return $this->response->setJSON([
                  'draw'            => $draw,
                  'recordsTotal'    => $total,
                  'recordsFiltered' => $total,
                  'data'            => $rows,
            ]);
      }

      function getStoreList()
      {

            $term = $this->request->getGet('term') ?? '';
            $stores = $this->storeModels->searchStores($term);

            $this->render('User/store', ['stores' => $stores]);
      }
}