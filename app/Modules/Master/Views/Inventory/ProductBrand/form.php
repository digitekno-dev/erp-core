<div data-form-header>
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Master Product Brand</h5>
            </div>

            <?= form_hidden('id', $productBrand['id'] ?? '') ?>
            <?= form_hidden('mode', $mode ?? 'new') ?>

            <div class="card-body">
                  <div class="row">
                        <div class="col-md-5">

                              <?= form_group('Product Brand Code',
                                    form_input(array_filter([
                                          'name'=>'item_brand_code',
                                          'class'=>'form-control '. (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                          'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                          'value'=>$productBrand['item_brand_code'] ?? '',
                                          'readonly'=>(($mode ?? 'new') === 'new' ? null : true),
                                    ], fn($v)=> $v !== null))
                              ) ?>

                              <?= form_group('Product Brand Name',
                              form_input([
                                    'name'=>'item_brand_name',
                                    'class' => 'form-control ' . (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                    'value'=>$productBrand['item_brand_name'] ?? ''
                              ])
                              ) ?>

                               <?= form_group('Status',
                                    form_dropdown('status',['ACT'=>'Active','NON'=>'Inactive'],
                                    $productBrand['status'] ?? 'ACT',['class'=>'form-select'])
                              ) ?>

                              <?= form_group('Created',
                                    form_input(array_filter([
                                          'class'=>'form-control',
                                          'value'=>$productBrand['created'] ?? date('Y-m-d H:i:s'), 
                                          'readonly'=>true
                                    ], fn($v)=> $v !== null))
                              ) 
                              ?>

                              <?= form_group('Created By',
                                          form_input(array_filter([
                                                'class'=>'form-control',
                                                'value'=>$productBrand['created_by'] ?? session('usercode'),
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
     data-module="measure"
     data-status="<?= $productBrand['status'] ?? '0' ?>"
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

            
