<?php

namespace App\Modules\Master\Controllers\Inventory;

use App\Modules\BaseModuleController;
use App\Modules\Master\Models\Inventory\ItemCategoryModel;

class ItemCategoryController extends BaseModuleController
{
      protected $itemCategoryModels;
      protected string $viewFolder = 'Inventory';

      public function __construct()
      {
            $this->itemCategoryModels = new ItemCategoryModel();
      }

      public function index()
      {
            $privs = session('menu_privs')['ctrl_inventory_item_category'] ?? '';
            $data['privs'] = $privs;
            $this->render('ItemCategory\index', $data);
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
            $result = $this->itemCategoryModels->getData($start, $length, $search);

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
            $privs = session('menu_privs')['ctrl_inventory_item_category'] ?? '';
            $data = [
                  'mode'        => 'new',
                  'title'       => 'Add New Category',
                  'user'        => null,
                  'privs' => $privs
            ];

            $this->render('ItemCategory\form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $itemCategory = $this->itemCategoryModels->find($id);

            //debugCode($itemCategory);

            if (!$itemCategory) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("ItemCategory not found");
            }

            $privs = session('menu_privs')['ctrl_inventory_item_category'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit ItemCategory',
                  'itemCategory'        => $itemCategory,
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
                  $this->itemCategoryModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->itemCategoryModels->deleteFromRequest()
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
            

            $result = $this->itemCategoryModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}