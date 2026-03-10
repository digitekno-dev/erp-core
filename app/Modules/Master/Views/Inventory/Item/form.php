<div data-form-header>
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Master Item</h5>
            </div>

            <?= form_hidden('id', $user['id'] ?? '') ?>
            <?= form_hidden('mode', $mode ?? 'new') ?>

            <div class="card-body">
                  <div class="row">
                  <!-- LEFT -->
                  <div class="col-md-6">

                        <?= form_group('User Code',
                              form_input(array_filter([
                                    'name'=>'usercode',
                                    'class'=>'form-control '. (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                    'value'=>$user['usercode'] ?? '',
                                    'readonly'=>(($mode ?? 'new') === 'new' ? null : true),
                              ], fn($v)=> $v !== null))
                        ) ?>

                        <?= form_group('User Name',
                        form_input([
                              'name'=>'username',
                              'class' => 'form-control ' . (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                              'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                              'value'=>$user['username'] ?? ''
                        ])
                        ) ?>

                        <?= form_group('Password',
                              form_password(array_filter([
                                    'name'  => 'password',
                                    'id'    => 'password',
                                    'class' => 'form-control ' . (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                    'data-password' => (($mode ?? 'new') === 'new' ? true : null),
                                    'data-min'      => (($mode ?? 'new') === 'new' ? 5 : null),
                              ], fn($v)=> $v !== null))
                        ) ?>

                        <?= form_group('Confirm Password',
                              form_password(array_filter([
                                    'name' => 'password_confirm',
                                    'id' => 'password_confirm',
                                    'class' => 'form-control ' . (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null)
                              ], fn($v)=> $v !== null))
                        ) ?>

                        <?= form_group('Job',
                              form_dropdown(
                                    'job_code',
                                    $jobOptions,
                                    $user['job_code'] ?? '',
                                    ['class'=>'form-select']
                              )
                        ) ?>

                        <?= form_group('User Level',
                              form_dropdown('user_level',
                                    ['1'=>'Level 1','2'=>'Level 2'],
                                    $user['level'] ?? '1',
                                    ['class'=>'form-select'])
                        ) ?>

                  </div>

                  <!-- RIGHT -->
                  <div class="col-md-6">

                        <?= form_ref_group(
                              'Default Store','store_code',
                              $user['store_code'] ?? '',
                              'master/reference/store',
                              'store_code','store_name'
                        ) ?>

                        <?= form_ref_group(
                              'Default Customer','customer_code',
                              $user['customer_code'] ?? '',
                              'master/reference/customer',
                              'customer_code','customer_name'
                        ) ?>

                        <?= form_ref_group(
                              'Default Warehouse','whs_code',
                              $user['whs_code'] ?? '',
                              'master/reference/warehouse',
                              'whs_code','whs_name'
                        ) ?>

                        <?= form_group('Status',
                              form_dropdown('status',['ACT'=>'Active','NON'=>'Inactive'],
                              $user['status'] ?? 'ACT',['class'=>'form-select'])
                        ) ?>

                        <?= form_group('Created',
                              form_input(array_filter([
                                    'class'=>'form-control',
                                    'value'=>$user['created'] ?? date('Y-m-d H:i:s'), 
                                    'readonly'=>true
                              ], fn($v)=> $v !== null))
                        ) 
                        ?>

                        <?= form_group('Created By',
                                    form_input(array_filter([
                                          'class'=>'form-control',
                                          'value'=>$user['created_by'] ?? session('usercode'),
                                          'readonly'=>true
                                    ], fn($v)=> $v !== null))
                        ) ?>

                        </div>

                  </div>
            </div>
      </div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="user"
     data-status="<?= $user['status'] ?? '0' ?>"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"utility/menu/add",
        "confirm":"master/user/status/{id}/C",
        "approve":"master/user/status/{id}/A",
        "reopen":"master/user/status/{id}/R",
        "close":"master/user/status/{id}/X",
        "pdf":"master/user/export/pdf/{id}"
     }'
     >
</div>

<div data-form-child
      data-child-module-config='{
            "childContainer":"#userLocationContainer",
            "childUrl":"master/user/location/<?= $user['id'] ?? '' ?>",
            "childUrlGetData":"master/user/location/get-data/<?= $user["id"] ?? '' ?>",
            "childTableId":"userLocationTable",
            "useDataTable":true,
            "requireParent":true,
            "behavior": "mapping"
      }'>

    <div id="userLocationContainer">
        <?php if (empty($user['id'])): ?>
            <div class="alert alert-info">
                Save user first to manage locations.
            </div>
        <?php endif; ?>
    </div>

</div>

            
