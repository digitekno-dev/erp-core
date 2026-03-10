<div data-form-header>
<div class="card mb-3">
<div class="card-header">
    <h5 class="mb-0">Master Clinic Profile</h5>
</div>

<?= form_hidden('digi_clinic_profile_id', $profile['digi_clinic_profile_id'] ?? '') ?>
<?= form_hidden('mode', $mode ?? 'new') ?>
<?= form_hidden('digi_tenant_id', $profile['digi_tenant_id'] ?? session('tenant_id')) ?>

<div class="card-body">
<div class="row">

    <div class="col-md-6">

        <?= form_group('Clinic Code',
            form_input(array_filter([
                'name' => 'clinic_code',
                'class' => 'form-control '.(($mode ?? 'new')==='new'?'validate-field':''),
                'data-required' => (($mode ?? 'new')==='new' ? true : null),
                'value' => $profile['clinic_code'] ?? '',
                'readonly' => (($mode ?? 'new')==='new' ? null : true),
            ], fn($v) => $v !== null))
        ) ?>

        <?= form_group('Clinic Name',
            form_input([
                'name' => 'clinic_name',
                'class' => 'form-control validate-field',
                'data-required' => true,
                'value' => $profile['clinic_name'] ?? ''
            ])
        ) ?>

        <?= form_group('Clinic Type',
            form_input([
                'name' => 'clinic_type',
                'class' => 'form-control',
                'value' => $profile['clinic_type'] ?? ''
            ])
        ) ?>

        <?= form_group('License No',
            form_input([
                'name' => 'license_no',
                'class' => 'form-control',
                'value' => $profile['license_no'] ?? ''
            ])
        ) ?>

        <?= form_group('NPWP',
            form_input([
                'name' => 'npwp',
                'class' => 'form-control',
                'value' => $profile['npwp'] ?? ''
            ])
        ) ?>

        <?= form_group('Phone',
            form_input([
                'name' => 'phone',
                'class' => 'form-control',
                'value' => $profile['phone'] ?? ''
            ])
        ) ?>

        <?= form_group('Email',
            form_input([
                'name' => 'email',
                'type' => 'email',
                'class' => 'form-control',
                'value' => $profile['email'] ?? ''
            ])
        ) ?>
        <?= form_group('Website',
            form_input([
                'name' => 'website',
                'class' => 'form-control',
                'value' => $profile['website'] ?? ''
            ])
        ) ?>
        <?= form_group('Open Time',
            form_input([
                'name' => 'open_time',
                'type' => 'time',
                'class' => 'form-control',
                'value' => $profile['open_time'] ?? ''
            ])
        ) ?>

        <?= form_group('Close Time',
            form_input([
                'name' => 'close_time',
                'type' => 'time',
                'class' => 'form-control',
                'value' => $profile['close_time'] ?? ''
            ])
        ) ?>

        <?= form_group('Timezone',
            form_input([
                'name' => 'timezone',
                'class' => 'form-control',
                'value' => $profile['timezone'] ?? 'Asia/Jakarta'
            ])
        ) ?>
    </div>

    <div class="col-md-6">
        <?= form_group('Address',
            form_textarea([
                'name' => 'address',
                'class' => 'form-control',
                'rows' => 2,
                'value' => $profile['address'] ?? ''
            ])
        ) ?>

        <?= form_group('Village',
            form_input([
                'name' => 'village',
                'class' => 'form-control',
                'value' => $profile['village'] ?? ''
            ])
        ) ?>

        <?= form_group('District',
            form_input([
                'name' => 'district',
                'class' => 'form-control',
                'value' => $profile['district'] ?? ''
            ])
        ) ?>

        <?= form_group('City',
            form_input([
                'name' => 'city',
                'class' => 'form-control',
                'value' => $profile['city'] ?? ''
            ])
        ) ?>

        <?= form_group('Province',
            form_input([
                'name' => 'province',
                'class' => 'form-control',
                'value' => $profile['province'] ?? ''
            ])
        ) ?>

        <?= form_group('Postal Code',
            form_input([
                'name' => 'postal_code',
                'class' => 'form-control',
                'value' => $profile['postal_code'] ?? ''
            ])
        ) ?>

        <?= form_group('Notes',
            form_textarea([
                'name' => 'notes',
                'class' => 'form-control',
                'rows' => 2,
                'value' => $profile['notes'] ?? ''
            ])
        ) ?>

        <?= form_group('Status',
            form_dropdown(
                'is_active',
                ['Y' => 'Active', 'N' => 'Inactive'],
                $profile['is_active'] ?? 'Y',
                ['class' => 'form-select']
            )
        ) ?>

<?= form_group('Created At',
    form_input([
        'class' => 'form-control',
        'value' => $profile['created_at'] ?? date('Y-m-d H:i:s'),
        'readonly' => true
    ])
) ?>

<?= form_group('Created By',
    form_input([
        'class' => 'form-control',
        'value' => $profile['created_user_id'] ?? session('username'),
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
     data-module="clinic_profile"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"master/clinic/profile/add",
        "pdf":"master/clinic/export/pdf/{id}"
     }'>
</div>
