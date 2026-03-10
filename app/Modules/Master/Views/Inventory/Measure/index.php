<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="measTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Measure Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="meas_code" class="form-control" id="search_meas_code" placeholder="Measure Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Measure Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="measname" class="form-control" id="search_measname" placeholder="Measure Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="measSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Measure List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="measure"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/meas/add",
                                    "edit":"inventory/meas/edit/{id}",
                                    "duplicate":"inventory/meas/copy/{id}",
                                    "delete":"inventory/meas/delete/{id}",
                                    "preview":"inventory/meas/export/pdf",
                                    "excel":"inventory/meas/export/excel",
                                    "perm":"inventory/meas/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="meas-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "Measure",
                                    "moduleTextName": "Measure",
                                    "tableId": "measTable",
                                    "formId": "measForm",
                                    "modalId": "measFormModal",
                                    "searchId": "measSearch",
                                    "addButtonId": "addMeasure",
                                    "editButtonClass": "edit-meas",
                                    "deleteButtonClass": "delete-meas",
                                    "getDataUrl": "inventory/meas/get-data",
                                    "addUrl": "inventory/meas/add",
                                    "editUrl": "inventory/meas/edit",
                                    "deleteUrl": "inventory/meas/delete",
                                    "saveUrl": "inventory/meas/save",
                                    "formDisplayMode": "tab",
                                    "modalSize": "lg",
                                    "columnDefs":[{
                                          "orderable":true,
                                          "targets":[1,2]
                                    },{
                                          "className":"dt-center",
                                          "targets":[0,1,2]
                                    }]
                              }'>
                              <table id="measTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Measure Code</th>
                                                <th>Measure Name</th>
                                                <th>Description</th>
                                                <th>Created By</th>
                                                <th>Created Date</th>
                                          </tr>
                                    </thead>
                              </table>
                        </div>
                  </div>
            </div>
      </div>
</div>