<?php

namespace App\Modules\Inventory\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Inventory\Models\WarehouseModel;
use App\Modules\Inventory\Models\WarehouseTypeModel;

class WarehouseController extends BaseModuleController
{
      protected $warehouseModels;
      protected $warehouseTypeModels;
      protected string $viewFolder = 'Warehouse';

      public function __construct()
      {
            $this->warehouseModels = new WarehouseModel();
            $this->warehouseTypeModels = new WarehouseTypeModel();
      }

      public function index()
      {
            $privs = session('menu_privs')['ctrl_whs'] ?? '';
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
            $result = $this->warehouseModels->getData($start, $length, $search);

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
            $privs = session('menu_privs')['ctrl_whs'] ?? '';
            $data = [
                  'mode'        => 'new',
                  'title'       => 'Add Warehouse',
                  'warehouse'        => null,
                  'warehouseTypeOptions' => $this->warehouseTypeModels->getWarehouseTypeOptions(),
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $warehouse = $this->warehouseModels->find($id);

            if (!$warehouse) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Warehouse not found");
            }

            $privs = session('menu_privs')['ctrl_whs'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Warehouse',
                  'warehouse'        => $warehouse,
                  'warehouseTypeOptions' => $this->warehouseTypeModels->getWarehouseTypeOptions(),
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
                  $this->warehouseModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->warehouseModels->deleteFromRequest()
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
            

            $result = $this->warehouseModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}