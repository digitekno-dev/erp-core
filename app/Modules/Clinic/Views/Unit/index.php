<div class="container-fluid  datatable-advance-wrapper">

      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="unitTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Unit Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="whs_code" class="form-control" id="search_whs_code" placeholder="Unit Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Unit Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="Unitname" class="form-control" id="search_whs_name" placeholder="Unit Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="unitSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Unit List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="unit"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"master/clinic/unit/add",
                                    "edit":"master/clinic/unit/edit/{id}",
                                    "delete":"master/clinic/unit/delete/{id}",
                                    "pdf":"master/clinic/unit/export/pdf",
                                    "excel":"master/clinic/unit/export/excel"
                              }'
                        >    
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="user-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "Unit",
                                    "moduleTextName": "Unit",
                                    "tableId": "unitTable",
                                    "formId": "unitForm",
                                    "modalId": "unitFormModal",
                                    "searchId": "unitSearch",
                                    "addButtonId": "addUnit",
                                    "editButtonClass": "edit-unit",
                                    "deleteButtonClass": "delete-unit",
                                    "getDataUrl": "master/clinic/unit/get-data",
                                    "addUrl": "master/clinic/unit/add",
                                    "editUrl": "master/clinic/unit/edit",
                                    "deleteUrl": "master/clinic/unit/delete",
                                    "saveUrl": "master/clinic/unit/save",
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
                              <table id="unitTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Unit Code</th>
                                                <th>Unit Name</th>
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