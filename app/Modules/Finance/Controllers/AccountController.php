<?php

namespace App\Modules\Finance\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Finance\Models\AccountModel;

class AccountController extends BaseModuleController
{
      protected $accountModels;
      protected string $viewFolder = 'Account';

      public function __construct()
      {
            $this->accountModels = new AccountModel();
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
            

            $result = $this->accountModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}