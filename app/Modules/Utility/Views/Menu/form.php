<div data-form-header data-module="menu">
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Utility Menu</h5>
            </div>
            <?= form_hidden('mode',$mode ?? 'new') ?>
            <?= form_hidden('digi_menu_id',$menu['digi_menu_id'] ?? '') ?>
            <?= form_hidden('module_group_code','MODULE_GROUP') ?>
            <div class="card-body">
                  <div class="row">
                        <div class="col-md-6">
                              <?= form_group('Order',
                              form_input(['name'=>'order_no','class'=>'form-control','value'=>$menu['order_no'] ?? ''])
                              ) ?>
                              <?= form_group('Level',
                              form_input(['name'=>'level','class'=>'form-control','value'=>$menu['level'] ?? ''])
                              ) ?>
                              <?= form_group('Parent Code',
                              form_input(['name'=>'parent_code','class'=>'form-control','value'=>$menu['parent_code'] ?? ''])
                              ) ?>
                              <?= form_group('Child Code',
                              form_input(['name'=>'child_code','class'=>'form-control','value'=>$menu['child_code'] ?? ''])
                              ) ?>
                              <?= form_group('Module Group',
                                    form_dropdown('module_group',
                                          ref_options('MODULE_GROUP'),
                                          $menu['module_group'] ?? '',
                                          ['class'=>'form-select']
                                    )
                              ) ?>
                        </div>

                        <div class="col-md-6">
                              <?= form_group('Label',
                              form_input(['name'=>'label','class'=>'form-control','value'=>$menu['label'] ?? ''])
                              ) ?>
                              <?= form_group('Controller',
                              form_input(['name'=>'controller','class'=>'form-control','value'=>$menu['controller'] ?? ''])
                              ) ?>
                              <?= form_group('Icon',
                              form_input(['name'=>'icon','class'=>'form-control','value'=>$menu['icon'] ?? ''])
                              ) ?>
                              <?= form_group('Active',
                              form_dropdown('is_active',['Y'=>'Yes','N'=>'No'],$menu['is_active'] ?? 'Y',['class'=>'form-select'])
                              ) ?>
                        </div>
                  </div>
            </div>
      </div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="menu"
     data-status="<?= $menu['status'] ?? '0' ?>"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"utility/menu/add",
        "confirm":"utility/menu/status/{id}/C",
        "approve":"utility/menu/status/{id}/A",
        "reopen":"utility/menu/status/{id}/R",
        "close":"utility/menu/status/{id}/X",
        "pdf":"utility/menu/export/pdf/{id}"
     }'
     >
</div>
<script>
window.MENU_FORM_AUTO = true;
</script>

            
