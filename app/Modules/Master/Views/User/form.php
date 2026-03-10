<?php
      $userRoleCodes = array_column($userRoles ?? [], 'role_code');
      $defaultRole   = null;

      foreach (($userRoles ?? []) as $ur) {
            if ($ur['role_default']) {
                  $defaultRole = $ur['role_code'];
                  break;
            }
      }
?>

<div data-form-header>
<div class="card mb-3">
    <div class="card-header">
        <h5 class="mb-0">Master User</h5>
    </div>

    <?= form_hidden('digi_user_id', $user['digi_user_id'] ?? '') ?>
    <?= form_hidden('mode', $mode ?? 'new') ?>

    <div class="card-body">
    <div class="row">

    <!-- LEFT -->
    <div class="col-md-6">

        <?= form_group('User Code',
            form_input(array_filter([
                  'name'=>'user_code',
                  'class'=>'form-control '.(($mode ?? 'new')==='new'?'validate-field':''),
                  'data-required'=>(($mode ?? 'new')==='new'?true:null),
                  'value'=>$user['user_code'] ?? '',
                  'readonly'=>(($mode ?? 'new')==='new'?null:true)
            ], fn($v) => $v !== null))
        ) ?>

        <?= form_group('Username',
            form_input([
                'name'=>'username',
                'class'=>'form-control validate-field',
                'value'=>$user['username'] ?? ''
            ])
        ) ?>

        <?= form_group('Password',
            form_password(array_filter([
                  'name'=>'password',
                  'class'=>'form-control '.($mode==='new'?'validate-field':''),
                  'data-required'=>(($mode ?? 'new')==='new'? true : null),
                  'data-min'=>5,
                  'data-password'=>(($mode ?? 'new')==='new'? true : null),
                  'id'=> 'password'
            ], fn($v) => $v !== null))
        ) ?>

        <?= form_group('Confirm Password',
            form_password([
                  'name'=>'password_confirm',
                  'class'=>'form-control '.($mode==='new'?'validate-field':''),
                  'id'=> 'password_confirm'
            ])
        ) ?>

        <?= form_group('Full Name',
            form_input([
                'name'=>'fullname',
                'class'=>'form-control',
                'value'=>$user['fullname'] ?? ''
            ])
        ) ?>

        <?= form_group('Gender',
            form_dropdown('gender',
                ['MALE'=>'Male','FEMALE'=>'Female'],
                $user['gender'] ?? 'MALE',
                ['class'=>'form-select']
            )
        ) ?>

    </div>

    <!-- RIGHT -->
    <div class="col-md-6">

        <?= form_group('Phone',
            form_input([
                'name'=>'phone',
                'class'=>'form-control',
                'value'=>$user['phone'] ?? ''
            ])
        ) ?>

        <?= form_group('Status',
            form_dropdown('status',
                ['ACTIVE'=>'Active','INACTIVE'=>'Inactive'],
                $user['status'] ?? 'ACTIVE',
                ['class'=>'form-select']
            )
        ) ?>

        <?= form_group('Created At',
            form_input([
                'class'=>'form-control',
                'value'=>$user['created_at'] ?? date('Y-m-d H:i:s'),
                'readonly'=>true
            ])
        ) ?>

        <div class="card mt-3">
            <div class="card-header">
                  <h6 class="mb-0">User Roles</h6>
            </div>
            <div class="card-body">

                  <table class="table table-sm table-bordered align-middle">
                        <thead class="table-light">
                        <tr>
                              <th width="60%">Role</th>
                              <th width="20%" class="text-center">Assign</th>
                              <th width="20%" class="text-center">Default</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($roles as $r): 
                              $checked = in_array($r['role_code'], $userRoleCodes);
                        ?>
                        <tr>
                              <td>
                                    <strong><?= esc($r['role_name']) ?></strong><br>
                                    <small class="text-muted"><?= esc($r['role_code']) ?></small>
                              </td>

                              <td class="text-center">
                                    <input type="checkbox"
                                          name="roles[]"
                                          value="<?= $r['role_code'] ?>"
                                          class="form-check-input role-check"
                                          <?= $checked ? 'checked' : '' ?>>
                              </td>

                              <td class="text-center">
                                    <input type="radio"
                                          name="default_role"
                                          value="<?= $r['role_code'] ?>"
                                          class="form-check-input role-default"
                                          <?= ($defaultRole === $r['role_code']) ? 'checked' : '' ?>
                                          <?= !$checked ? 'disabled' : '' ?>>
                              </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                  </table>

            </div>
            </div>

    </div>

    </div>
    </div>
</div>
</div>
