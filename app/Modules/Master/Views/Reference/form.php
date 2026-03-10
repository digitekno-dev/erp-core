<div data-form-header>
    <div class="card mb-3">
        <div class="card-header">
            <h5 class="mb-0">Master Reference</h5>
        </div>

        <?= form_hidden('digi_ref_group_id', $group['digi_ref_group_id'] ?? '') ?>
        <?= form_hidden('mode', $mode ?? 'new') ?>

        <div class="card-body">
            <div class="row">
                <?= form_group('Group Code',
                    form_input([
                        'name' => 'group_code',
                        'class' => 'form-control validate-field',
                        'data-required' => true,
                        'value' => $group['group_code'] ?? ''
                    ])
                ) ?>

                <?= form_group('Group Name',
                    form_input([
                        'name' => 'group_name',
                        'class' => 'form-control validate-field',
                        'data-required' => true,
                        'value' => $group['group_name'] ?? ''
                    ])
                ) ?>
            </div>

            <!-- ref data toolbar -->
             <div class="mb-1" >
                  <button type="button" class="btn btn-sm btn-primary" data-table-add>Add</button>
                  <button type="button" class="btn btn-sm btn-warning" data-table-edit>Edit</button>
                  <button type="button" class="btn btn-sm btn-danger" data-table-delete>Delete</button>
            </div>

            <!-- ref data table -->
            <table class="table table-sm table-bordered"
                  data-table-editor
                  data-name="refs"
                  data-columns='[
                  {"name":"ref_code","label":"Ref Code","type":"text","required":true},
                  {"name":"ref_label","label":"Ref Label","type":"text","required":true},
                  {"name":"ref_order","label":"Order","type":"number"}
                  ]'>
                  <thead>
                        <tr>
                              <th width="30%">Ref Code</th>
                              <th>Ref Label</th>
                              <th width="15%" class="text-center">Order</th>
                        </tr>
                  </thead>
                  <tbody>
                        <?php foreach ($refs as $ref): ?>
                        <tr
                              data-ref_code="<?= $ref->ref_code ?>"
                              data-ref_label="<?= $ref->ref_label ?>"
                              data-ref_order="<?= $ref->ref_order ?>"
                        >
                              <td><?= $ref->ref_code ?></td>
                              <td><?= $ref->ref_label ?></td>
                              <td><?= $ref->ref_order ?></td>
                        </tr>
                        <?php endforeach ?>
                  </tbody>
            </table>

        </div>
    </div>
</div>

<!-- pass data to js -->
<script>
    window.__REF_DATA__ = <?= json_encode($refs ?? []) ?>;
</script>

<div class="erp-toolbar"
     data-mode="form"
     data-module="reference"
     data-privs="<?= $privs ?>"
     data-actions='{
        "new":"master/reference/add"
     }'>
</div>
