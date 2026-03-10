<div class="container-fluid  datatable-advance-wrapper">

      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="tenantTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Tenant Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="whs_code" class="form-control" id="search_whs_code" placeholder="Tenant Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Tenant Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="Tenantname" class="form-control" id="search_whs_name" placeholder="Tenant Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="tenantSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Tenant List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-privs="<?= $privs ?>"
                              data-module="tenant"
                              data-actions='{
                                    "new":"master/tenant/add",
                                    "edit":"master/tenant/edit/{id}",
                                    "duplicate":"master/tenant/copy/{id}",
                                    "delete":"master/tenant/delete/{id}",
                                    "pdf":"master/tenant/export/pdf",
                                    "excel":"master/tenant/export/excel"
                              }'
                        >    
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="user-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "Tenant",
                                    "moduleTextName": "Tenant",
                                    "tableId": "tenantTable",
                                    "formId": "tenantForm",
                                    "modalId": "tenantFormModal",
                                    "searchId": "tenantSearch",
                                    "addButtonId": "addTenant",
                                    "editButtonClass": "edit-tenant",
                                    "deleteButtonClass": "delete-tenant",
                                    "getDataUrl": "master/tenant/get-data",
                                    "addUrl": "master/tenant/add",
                                    "editUrl": "master/tenant/edit",
                                    "deleteUrl": "master/tenant/delete",
                                    "saveUrl": "master/tenant/save",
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
                              <table id="tenantTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Tenant Code</th>
                                                <th>Tenant Name</th>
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