<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="itemKtgTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Item Category Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_ktg_code" class="form-control" id="search_item_ktg_code" placeholder="Item Category Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Item Category Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="item_ktg_name" class="form-control" id="search_item_ktg_name" placeholder="Item Category Name">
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
                        <h5>Item Category List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="item category"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"master/inventory/item/category/add",
                                    "edit":"master/inventory/item/category/edit/{id}",
                                    "duplicate":"master/inventory/item/category/copy/{id}",
                                    "delete":"master/inventory/item/category/delete/{id}",
                                    "preview":"master/inventory/item/category/export/pdf",
                                    "excel":"master/inventory/item/category/export/excel",
                                    "perm":"master/inventory/item/category/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="item-ktg-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "ItemCategory",
                                    "moduleTextName": "Item Category",
                                    "tableId": "itemKtgTable",
                                    "formId": "itemKtgForm",
                                    "modalId": "itemKtgFormModal",
                                    "searchId": "itemKtgSearch",
                                    "addButtonId": "addItem Category",
                                    "editButtonClass": "edit-item-ktg",
                                    "deleteButtonClass": "delete-item-ktg",
                                    "getDataUrl": "master/inventory/item/category/get-data",
                                    "addUrl": "master/inventory/item/category/add",
                                    "editUrl": "master/inventory/item/category/edit",
                                    "deleteUrl": "master/inventory/item/category/delete",
                                    "saveUrl": "master/inventory/item/category/save",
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
                                                <th>Item Category Code</th>
                                                <th>Item Category Name</th>
                                                <th>Status</th>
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