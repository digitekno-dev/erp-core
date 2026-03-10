<form id="referenceStoreSearch" class="row g-2 mb-3">
      <div class="col-md-4">
            <?= form_input(['name'=>'store_code','class'=>'form-control','placeholder'=>'Store Code']) ?>
      </div>
      <div class="col-md-6">
            <?= form_input(['name'=>'store_name','class'=>'form-control','placeholder'=>'Store Name']) ?>
      </div>
      <div class="col-md-2">
            <button type="button" class="btn btn-primary w-100"
                  onclick="$('#referenceStoreTable').DataTable().draw()">Search</button>
      </div>
</form>
<table id="referenceStoreTable" class="table table-bordered table-hover w-100">
      <thead class="bg-light">
            <tr>
                  <th width="40">No</th>
                  <th>Code</th>
                  <th>Name</th>
            </tr>
      </thead>
</table>

<div data-reference-config='{
      "tableId":"referenceStoreTable",
      "searchId":"referenceStoreSearch",
      "getDataUrl":"master/reference/store/get-data",
      "valueField":"store_code",
      "displayField":"store_name",
      "targetInput":"#store_code",
      "columns":[
            {"data":"no","title":"No"},
            {"data":"store_code","title":"Store Code"},
            {"data":"store_name","title":"Store Name"}
      ]
}'>
</div>
