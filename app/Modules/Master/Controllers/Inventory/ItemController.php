<?php

namespace App\Modules\Master\Controllers\Inventory;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\Inventory\ItemModel;

class ItemController extends BaseModuleController
{
      protected $itemModels;
      protected string $viewFolder = 'Inventory';

      public function __construct()
      {
            $this->itemModels = new ItemModel();
      }

      public function index()
      {
            $privs = session('menu_privs')['ctrl_item_serie'] ?? '';
            $data['privs'] = $privs;
            //debugCode($data['privs']);
            $this->render('Item/index', $data);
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
            $result = $this->itemModels->getData($start, $length, $search);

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
            $privs = session('menu_privs')['ctrl_item_serie'] ?? '';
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
            $item = $this->itemModels->find($id);

            //debugCode($item);

            if (!$item) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Item not found");
            }

            $privs = session('menu_privs')['ctrl_item_serie'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Item',
                  'item'        => $item,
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
                  $this->itemModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->itemModels->deleteFromRequest()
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
            

            $result = $this->itemModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}