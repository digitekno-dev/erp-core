<div class="container-fluid datatable-advance-wrapper">
<div class="col-sm-12">

<div class="card mb-3">
    <div class="card-body">
        <form id="roleTableSearch" class="row g-2 mb-3">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Role Code</label>
                    <input type="text" name="role_code" class="form-control" id="search_role_code">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Role Name</label>
                    <input type="text" name="role_name" class="form-control" id="search_role_name">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button class="btn btn-primary w-100" id="roleSearch">
                        <i class="simple-icon-magnifier"></i> Search
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card">
<div class="card-header pb-0 card-no-border d-flex justify-content-between align-items-center">
    <h5>Role List</h5>

    <div class="erp-toolbar"
         data-mode="list"
         data-module="role"
         data-privs="<?= $privs ?>"
         data-actions='{
            "new":"master/role/add",
            "edit":"master/role/edit/{id}",
            "delete":"master/role/delete/{id}",
            "perm":"master/role/perm/{id}"
         }'>
        <button data-toolbar-extra class="btn btn-warning erp-action"
                data-action="perm"
                data-url="master/role/perm/{id}">
            <i class="fa fa-key"></i> Atur Akses
        </button>
    </div>
</div>

<div class="card-body">
<div class="tab-pane fade" id="role-tab-content" data-module-config='{
    "moduleName":"Role",
    "moduleTextName":"Role",
    "tableId":"roleTable",
    "formId":"roleForm",
    "searchId":"roleSearch",
    "addButtonId":"addRole",
    "editButtonClass":"edit-role",
    "deleteButtonClass":"delete-role",
    "getDataUrl":"master/role/get-data",
    "addUrl":"master/role/add",
    "editUrl":"master/role/edit",
    "deleteUrl":"master/role/delete",
    "saveUrl":"master/role/save",
    "formDisplayMode":"tab"
}'>

<table id="roleTable" class="display nowrap w-100">
<thead>
<tr>
    <th>No</th>
    <th>Role Code</th>
    <th>Role Name</th>
    <th>Description</th>
    <th>Created At</th>
</tr>
</thead>
</table>

</div>
</div>
</div>
</div>
</div>
