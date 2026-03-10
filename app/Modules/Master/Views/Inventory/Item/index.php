<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="productTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Item Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_code" class="form-control" id="search_product_code" placeholder="Item Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Item Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-product"></i></span>
                                          <input type="text" name="item_name" class="form-control" id="search_product_name" placeholder="Item Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="productSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>User List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="product"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"master/inventory/item/add",
                                    "edit":"master/inventory/item/edit/{id}",
                                    "duplicate":"master/inventory/item/copy/{id}",
                                    "delete":"master/inventory/item/delete/{id}",
                                    "preview":"master/inventory/item/export/pdf",
                                    "excel":"master/inventory/item/export/excel"
                              }'
                        >    
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="product-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "User",
                                    "moduleTextName": "User",
                                    "tableId": "productTable",
                                    "formId": "productForm",
                                    "modalId": "productFormModal",
                                    "searchId": "productSearch",
                                    "addButtonId": "addUser",
                                    "editButtonClass": "edit-product",
                                    "deleteButtonClass": "delete-product",
                                    "getDataUrl": "master/inventory/item/get-data",
                                    "addUrl": "master/inventory/item/add",
                                    "editUrl": "master/inventory/item/edit",
                                    "deleteUrl": "master/inventory/item/delete",
                                    "saveUrl": "master/inventory/item/save",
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
                              <table id="productTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Item Code</th>
                                                <th>Item Name</th>
                                                <th>Item Brand</th>
                                                <th>Item Group</th>
                                                <th>Item Family</th>
                                                <th>Item Style</th>
                                                <th>Item Category</th>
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