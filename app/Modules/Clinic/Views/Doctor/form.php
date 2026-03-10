<div data-form-header>
      <div class="card mb-3">
            <div class="card-header">
                  <h5 class="mb-0">Master Dokter</h5>
            </div>

            <?= form_hidden('digi_doctor_id', $doctor['digi_doctor_id'] ?? '') ?>
            <?= form_hidden('digi_tenant_id', $doctor['digi_tenant_id'] ?? session('tenant_id')) ?>
            <?= form_hidden('digi_clinic_profile_id', $doctor['digi_clinic_profile_id'] ?? session('clinic_id')) ?>
            <?= form_hidden('mode', $mode ?? 'new') ?>

            <div class="card-body">
                  <div class="row">

                        <!-- KIRI -->
                        <div class="col-md-6">

                              <?= form_group('Doctor Code',
                                    form_input(array_filter([
                                    'name' => 'doctor_code',
                                    'class' => 'form-control '.(($mode ?? 'new') === 'new' ? 'validate-field' : ''),
                                    'data-required' => (($mode ?? 'new') === 'new' ? true : null),
                                    'value' => $doctor['doctor_code'] ?? '',
                                    'readonly' => (($mode ?? 'new') === 'new' ? null : true),
                                    ], fn($v) => $v !== null))
                              ) ?>

                              <?= form_group('Nama Lengkap',
                                    form_input([
                                    'name' => 'full_name',
                                    'class' => 'form-control validate-field',
                                    'data-required' => true,
                                    'value' => $doctor['full_name'] ?? ''
                                    ])
                              ) ?>

                              <?= form_group('Jenis Kelamin',
                                    form_dropdown(
                                    'gender_code',
                                    $genders,
                                    $doctor['gender_code'] ?? '',
                                    ['class' => 'form-select']
                                    )
                              ) ?>

                              <?= form_group('Phone',
                                    form_input([
                                    'name' => 'phone',
                                    'class' => 'form-control',
                                    'value' => $doctor['phone'] ?? ''
                                    ])
                              ) ?>

                              <?= form_group('Email',
                                    form_input([
                                    'name'  => 'email',
                                    'type'  => 'email',
                                    'class' => 'form-control',
                                    'value' => $doctor['email'] ?? ''
                                    ])
                              ) ?>

                        </div>

                        <!-- KANAN -->
                        <div class="col-md-6">

                              <?= form_group('Spesialisasi',
                                    form_dropdown(
                                    'specialization',
                                    $specializations ?? [], // dari digi_ref_data
                                    $doctor['specialization'] ?? '',
                                    ['class' => 'form-select']
                                    )
                              ) ?>

                              <?= form_group('No. SIP',
                                    form_input([
                                    'name' => 'sip_number',
                                    'class' => 'form-control',
                                    'value' => $doctor['sip_number'] ?? ''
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
     data-module="clinic_doctor"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"clinic/doctor/add"
     }'>
</div>
