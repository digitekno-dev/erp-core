<div data-form-header>
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Master Warehouse</h5>
            </div>

            <?= form_hidden('id', $warehouse['id'] ?? '') ?>
            <?= form_hidden('mode', $mode ?? 'new') ?>

            <div class="card-body">
                  <div class="row">
                        <div class="col-md-12">

                              <?= form_group('Warehouse Code',
                                    form_input(array_filter([
                                          'name'=>'whs_code',
                                          'class'=>'form-control '. (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                          'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                          'value'=>$warehouse['whs_code'] ?? '',
                                          'readonly'=>(($mode ?? 'new') === 'new' ? null : true),
                                    ], fn($v)=> $v !== null))
                              ) ?>

                              <?= form_group('Warehouse Name',
                              form_input([
                                    'name'=>'whs_name',
                                    'class' => 'form-control ' . (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                    'value'=>$warehouse['whs_name'] ?? ''
                              ])
                              ) ?>

                              <?= form_group('Address',
                              form_textarea([
                                    'name'=>'address',
                                    'class' => 'form-control ',
                                    'rows' => 5,
                                    'value'=>$warehouse['address'] ?? ''
                              ])
                              ) ?>

                              <?= form_ref_group(
                                    'Store','store_code',
                                    $warehouse['store_code'] ?? '',
                                    'master/reference/store',
                                    'store_code','store_name'
                              ) ?>

                              <?= form_group('HPP Method',
                              form_input([
                                    'name'=>'hpp_method',
                                    'class' => 'form-control ',
                                    'readonly' => (($mode ?? 'new') === 'new' ? true : null),
                                    'value'=>$warehouse['hpp_method'] ?? ''
                              ])
                              ) ?>


                              <?= form_group('Warehouse Group',
                                    form_dropdown(
                                          'whs_type',
                                          $warehouseTypeOptions,
                                          $warehouse['whs_type'] ?? '',
                                          ['class'=>'form-select']
                                    )
                              ) ?>

                               <?= form_group('Status',
                                    form_dropdown('status',['ACT'=>'Active','NON'=>'Inactive'],
                                    $warehouse['status'] ?? 'ACT',['class'=>'form-select'])
                              ) ?>

                              <?= form_group('Created',
                                    form_input(array_filter([
                                          'class'=>'form-control',
                                          'value'=>$warehouse['created'] ?? date('Y-m-d H:i:s'), 
                                          'readonly'=>true
                                    ], fn($v)=> $v !== null))
                              ) 
                              ?>

                              <?= form_group('Created By',
                                          form_input(array_filter([
                                                'class'=>'form-control',
                                                'value'=>$warehouse['created_by'] ?? session('usercode'),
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
     data-module="warehouse"
     data-status="<?= $warehouse['status'] ?? '0' ?>"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"utility/menu/add",
        "confirm":"inventory/whs/status/{id}/C",
        "approve":"inventory/whs/status/{id}/A",
        "reopen":"inventory/whs/status/{id}/R",
        "close":"inventory/whs/status/{id}/X",
        "pdf":"inventory/whs/export/pdf/{id}"
     }'
     >
</div>

            
