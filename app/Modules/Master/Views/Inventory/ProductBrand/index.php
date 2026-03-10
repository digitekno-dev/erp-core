<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="itemKtgTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Product Brand Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_brand_code" class="form-control" id="search_item_brand_code" placeholder="Product Brand Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Product Brand Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="item_brand_name" class="form-control" id="search_item_brand_name" placeholder="Product Brand Name">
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
                        <h5>Product Brand List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="product brand"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/item-brand/add",
                                    "edit":"inventory/item-brand/edit/{id}",
                                    "duplicate":"inventory/item-brand/copy/{id}",
                                    "delete":"inventory/item-brand/delete/{id}",
                                    "preview":"inventory/item-brand/export/pdf",
                                    "excel":"inventory/item-brand/export/excel",
                                    "perm":"inventory/item-brand/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="item-brand-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "ProductBrand",
                                    "moduleTextName": "Product Brand",
                                    "tableId": "itemKtgTable",
                                    "formId": "itemKtgForm",
                                    "modalId": "itemKtgFormModal",
                                    "searchId": "itemKtgSearch",
                                    "addButtonId": "addProduct Brand",
                                    "editButtonClass": "edit-item-brand",
                                    "deleteButtonClass": "delete-item-brand",
                                    "getDataUrl": "inventory/item-brand/get-data",
                                    "addUrl": "inventory/item-brand/add",
                                    "editUrl": "inventory/item-brand/edit",
                                    "deleteUrl": "inventory/item-brand/delete",
                                    "saveUrl": "inventory/item-brand/save",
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
                                                <th>Product Brand Code</th>
                                                <th>Product Brand Name</th>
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