<div data-form-header>
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Master Product Category</h5>
            </div>

            <?= form_hidden('id', $productCategory['id'] ?? '') ?>
            <?= form_hidden('mode', $mode ?? 'new') ?>

            <div class="card-body">
                  <div class="row">
                        <div class="col-md-5">

                              <?= form_group('UOM Code',
                                    form_input(array_filter([
                                          'name'=>'item_ktg_code',
                                          'class'=>'form-control '. (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                          'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                          'value'=>$productCategory['item_ktg_code'] ?? '',
                                          'readonly'=>(($mode ?? 'new') === 'new' ? null : true),
                                    ], fn($v)=> $v !== null))
                              ) ?>

                              <?= form_group('UOM Name',
                              form_input([
                                    'name'=>'item_ktg_name',
                                    'class' => 'form-control ' . (($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                    'value'=>$productCategory['item_ktg_name'] ?? ''
                              ])
                              ) ?>

                               <?= form_group('Status',
                                    form_dropdown('status',['ACT'=>'Active','NON'=>'Inactive'],
                                    $productCategory['status'] ?? 'ACT',['class'=>'form-select'])
                              ) ?>

                              <?= form_group('Created',
                                    form_input(array_filter([
                                          'class'=>'form-control',
                                          'value'=>$productCategory['created'] ?? date('Y-m-d H:i:s'), 
                                          'readonly'=>true
                                    ], fn($v)=> $v !== null))
                              ) 
                              ?>

                              <?= form_group('Created By',
                                          form_input(array_filter([
                                                'class'=>'form-control',
                                                'value'=>$productCategory['created_by'] ?? session('usercode'),
                                                'readonly'=>true
                                          ], fn($v)=> $v !== null))
                              ) ?>

                        </div>
                        <div class="col-md-7">
                              <div class="card">
                                    <div class="card-header">
                                          Posting Control
                                    </div>
                                    <div class="card-body">
                                          <div class="row">
                                                <div class="col-md-6">
                                                       <?= form_ref_group('Inventory Account','inventory_account',$productCategory['inventory_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['inventory_account_name'] ?? '']) ?>
                                                      <?= form_ref_group('Inventory Intransit','intransit_account',$productCategory['intransit_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['intransit_account_name'] ?? '']) ?>
                                                      <?= form_ref_group('Sales Account','sales_account',$productCategory['sales_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['sales_account_name'] ?? '']) ?>
                                                      <?= form_ref_group('Sales Return Account','sales_return_account',$productCategory['sales_return_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['sales_return_account_name'] ?? '']) ?>
                                                      <?= form_ref_group('Sales Discount Account','item_discount_account',$productCategory['item_discount_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['item_discount_account_name'] ?? '']) ?>
                                                </div>
                                                <div class="col-md-6">

                                                            <?= form_ref_group('COGS Account','cogs_account',$productCategory['cogs_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['cogs_account_name'] ?? '']) ?>
                                                            <?= form_ref_group('Purchase Return Account','purchase_return_account',$productCategory['purchase_return_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['purchase_return_account_name'] ?? '']) ?>
                                                            <?= form_ref_group('Unbilled Goods Account','unbilled_goods_account',$productCategory['unbilled_goods_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['unbilled_goods_account_name'] ?? '']) ?>
                                                            <?= form_ref_group('Price Variant Account','ppv_account',$productCategory['ppv_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['ppv_account_name'] ?? '']) ?>
                                                            <?= form_ref_group('Inv Consignment Account','inv_cons_account',$productCategory['inv_cons_account'] ?? '', 'finance/reference/account','account_code','account_name',['mode'=>'map', 'name_value' => $productCategory['inv_cons_account_name'] ?? '']) ?>
                                                </div>
                                          </div>
                                    </div>
                              </div>
                        </div>
                  </div>
            </div>
      </div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="measure"
     data-status="<?= $productCategory['status'] ?? '0' ?>"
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

            
