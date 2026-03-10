<div data-form-header>
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Master Unit / Poli</h5>
            </div>

            <?= form_hidden('digi_clinic_unit_id', $unit['digi_clinic_unit_id'] ?? '') ?>
            <?= form_hidden('digi_tenant_id', $unit['digi_tenant_id'] ?? session('tenant_id')) ?>
            <?= form_hidden('digi_clinic_profile_id', $unit['digi_clinic_profile_id'] ?? session('clinic_id')) ?>
            <?= form_hidden('mode', $mode ?? 'new') ?>

            <div class="card-body">
                  <div class="row">
                        <div class="col-md-12">

                        <?= form_group('Unit',
                                    form_dropdown(
                                          'unit_type',
                                          $unit_types,
                                          $unit['unit_type'] ?? '',
                                          ['class'=>'form-select']
                                    )
                              ) ?>

                        <?= form_group('Unit Code',
                        form_input(array_filter([
                              'name' => 'unit_code',
                              'class' => 'form-control '.(($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                              'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                              'value' => $unit['unit_code'] ?? '',
                              'readonly' => (($mode ?? 'new') === 'new' ? null : true),
                        ], fn($v) => $v !== null))
                        ) ?>

                        <?= form_group('Unit Name',
                        form_input([
                              'name' => 'unit_name',
                              'class' => 'form-control validate-field',
                              'data-required' => true,    
                              'value' => $unit['unit_name'] ?? ''
                        ])
                        ) ?>

                        <!-- ================== STANDARD FIELDS (SELALU DI AKHIR) ================== -->

                        <?= form_group('Status',
                        form_dropdown(
                              'is_active',
                              ['Y' => 'Active', 'N' => 'Inactive'],
                              $unit['is_active'] ?? 'Y',
                              ['class' => 'form-select']
                        )
                        ) ?>

                        <?= form_group('Created At',
                        form_input([
                              'class' => 'form-control',
                              'value' => $unit['created_at'] ?? date('Y-m-d H:i:s'),
                              'readonly' => true
                        ])
                        ) ?>

                        <?= form_group('Created By',
                        form_input([
                              'class' => 'form-control',
                              'value' => $unit['created_user_id'] ?? session('username'),
                              'readonly' => true
                        ])
                        ) ?>

                        </div>
                  </div>
            </div>
      </div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="clinic_unit"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"clinic/unit/add"
     }'>
</div>
