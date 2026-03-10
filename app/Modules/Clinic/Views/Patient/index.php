<div class="container-fluid  datatable-advance-wrapper">

      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="patientTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Patient Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="whs_code" class="form-control" id="search_whs_code" placeholder="Patient Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Patient Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="Patientname" class="form-control" id="search_whs_name" placeholder="Patient Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="patientSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Patient List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="patient"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"master/clinic/patient/add",
                                    "edit":"master/clinic/patient/edit/{id}",
                                    "delete":"master/clinic/patient/delete/{id}",
                                    "pdf":"master/clinic/patient/export/pdf",
                                    "excel":"master/clinic/patient/export/excel"
                              }'
                        >    
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="user-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "Patient",
                                    "moduleTextName": "Patient",
                                    "tableId": "patientTable",
                                    "formId": "patientForm",
                                    "modalId": "patientFormModal",
                                    "searchId": "patientSearch",
                                    "addButtonId": "addPatient",
                                    "editButtonClass": "edit-patient",
                                    "deleteButtonClass": "delete-patient",
                                    "getDataUrl": "master/clinic/patient/get-data",
                                    "addUrl": "master/clinic/patient/add",
                                    "editUrl": "master/clinic/patient/edit",
                                    "deleteUrl": "master/clinic/patient/delete",
                                    "saveUrl": "master/clinic/patient/save",
                                    "formDisplayMode": "tab",
                                    "modalSize": "lg",
                                    "columnDefs":[{
                                          "orderable":true,
                                          "targets":[1,2]
                                    },{
                                          "className":"dt-center",
                                          "targets":[0,1,2,3,4,5]
                                    }]
                              }'>
                              <table id="patientTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Patient Code</th>
                                                <th>Patient Name</th>
                                                <th>Created By</th>
                                                <th>Created Date</th>
                                                <th>Status</th>
                                          </tr>
                                    </thead>
                              </table>
                        </div>
                  </div>
            </div>
      </div>
</div>