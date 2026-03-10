<?php

namespace App\Modules\Clinic\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Clinic\Models\DoctorModel;
use App\Modules\Master\Models\ReferenceModel;

class DoctorController extends BaseModuleController
{
      protected $doctorModels;
      protected $referenceModels;
      protected string $viewFolder = 'Doctor';

      public function __construct()
      {
            $this->doctorModels = new DoctorModel();
            $this->referenceModels = new ReferenceModel();
      }

        public function index()
        {
            
            $privs = session('menu_privs')['ctrl_clinic_doctor'] ?? '';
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
            $result = $this->doctorModels->getData($start, $length, $search);

            return $this->response->setJSON([
                  'draw'            => $draw,
                  'recordsTotal'    => $result['total'],
                  'recordsFiltered' => $result['filtered'],
                  'data'            => $result['data'],
            ]); 
      }

      public function add()
      {
            $privs = session('menu_privs')['ctrl_clinic_doctor'] ?? '';

            $data = [
                  'mode'        => 'new',
                  'title'       => 'Edit Doctor',
                  'specializations' => $this->referenceModels->getReferenceOptions('DOCTOR_SPECIALIZATION'),
                  'genders' => $this->referenceModels->getReferenceOptions('GENDER'),
                  'doctor'        => null,
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $doctor = $this->doctorModels->find($id);

            if (!$doctor) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Doctor not found");
            }

            $privs = session('menu_privs')['ctrl_clinic_doctor'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Doctor',
                  'specializations' => $this->referenceModels->getReferenceOptions('DOCTOR_SPECIALIZATION'),
                  'genders' => $this->referenceModels->getReferenceOptions('GENDER'),
                  'doctor'        => $doctor,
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
                  $this->doctorModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->doctorModels->deleteFromRequest()
            );
      }
}