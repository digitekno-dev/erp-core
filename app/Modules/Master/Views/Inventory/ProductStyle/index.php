<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="itemKtgTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Product Style Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_style_code" class="form-control" id="search_item_style_code" placeholder="Product Style Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Product Style Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="item_style_name" class="form-control" id="search_item_style_name" placeholder="Product Style Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="itemKtgSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Product Style List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="product style"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/item-style/add",
                                    "edit":"inventory/item-style/edit/{id}",
                                    "duplicate":"inventory/item-style/copy/{id}",
                                    "delete":"inventory/item-style/delete/{id}",
                                    "preview":"inventory/item-style/export/pdf",
                                    "excel":"inventory/item-style/export/excel",
                                    "perm":"inventory/item-style/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="item-style-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "ProductStyle",
                                    "moduleTextName": "Product Style",
                                    "tableId": "itemKtgTable",
                                    "formId": "itemKtgForm",
                                    "modalId": "itemKtgFormModal",
                                    "searchId": "itemKtgSearch",
                                    "addButtonId": "addProduct Style",
                                    "editButtonClass": "edit-item-style",
                                    "deleteButtonClass": "delete-item-style",
                                    "getDataUrl": "inventory/item-style/get-data",
                                    "addUrl": "inventory/item-style/add",
                                    "editUrl": "inventory/item-style/edit",
                                    "deleteUrl": "inventory/item-style/delete",
                                    "saveUrl": "inventory/item-style/save",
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
                              <table id="itemKtgTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Product Style Code</th>
                                                <th>Product Style Name</th>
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