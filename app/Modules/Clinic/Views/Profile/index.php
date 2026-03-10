<div class="container-fluid  datatable-advance-wrapper">

      <div class="col-sm-12">
            <div class="card mb-3">
                  <div class="card-body">
                        <!-- Search form untuk ModuleTableManager -->
                        <form id="profileTableSearch" class="row g-2 mb-3">
                              <div class="row g-3">
                                    <div class="col-md-4">
                                    <label class="form-label">Profile Code</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-eye"></i></span>
                                          <input type="text" name="whs_code" class="form-control" id="search_whs_code" placeholder="Profile Code">
                                    </div>
                                    </div>

                                    <div class="col-md-4">
                                    <label class="form-label">Profile Name</label>
                                    <div class="input-group">
                                          <span class="input-group-text"><i class="fa fa-user"></i></span>
                                          <input type="text" name="Profilename" class="form-control" id="search_whs_name" placeholder="Profile Name">
                                    </div>
                                    </div>

                                    <div class="col-md-4 d-flex align-items-end">
                                    <button class="btn btn-primary w-100" id="profileSearch">
                                          <i class="simple-icon-magnifier"></i> Search
                                    </button>
                                    </div>
                              </div>
                        </form>
                  </div>
            </div>
            <div class="card">
                  <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                        <h5>Profile List</h5>
                        <div class="erp-toolbar"
                              data-mode="list"
                              data-module="profile"
                              data-privs="<?= $privs ?>"
                              data-actions='{
                                    "new":"master/clinic/profile/add",
                                    "edit":"master/clinic/profile/edit/{id}",
                                    "delete":"master/clinic/profile/delete/{id}",
                                    "pdf":"master/clinic/profile/export/pdf",
                                    "excel":"master/clinic/profile/export/excel"
                              }'
                        >    
                        </div>
                  </div>
                  <div class="card-body">
                              <div class="tab-pane fade" id="user-tab-content" role="tabpanel" data-module-config='{
                                    "moduleName": "Profile",
                                    "moduleTextName": "Profile",
                                    "tableId": "profileTable",
                                    "formId": "profileForm",
                                    "modalId": "profileFormModal",
                                    "searchId": "profileSearch",
                                    "addButtonId": "addProfile",
                                    "editButtonClass": "edit-profile",
                                    "deleteButtonClass": "delete-profile",
                                    "getDataUrl": "master/clinic/profile/get-data",
                                    "addUrl": "master/clinic/profile/add",
                                    "editUrl": "master/clinic/profile/edit",
                                    "deleteUrl": "master/clinic/profile/delete",
                                    "saveUrl": "master/clinic/profile/save",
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
                              <table id="profileTable" class="display nowrap" style="width:100%">
                                    <thead>
                                          <tr>
                                                <th>No</th>
                                                <th>Profile Code</th>
                                                <th>Profile Name</th>
                                                <th>Created By</th>
                                                <th>Created Date</th>
                                                <th>Status</th>
                                          </tr>
                                    </thead>
                              </table>
                        </div>
                  </div>
            </div>
      </div>
</div>