<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="itemKtgTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Product Serie Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_serie_code" class="form-control" id="search_item_serie_code" placeholder="Product Serie Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Product Serie Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="item_serie_name" class="form-control" id="search_item_serie_name" placeholder="Product Serie Name">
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
                        <h5>Product Serie List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="product serie"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/item-serie/add",
                                    "edit":"inventory/item-serie/edit/{id}",
                                    "duplicate":"inventory/item-serie/copy/{id}",
                                    "delete":"inventory/item-serie/delete/{id}",
                                    "preview":"inventory/item-serie/export/pdf",
                                    "excel":"inventory/item-serie/export/excel",
                                    "perm":"inventory/item-serie/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="item-serie-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "ProductSerie",
                                    "moduleTextName": "Product Serie",
                                    "tableId": "itemKtgTable",
                                    "formId": "itemKtgForm",
                                    "modalId": "itemKtgFormModal",
                                    "searchId": "itemKtgSearch",
                                    "addButtonId": "addProduct Serie",
                                    "editButtonClass": "edit-item-serie",
                                    "deleteButtonClass": "delete-item-serie",
                                    "getDataUrl": "inventory/item-serie/get-data",
                                    "addUrl": "inventory/item-serie/add",
                                    "editUrl": "inventory/item-serie/edit",
                                    "deleteUrl": "inventory/item-serie/delete",
                                    "saveUrl": "inventory/item-serie/save",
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
                                                <th>Product Serie Code</th>
                                                <th>Product Serie Name</th>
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