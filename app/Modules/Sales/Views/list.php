<!-- Button examples for different form display modes -->
<button class="btn btn-primary" onclick="window.formDisplay.loadForm({
    url: '<?= base_url('sales/create') ?>',
    title: 'Create New Sale',
    mode: 'right'
})">
    <i class="fa fa-plus"></i> New Sale (Right Form)
</button>

<button class="btn btn-info" onclick="window.formDisplay.loadForm({
    url: '<?= base_url('sales/create') ?>',
    title: 'Create New Sale',
    mode: 'modal'
})">
    <i class="fa fa-plus"></i> New Sale (Modal)
</button>

<button class="btn btn-success" onclick="window.formDisplay.loadForm({
    url: '<?= base_url('sales/create') ?>',
    title: 'Create New Sale',
    mode: 'tab'
})">
    <i class="fa fa-plus"></i> New Sale (Tab)
</button>

<!-- Example for edit button in sales list -->
<a href="javascript:void(0)" onclick="window.formDisplay.loadForm({
    url: '<?= base_url('sales/edit/1') ?>',
    title: 'Edit Sale',
    mode: 'right',
    data: { id: '1' }
})" class="btn btn-sm btn-primary">
    <i class="fa fa-edit"></i> Edit
</a>