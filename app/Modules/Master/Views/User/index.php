<div class="container-fluid datatable-advance-wrapper">
    <div class="col-sm-12">

        <!-- SEARCH -->
        <div class="card mb-3">
            <div class="card-body">
                <form id="userTableSearch" class="row g-2 mb-3">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">User Code</label>
                            <input type="text" name="user_code" class="form-control" placeholder="User Code">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Username</label>
                            <input type="text" name="username" class="form-control" placeholder="Username">
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn btn-primary w-100" id="userSearch">
                                <i class="simple-icon-magnifier"></i> Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- LIST -->
        <div class="card">
            <div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
                <h5>User List</h5>

                <div class="erp-toolbar"
                    data-mode="list"
                    data-module="user"
                    data-privs="<?= $privs ?>"
                    data-actions='{
                        "new":"master/user/add",
                        "edit":"master/user/edit/{id}",
                        "delete":"master/user/delete/{id}"
                    }'>
                </div>
            </div>

            <div class="card-body">
                <div class="tab-pane fade" id="user-tab-content" data-module-config='{
                    "moduleName":"User",
                    "moduleTextName":"User",
                    "tableId":"userTable",
                    "searchId":"userSearch",
                    "getDataUrl":"master/user/get-data",
                    "addUrl":"master/user/add",
                    "editUrl":"master/user/edit",
                    "deleteUrl":"master/user/delete",
                    "saveUrl":"master/user/save",
                    "formDisplayMode":"tab",
                    "columnDefs":[{
                        "orderable":true,
                        "targets":[1,2]
                    }]
                }'>

                    <table id="userTable" class="display nowrap" style="width:100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>User Code</th>
                                <th>Username</th>
                                <th>Full Name</th>
                                <th>Phone</th>
                                <th>Status</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
    </div>
</div>
