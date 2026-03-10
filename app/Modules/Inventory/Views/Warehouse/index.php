<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="whsTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Warehouse Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="whs_code" class="form-control" id="search_whs_code" placeholder="Warehouse Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Warehouse Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="whsname" class="form-control" id="search_whsname" placeholder="Warehouse Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="whsSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Warehouse List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="warehouse"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/whs/add",
                                    "edit":"inventory/whs/edit/{id}",
                                    "duplicate":"inventory/whs/copy/{id}",
                                    "delete":"inventory/whs/delete/{id}",
                                    "preview":"inventory/whs/export/pdf",
                                    "excel":"inventory/whs/export/excel",
                                    "perm":"inventory/whs/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="whs-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "Warehouse",
                                    "moduleTextName": "Warehouse",
                                    "tableId": "whsTable",
                                    "formId": "whsForm",
                                    "modalId": "whsFormModal",
                                    "searchId": "whsSearch",
                                    "addButtonId": "addWarehouse",
                                    "editButtonClass": "edit-whs",
                                    "deleteButtonClass": "delete-whs",
                                    "getDataUrl": "inventory/whs/get-data",
                                    "addUrl": "inventory/whs/add",
                                    "editUrl": "inventory/whs/edit",
                                    "deleteUrl": "inventory/whs/delete",
                                    "saveUrl": "inventory/whs/save",
                                    "formDisplayMode": "tab",
                                    "modalSize": "lg",
                                    "columnDefs":[{
                                          "orderable":true,
                                          "targets":[1,2]
                                    },{
                                          "className": "dt-head-center", 
                                          "targets": [ 2 ] 
                                    },{
                                          "className":"dt-center",
                                          "targets":[0,1,2,4,5,6,7]
                                    },{ 
                                          "targets": [3], 
                                           "className": "wrap-col"
                                    }]
                              }'>
                              <table id="whsTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Warehouse Code</th>
                                                <th>Warehouse Name</th>
                                                <th class="wrap-col">Address</th>
                                                <th>Whs Type</th>
                                                <th>Whs Type Name</th>
                                                <th>Mtd HPP</th>
                                                <th>Store</th>
                                                <th>Status</th>
                                          </tr>
                                    </thead>
                              </table>
                        </div>
                  </div>
            </div>
      </div>
</div>