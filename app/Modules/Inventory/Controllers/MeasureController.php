<?php

namespace App\Modules\Inventory\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Inventory\Models\MeasureModel;
use App\Modules\Inventory\Models\MeasureUnitModel;

class MeasureController extends BaseModuleController
{
      protected $measureModels;
      protected $measureUnitModels;
      protected string $viewFolder = 'Measure';

      public function __construct()
      {
            $this->measureModels = new MeasureModel();
            $this->measureUnitModels = new MeasureUnitModel();
      }

      public function index()
      {
            $privs = session('menu_privs')['ctrl_meas'] ?? '';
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
            $result = $this->measureModels->getData($start, $length, $search);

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
            $privs = session('menu_privs')['ctrl_meas'] ?? '';
            $data = [
                  'mode'        => 'new',
                  'title'       => 'Add Measure',
                  'measure'        => null,
                  'measureUnitOptions' => $this->measureUnitModels->getMeasureUnitOptions(),
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $measure = $this->measureModels->find($id);

            if (!$measure) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Measure not found");
            }

            $privs = session('menu_privs')['ctrl_meas'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Measure',
                  'measure'        => $measure,
                  'measureUnitOptions' => $this->measureUnitModels->getMeasureUnitOptions(),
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
                  $this->measureModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->measureModels->deleteFromRequest()
            );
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
            

            $result = $this->measureModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}