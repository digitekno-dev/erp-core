<?php

namespace App\Modules\Clinic\Controllers;

use App\Modules\BaseModuleController;
use App\Modules\Clinic\Models\PatientModel;
use App\Modules\Master\Models\ReferenceModel;

class PatientController extends BaseModuleController
{
      protected $patientModels;
      protected $referenceModels;
      protected string $viewFolder = 'Patient';

      public function __construct()
      {
            $this->patientModels = new PatientModel();
            $this->referenceModels = new ReferenceModel();
      }

        public function index()
        {
            
            $privs = session('menu_privs')['ctrl_clinic_patient'] ?? '';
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
            $result = $this->patientModels->getData($start, $length, $search);

            return $this->response->setJSON([
                  'draw'            => $draw,
                  'recordsTotal'    => $result['total'],
                  'recordsFiltered' => $result['filtered'],
                  'data'            => $result['data'],
            ]); 
      }

      public function add()
      {
            $privs = session('menu_privs')['ctrl_clinic_patient'] ?? '';

            $data = [
                  'mode'        => 'new',
                  'title'       => 'Edit Patient',
                  'genders' => $this->referenceModels->getReferenceOptions('GENDER'),
                  'blood_types' => $this->referenceModels->getReferenceOptions('BLOOD_TYPE'),
                  'religions' => $this->referenceModels->getReferenceOptions('RELIGION'),
                  'marital_statuses' => $this->referenceModels->getReferenceOptions('MARITAL_STATUS'),
                  'educations' => $this->referenceModels->getReferenceOptions('EDUCATION'),
                  'patient'        => null,
                  'privs' => $privs
            ];

            $this->render('form', $data);
      }

      /**
       * FORM EDIT
       */
      public function edit($id)
      {
            $patient = $this->patientModels->find($id);

            if (!$patient) {
                  throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Patient not found");
            }

            $privs = session('menu_privs')['ctrl_clinic_patient'] ?? '';
            $data = [
                  'mode'        => 'edit',
                  'title'       => 'Edit Patient',
                  'specializations' => $this->referenceModels->getReferenceOptions('DOCTOR_SPECIALIZATION'),
                  'genders' => $this->referenceModels->getReferenceOptions('GENDER'),
                  'patient'        => $patient,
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
                  $this->patientModels->saveFromRequest()
            );
      }

      public function delete()
      {
            return $this->response->setJSON(
                  $this->patientModels->deleteFromRequest()
            );
      }
}