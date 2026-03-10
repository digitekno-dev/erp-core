<div class="container-fluid  datatable-advance-wrapper">
      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="itemKtgTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Product Family Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="item_fam_code" class="form-control" id="search_item_fam_code" placeholder="Product Family Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Product Family Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="item_fam_name" class="form-control" id="search_item_fam_name" placeholder="Product Family Name">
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
                        <h5>Product Family List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="product family"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"inventory/item-fam/add",
                                    "edit":"inventory/item-fam/edit/{id}",
                                    "duplicate":"inventory/item-fam/copy/{id}",
                                    "delete":"inventory/item-fam/delete/{id}",
                                    "preview":"inventory/item-fam/export/pdf",
                                    "excel":"inventory/item-fam/export/excel",
                                    "perm":"inventory/item-fam/perm/{id}"
                              }'
                        >     
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="item-fam-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "ProductFamily",
                                    "moduleTextName": "Product Family",
                                    "tableId": "itemKtgTable",
                                    "formId": "itemKtgForm",
                                    "modalId": "itemKtgFormModal",
                                    "searchId": "itemKtgSearch",
                                    "addButtonId": "addProduct Family",
                                    "editButtonClass": "edit-item-fam",
                                    "deleteButtonClass": "delete-item-fam",
                                    "getDataUrl": "inventory/item-fam/get-data",
                                    "addUrl": "inventory/item-fam/add",
                                    "editUrl": "inventory/item-fam/edit",
                                    "deleteUrl": "inventory/item-fam/delete",
                                    "saveUrl": "inventory/item-fam/save",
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
                                                <th>Product Family Code</th>
                                                <th>Product Family Name</th>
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