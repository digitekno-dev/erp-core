<?php

namespace App\Modules\Master\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\ReferenceModel;

class ReferenceController extends BaseModuleController
{
      protected $referenceModels;
      protected string $viewFolder = 'Reference';

      public function __construct()
      {
            $this->referenceModels = new ReferenceModel();
      }

      public function index()
      {
            $privs = session('menu_privs')['ctrl_reference'] ?? '';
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
            $result = $this->referenceModels->getData($start, $length, $search);

            return $this->response->setJSON([
                  'draw'            => $draw,
                  'recordsTotal'    => $result['total'],
                  'recordsFiltered' => $result['filtered'],
                  'data'            => $result['data'],
            ]); 
      }

      public function add()
      {
            $privs = session('menu_privs')['ctrl_reference'] ?? '';
            $data = [
                  'mode'        => 'new',
                  'title'       => 'Edit Tenant',
                  'reference'        => null,
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $reference = $this->referenceModels->find($id);

            if (!$reference) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Tenant not found");
            }

            //Get Reference Data by Group Code
            $refs = $this->referenceModels->getRefDataByGroupCode($reference['group_code']);

            $privs = session('menu_privs')['ctrl_reference'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Tenant',
                  'group'        => $reference,
                  'refs' => $refs,
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }
      
      function getReference()
      {
            $this->render('reference');
      }

      public function save()
      {
            return $this->response->setJSON(
                  $this->referenceModels->saveRefWithData($this->request->getPost())
            );
      }

      public function getReferenceData()
      {
            $draw   = $this->request->getPost('draw');
            $start  = $this->request->getPost('start');
            $length = $this->request->getPost('length');
            $search = json_decode($this->request->getPost('search'), true);
            $columns = $this->request->getPost('columns');

            $result = $this->referenceModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}