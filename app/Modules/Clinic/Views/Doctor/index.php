<div class="container-fluid  datatable-advance-wrapper">

      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="doctorTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Doctor Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="whs_code" class="form-control" id="search_whs_code" placeholder="Doctor Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Doctor Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="Doctorname" class="form-control" id="search_whs_name" placeholder="Doctor Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="doctorSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Doctor List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="doctor"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"master/clinic/doctor/add",
                                    "edit":"master/clinic/doctor/edit/{id}",
                                    "delete":"master/clinic/doctor/delete/{id}",
                                    "pdf":"master/clinic/doctor/export/pdf",
                                    "excel":"master/clinic/doctor/export/excel"
                              }'
                        >    
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="user-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "Doctor",
                                    "moduleTextName": "Doctor",
                                    "tableId": "doctorTable",
                                    "formId": "doctorForm",
                                    "modalId": "doctorFormModal",
                                    "searchId": "doctorSearch",
                                    "addButtonId": "addDoctor",
                                    "editButtonClass": "edit-doctor",
                                    "deleteButtonClass": "delete-doctor",
                                    "getDataUrl": "master/clinic/doctor/get-data",
                                    "addUrl": "master/clinic/doctor/add",
                                    "editUrl": "master/clinic/doctor/edit",
                                    "deleteUrl": "master/clinic/doctor/delete",
                                    "saveUrl": "master/clinic/doctor/save",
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
                              <table id="doctorTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Doctor Code</th>
                                                <th>Doctor Name</th>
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