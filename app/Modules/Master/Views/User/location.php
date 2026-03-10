<div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
            <strong><?= esc($title) ?></strong>
            <div class="erp-toolbar">
                  <?= form_ref_multi_group(
                        'Store',
                        'master/reference/store',
                        'master/user/location-mapping-save',
                        $user['usercode'],
                        'store_code',
                        [
                              ['data'=>'store_code','title'=>'Code'],
                              ['data'=>'store_name','title'=>'Store']
                        ]
                  ) ?>
                  <button class="btn btn-danger erp-action"
                        data-action="delete"
                        data-url="master/user/location-delete/{id}">
                        <i class="fa fa-trash"></i> Delete
                  </button>
            </div>
      </div>

    <div class="card-body">
        <table
            id="userLocationTable"
            class="table table-bordered table-striped w-100"
        >
            <thead>
                <tr>
                    <th>No</th>
                    <th>Store Code</th>
                    <th>Store Name</th>
                    <th>Created By</th>
                    <th>Created Date</th>
                    <th>#</th>
                </tr>
            </thead>
        </table>
    </div>
</div>
