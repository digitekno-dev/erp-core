<div data-form-header>
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Master Measure</h5>
            </div>

            <?= form_hidden('id', $measure['id'] ?? '') ?>
            <?= form_hidden('mode', $mode ?? 'new') ?>

            <div class="card-body">
                  <div class="row">
                        <div class="col-md-12">

                              <?= form_group('UOM Code',
                                    form_input(array_filter([
                                          'name'=>'meas_code',
                                          'class'=>'form-control '. (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                          'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                          'value'=>$measure['meas_code'] ?? '',
                                          'readonly'=>(($mode ?? 'new') === 'new' ? null : true),
                                    ], fn($v)=> $v !== null))
                              ) ?>

                              <?= form_group('UOM Name',
                              form_input([
                                    'name'=>'meas_name',
                                    'class' => 'form-control ' . (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                    'value'=>$measure['meas_name'] ?? ''
                              ])
                              ) ?>

                               <?= form_group('Status',
                                    form_dropdown('status',['ACT'=>'Active','NON'=>'Inactive'],
                                    $measure['status'] ?? 'ACT',['class'=>'form-select'])
                              ) ?>

                              <?= form_group('Created',
                                    form_input(array_filter([
                                          'class'=>'form-control',
                                          'value'=>$measure['created'] ?? date('Y-m-d H:i:s'), 
                                          'readonly'=>true
                                    ], fn($v)=> $v !== null))
                              ) 
                              ?>

                              <?= form_group('Created By',
                                          form_input(array_filter([
                                                'class'=>'form-control',
                                                'value'=>$measure['created_by'] ?? session('usercode'),
                                                'readonly'=>true
                                          ], fn($v)=> $v !== null))
                              ) ?>

                              <?= form_group('Tax Unit Ref',
                                    form_dropdown(
                                          'meas_tax_code',
                                          $measureUnitOptions,
                                          $measure['meas_tax_code'] ?? '',
                                          ['class'=>'form-select']
                                    )
                              ) ?>

                        </div>
                  </div>
            </div>
      </div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="measure"
     data-status="<?= $measure['status'] ?? '0' ?>"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"utility/menu/add",
        "confirm":"inventory/meas/status/{id}/C",
        "approve":"inventory/meas/status/{id}/A",
        "reopen":"inventory/meas/status/{id}/R",
        "close":"inventory/meas/status/{id}/X",
        "pdf":"inventory/meas/export/pdf/{id}"
     }'
     >
</div>

            
