<?php

namespace App\Modules\Sales\Controllers;

use App\Modules\BaseModuleController;

class SalesController extends BaseModuleController
{
        public function index()
        {       
                return view('App\Modules\Sales\Views\index');
        }

        public function list() {
                // If it's an AJAX request, return only the content
                if ($this->request->isAJAX()) {
                        return view('App\Modules\Sales\Views\list');
                }
                
                // For direct access, return full page
                return view('layout/master', [
                        'content' => view('App\Modules\Sales\Views\list')
                ]);
        }
                
        public function create() {
                if ($this->request->isAJAX()) {
                        return view('sales/form');
                }
                return view('layout/master', ['content' => view('sales/form')]);
        }
                
        public function edit($id) {
                $sale = $this->salesModel->find($id);
                if ($this->request->isAJAX()) {
                        return view('sales/form', ['sale' => $sale]);
                }
                return view('layout/master', ['content' => view('sales/form', ['sale' => $sale])]);
                }
                
                public function save() {
                if ($this->request->isAJAX()) {
                        // Process form submission
                        $success = true; // Your save logic here
                        
                        return $this->response->setJSON([
                        'success' => $success,
                        'message' => $success ? 'Sale saved successfully' : 'Error saving sale'
                        ]);
                }
                // Handle non-AJAX request
        }
}



