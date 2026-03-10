<?php

namespace App\Modules\Inventory\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Inventory\Models\ProductBrandModel;

class ProductBrandController extends BaseModuleController
{
      protected $productBrandModels;
      protected string $viewFolder = 'ProductBrand';

      public function __construct()
      {
            $this->productBrandModels = new ProductBrandModel();
      }

      public function index()
      {
            $privs = session('menu_privs')['ctrl_item_brand'] ?? '';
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
            $result = $this->productBrandModels->getData($start, $length, $search);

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
            $privs = session('menu_privs')['ctrl_item_brand'] ?? '';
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
            $productBrand = $this->productBrandModels->find($id);

            //debugCode($productBrand);

            if (!$productBrand) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("ProductBrand not found");
            }

            $privs = session('menu_privs')['ctrl_item_brand'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit ProductBrand',
                  'productBrand'        => $productBrand,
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
                  $this->productBrandModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->productBrandModels->deleteFromRequest()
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
            

            $result = $this->productBrandModels->getReferenceData($start, $length, $search, $columns);

            return $this->response->setJSON([
                  'draw'=>$draw,
                  'recordsTotal'=> $result['total'],
                  'recordsFiltered'=> $result['filtered'],
                  'data'=>$result['data']
            ]);
      }
}