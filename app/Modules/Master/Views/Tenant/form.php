<div data-form-header>
<div class="card mb-3">
<div class="card-header">
    <h5 class="mb-0">Master Tenant</h5>
</div>

<?= form_hidden('digi_tenant_id', $tenant['digi_tenant_id'] ?? '') ?>
<?= form_hidden('mode', $mode ?? 'new') ?>

<div class="card-body">
<div class="row">

<?= form_group('Tenant Code',
    form_input(array_filter([
        'name' => 'tenant_code',
        'class' => 'form-control '.(($mode ?? 'new')==='new'?'validate-field':''),
        'data-required' => (($mode ?? 'new')==='new' ? true : null),
        'value' => $tenant['tenant_code'] ?? '',
        'readonly' => (($mode ?? 'new')==='new' ? null : true),
    ], fn($v) => $v !== null))
) ?>

<?= form_group('Tenant Name',
    form_input([
        'name' => 'tenant_name',
        'class' => 'form-control validate-field',
        'data-required' => true,
        'value' => $tenant['tenant_name'] ?? ''
    ])
) ?>

<?= form_group('Tenant Type',
    form_input([
        'name' => 'tenant_type',
        'class' => 'form-control',
        'value' => $tenant['tenant_type'] ?? ''
    ])
) ?>

<?= form_group('Phone',
    form_input([
        'name' => 'phone',
        'class' => 'form-control',
        'value' => $tenant['phone'] ?? ''
    ])
) ?>

<?= form_group('Email',
    form_input([
        'name' => 'email',
        'type' => 'email',
        'class' => 'form-control',
        'value' => $tenant['email'] ?? ''
    ])
) ?>

<?= form_group('Address',
    form_textarea([
        'name' => 'address',
        'class' => 'form-control',
        'rows' => 2,
        'value' => $tenant['address'] ?? ''
    ])
) ?>

<?= form_group('City',
    form_input([
        'name' => 'city',
        'class' => 'form-control',
        'value' => $tenant['city'] ?? ''
    ])
) ?>

<?= form_group('Province',
    form_input([
        'name' => 'province',
        'class' => 'form-control',
        'value' => $tenant['province'] ?? ''
    ])
) ?>

<?= form_group('Postal Code',
    form_input([
        'name' => 'postal_code',
        'class' => 'form-control',
        'value' => $tenant['postal_code'] ?? ''
    ])
) ?>

<?= form_group('Status',
    form_dropdown(
        'status',
        ['ACTIVE' => 'Active', 'INACTIVE' => 'Inactive'],
        $tenant['status'] ?? 'ACTIVE',
        ['class' => 'form-select']
    )
) ?>

<?= form_group('Created',
    form_input([
        'class' => 'form-control',
        'value' => $tenant['created_at'] ?? date('Y-m-d H:i:s'),
        'readonly' => true
    ])
) ?>

<?= form_group('Created By',
    form_input([
        'class' => 'form-control',
        'value' => session('username'),
        'readonly' => true
    ])
) ?>

</div>
</div>
</div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="tenant"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"core/tenant/add"
     }'>
</div>
