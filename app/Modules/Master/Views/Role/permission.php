<div data-form-header data-permission-root>
<div class="card mb-3">
<div class="card-header">
    <h5 class="mb-0">Permission : <?= $role_name ?> (<?= $role_code ?>)</h5>
    <input type="hidden" id="role_code" value="<?= $role_code ?>">
</div>

<div class="card-body">
<ul class="nav nav-tabs">
    <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#tab-general">General</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-master">Master</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-trans">Transaction</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-report">Reporting</a></li>
    <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#tab-utility">Others</a></li>
</ul>

<div class="tab-content p-3">

 <div id="tab-general" class="tab-pane fade show active" data-job="<?= $role_code ?>" data-general-form>
      <div class="row">
            <div class="col-md-6">
                  <div class="card">
                  <div class="card-header">General Access</div>
                  <div class="card-body">
                        <label><input type="checkbox" name="all_entity"> Akses All Entity</label><br>
                        <label><input type="checkbox" name="all_site"> Akses All Site</label><br>
                        <label><input type="checkbox" name="all_store"> Akses All Store</label><br>
                        <label><input type="checkbox" name="back_date"> Transaction Back Date</label><br>
                        <label><input type="checkbox" name="akses_hpp"> View HPP</label><br>
                        <label><input type="checkbox" name="akses_allcb"> Akses All Cash/Bank</label><br>
                        <label><input type="checkbox" name="add_rcp"> Add Detail Receive (Non PO)</label><br>
                        <label><input type="checkbox" name="auto_create_pi"> Create PI</label>
                  </div>
                  </div>
            </div>

            <div class="col-md-6">
                  <div class="card">
                  <div class="card-header">AR / TOP Limit</div>
                  <div class="card-body">
                        <label><input type="checkbox" name="bypass_top"> Bypass TOP limit</label><br>
                        <label><input type="checkbox" name="bypass_climit"> Bypass Credit Limit</label><br>
                        <label><input type="checkbox" name="bypass_pricelock"> Bypass Price Lock</label>
                  </div>
                  </div>
            </div>
      </div>
</div>

<div class="tab-pane fade" id="tab-master"
     data-permission-form data-group="master" data-role="<?= $role_code ?>">
<button type="button" class="btn btn-sm btn-primary mb-2"
        onclick="permissionEngine.saveMaster()">Save Master</button>
<table id="tblPermMaster" class="table table-sm table-bordered w-100"></table>
</div>

<div class="tab-pane fade" id="tab-trans"
     data-permission-form data-group="trans" data-role="<?= $role_code ?>">
<button type="button" class="btn btn-sm btn-primary mb-2"
        onclick="permissionEngine.saveTrans()">Save Transaction</button>
<table id="tblPermTrans" class="table table-sm table-bordered w-100"></table>
</div>

<div class="tab-pane fade" id="tab-report"
     data-permission-form data-group="report" data-role="<?= $role_code ?>">
<button type="button" class="btn btn-sm btn-primary mb-2"
        onclick="permissionEngine.saveReport()">Save Reporting</button>
<table id="tblPermReport" class="table table-sm table-bordered w-100"></table>
</div>

<div class="tab-pane fade" id="tab-utility"
     data-permission-form data-group="utility" data-role="<?= $role_code ?>">
<button type="button" class="btn btn-sm btn-primary mb-2"
        onclick="permissionEngine.saveUtility()">Save Other</button>
<table id="tblPermUtility" class="table table-sm table-bordered w-100"></table>
</div>

</div>
</div>
</div>
</div>
