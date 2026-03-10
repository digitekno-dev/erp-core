<div class="container-fluid  datatable-advance-wrapper">
      <div class="card mb-3">
            <div class="card-body">
                  <!-- Search form untuk ModuleTableManager -->
                  <form id="menuTableSearch" class="row g-2 mb-3">
                        <div class="row g-3">
                              <div class="col-md-4">
                              <label class="form-label">Menu Text</label>
                              <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                    <input type="text" name="mtext" class="form-control" id="search_mtext" placeholder="Menu Text">
                              </div>
                              </div>

                              <div class="col-md-4">
                              <label class="form-label">Menu Controller</label>
                              <div class="input-group">
                                    <span class="input-group-text"><i class="fa fa-file"></i></span>
                                    <input type="text" name="mctrl" class="form-control" id="search_mctrl" placeholder="Menu Controller">
                              </div>
                              </div>

                              <div class="col-md-4 d-flex align-items-end">
                              <button class="btn btn-primary w-100" id="menuSearch">
                                    <i class="simple-icon-magnifier"></i> Search
                              </button>
                              </div>
                        </div>
                  </form>
            </div>
      </div>
      <div class="card">
            <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                  <h5>Menu List</h5>
                  <div class="erp-toolbar"
                        data-mode="list"
                        data-module="menu"
                        data-privs="<?= $privs ?>"
                        data-actions='{
                              "new":"utility/menu/add",
                              "edit":"utility/menu/edit/{id}",
                              "duplicate":"utility/menu/copy/{id}",
                              "delete":"utility/menu/delete/{id}",
                              "pdf":"utility/menu/export/pdf",
                              "excel":"utility/menu/export/excel"
                        }'
                  >    
                  </div>
            </div>
            <div class="card-body">
                  <div class="tab-pane fade" id="menu-tab-content" role="tabpanel" data-module-config='{
                        "moduleName": "Menu",
                        "moduleTextName": "Menu",
                        "tableId": "menuTable",
                        "formId": "menuForm",
                        "modalId": "menuFormModal",
                        "searchId": "menuSearch",
                        "addButtonId": "addMenu",
                        "editButtonClass": "edit-menu",
                        "deleteButtonClass": "delete-menu",
                        "getDataUrl": "utility/menu/get-data",
                        "addUrl": "utility/menu/add",
                        "editUrl": "utility/menu/edit",
                        "deleteUrl": "utility/menu/delete",
                        "saveUrl": "utility/menu/save",
                        "formDisplayMode": "tab",
                        "modalSize": "lg",
                        "columnDefs":[{
                              "orderable":true,
                              "targets":[1,2]
                        },{
                              "className":"dt-center",
                              "targets":[0,1,2,3,4,6,7,8]
                        }]
                  }'>
                  <table id="menuTable" class="display nowrap" style="width:100%">
                        <thead>
                              <tr>
                                    <th>No</th>
                                    <th>Order</th>
                                    <th>Level</th>
                                    <th>Parent</th>
                                    <th>Code</th>
                                    <th>Label</th>
                                    <th>Controller</th>
                                    <th>Icon</th>
                                    <th>Status</th>
                              </tr>
                        </thead>
                  </table>
            </div>
      </div>
</div>