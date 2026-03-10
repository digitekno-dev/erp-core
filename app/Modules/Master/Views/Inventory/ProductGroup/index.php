<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="itemKtgTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Product Group Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_ktg_code" class="form-control" id="search_item_ktg_code" placeholder="Product Group Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Product Group Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="item_ktg_name" class="form-control" id="search_item_ktg_name" placeholder="Product Group Name">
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
                        <h5>Product Group List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="product group"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/item-grp/add",
                                    "edit":"inventory/item-grp/edit/{id}",
                                    "duplicate":"inventory/item-grp/copy/{id}",
                                    "delete":"inventory/item-grp/delete/{id}",
                                    "preview":"inventory/item-grp/export/pdf",
                                    "excel":"inventory/item-grp/export/excel",
                                    "perm":"inventory/item-grp/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="item-grp-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "ProductGroup",
                                    "moduleTextName": "Product Group",
                                    "tableId": "itemKtgTable",
                                    "formId": "itemKtgForm",
                                    "modalId": "itemKtgFormModal",
                                    "searchId": "itemKtgSearch",
                                    "addButtonId": "addProduct Group",
                                    "editButtonClass": "edit-item-grp",
                                    "deleteButtonClass": "delete-item-grp",
                                    "getDataUrl": "inventory/item-grp/get-data",
                                    "addUrl": "inventory/item-grp/add",
                                    "editUrl": "inventory/item-grp/edit",
                                    "deleteUrl": "inventory/item-grp/delete",
                                    "saveUrl": "inventory/item-grp/save",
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
                                                <th>Product Group Code</th>
                                                <th>Product Group Name</th>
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