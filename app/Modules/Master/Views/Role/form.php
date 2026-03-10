<div data-form-header>
<div class="card mb-3">
<div class="card-header">
    <h5 class="mb-0">Master Role</h5>
</div>

<?= form_hidden('digi_role_id', $role['digi_role_id'] ?? '') ?>
<?= form_hidden('mode', $mode ?? 'new') ?>

<div class="card-body">
<div class="row">

<?= form_group('Role Code',
    form_input(array_filter([
        'name'=>'role_code',
        'class'=>'form-control '.(($mode ?? 'new')==='new'?'validate-field':''),
        'data-required'=>(($mode ?? 'new')==='new'?true:null),
        'value'=>$role['role_code'] ?? '',
        'readonly'=>(($mode ?? 'new')==='new'?null:true),
    ],fn($v)=>$v!==null))
) ?>

<?= form_group('Role Name',
    form_input([
        'name'=>'role_name',
        'class'=>'form-control '.(($mode ?? 'new')==='new'?'validate-field':''),
        'data-required'=>(($mode ?? 'new')==='new'?true:null),
        'value'=>$role['role_name'] ?? ''
    ])
) ?>

<?= form_group('Role Description',
    form_input([
        'name'=>'role_desc',
        'class'=>'form-control',
        'value'=>$role['role_desc'] ?? ''
    ])
) ?>

<?= form_group('Created',
    form_input([
        'class'=>'form-control',
        'value'=>$role['created_at'] ?? date('Y-m-d H:i:s'),
        'readonly'=>true
    ])
) ?>

<?= form_group('Created By',
    form_input([
        'class'=>'form-control',
        'value'=>session('username'),
        'readonly'=>true
    ])
) ?>

</div>
</div>
</div>
</div>

<div class="erp-toolbar"
     data-mode="form"
     data-module="role"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"master/role/add",
        "pdf":"master/role/export/pdf/{id}"
     }'>
</div>
