<?php

namespace App\Modules\Clinic\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Clinic\Models\UnitModel;
use App\Modules\Master\Models\ReferenceModel;

class UnitController extends BaseModuleController
{
      protected $unitModels;
      protected $referenceModels;
      protected string $viewFolder = 'Unit';

      public function __construct()
      {
            $this->unitModels = new UnitModel();
            $this->referenceModels = new ReferenceModel();
      }

        public function index()
        {
            
            $privs = session('menu_privs')['ctrl_clinic_unit'] ?? '';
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
            $result = $this->unitModels->getData($start, $length, $search);

            return $this->response->setJSON([
                  'draw'            => $draw,
                  'recordsTotal'    => $result['total'],
                  'recordsFiltered' => $result['filtered'],
                  'data'            => $result['data'],
            ]); 
      }

      public function add()
      {
            $privs = session('menu_privs')['ctrl_clinic_unit'] ?? '';

            $data = [
                  'mode'        => 'new',
                  'title'       => 'Edit Unit',
                  'unit_types' => $this->referenceModels->getReferenceOptions('CLINIC_UNIT_TYPE'),
                  'unit'        => null,
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $unit = $this->unitModels->find($id);

            if (!$unit) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Unit not found");
            }

            $privs = session('menu_privs')['ctrl_clinic_unit'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Unit',
                  'unit_types' => $this->referenceModels->getReferenceOptions('CLINIC_UNIT_TYPE'),
                  'unit'        => $unit,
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
                  $this->unitModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->unitModels->deleteFromRequest()
            );
      }
}