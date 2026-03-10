<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="itemKtgTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Product Category Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_ktg_code" class="form-control" id="search_item_ktg_code" placeholder="Product Category Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Product Category Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="item_ktg_name" class="form-control" id="search_item_ktg_name" placeholder="Product Category Name">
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
                        <h5>Product Category List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="product category"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/item-ktg/add",
                                    "edit":"inventory/item-ktg/edit/{id}",
                                    "duplicate":"inventory/item-ktg/copy/{id}",
                                    "delete":"inventory/item-ktg/delete/{id}",
                                    "preview":"inventory/item-ktg/export/pdf",
                                    "excel":"inventory/item-ktg/export/excel",
                                    "perm":"inventory/item-ktg/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="item-ktg-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "ProductCategory",
                                    "moduleTextName": "Product Category",
                                    "tableId": "itemKtgTable",
                                    "formId": "itemKtgForm",
                                    "modalId": "itemKtgFormModal",
                                    "searchId": "itemKtgSearch",
                                    "addButtonId": "addProduct Category",
                                    "editButtonClass": "edit-item-ktg",
                                    "deleteButtonClass": "delete-item-ktg",
                                    "getDataUrl": "inventory/item-ktg/get-data",
                                    "addUrl": "inventory/item-ktg/add",
                                    "editUrl": "inventory/item-ktg/edit",
                                    "deleteUrl": "inventory/item-ktg/delete",
                                    "saveUrl": "inventory/item-ktg/save",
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
                                                <th>Product Category Code</th>
                                                <th>Product Category Name</th>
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