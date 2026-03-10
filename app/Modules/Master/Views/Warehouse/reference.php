<form id="referenceWarehouseSearch" class="row g-2 mb-3">
      <div class="col-md-4">
            <?= form_input(['name'=>'whs_code','class'=>'form-control','placeholder'=>'Warehouse Code']) ?>
      </div>
      <div class="col-md-6">
            <?= form_input(['name'=>'whs_name','class'=>'form-control','placeholder'=>'Warehouse Name']) ?>
      </div>
      <div class="col-md-2">
            <button type="button" class="btn btn-primary w-100"
                  onclick="$('#referenceWarehouseTable').DataTable().draw()">Search</button>
      </div>
</form>
<table id="referenceWarehouseTable" class="table table-bordered table-hover w-100">
      <thead class="bg-light">
            <tr>
                  <th width="40">No</th>
                  <th>Code</th>
                  <th>Name</th>
            </tr>
      </thead>
</table>

<div data-reference-config='{
      "tableId":"referenceWarehouseTable",
      "searchId":"referenceWarehouseSearch",
      "getDataUrl":"master/reference/warehouse/get-data",
      "valueField":"whs_code",
      "displayField":"whs_name",
      "targetInput":"#whs_code",
      "multiple":false,
      "columns":[
            {"data":"no","title":"No"},
            {"data":"whs_code","title":"Warehouse Code"},
            {"data":"whs_name","title":"Warehouse Name"}
      ]
}'>
</div>
