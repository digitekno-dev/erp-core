<?php

namespace App\Modules\Master\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\CustomerModel;

class CustomerController extends BaseModuleController
{
      protected $customerModels;
      protected string $viewFolder = 'Customer';

      public function __construct()
      {
            $this->customerModels = new CustomerModel();
      }

      public function index()
      {

      }
      
      function getReference()
      {
            $this->render('reference');
      }

      public function getReferenceData()
      {
            $draw   = $this->request->getPost('draw');
            $start  = $this->request->getPost('start');
            $length = $this->request->getPost('length');
            $search = json_decode($this->request->getPost('search'), true);
            $columns = $this->request->getPost('columns');
            

            $result = $this->customerModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}