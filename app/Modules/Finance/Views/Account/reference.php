<form id="referenceAccountSearch" class="row g-2 mb-3">
      <div class="col-md-4">
            <?= form_input(['name'=>'account_code','class'=>'form-control','placeholder'=>'Account Code']) ?>
      </div>
      <div class="col-md-6">
            <?= form_input(['name'=>'account_name','class'=>'form-control','placeholder'=>'Account Name']) ?>
      </div>
      <div class="col-md-2">
            <button type="button" class="btn btn-primary w-100"
                  onclick="$('#referenceAccountTable').DataTable().draw()">Search</button>
      </div>
</form>
<table id="referenceAccountTable" class="table table-bordered table-hover w-100">
      <thead class="bg-light">
            <tr>
                  <th width="40">No</th>
                  <th>Code</th>
                  <th>Name</th>
            </tr>
      </thead>
</table>

<div data-reference-config='{
      "tableId":"referenceAccountTable",
      "searchId":"referenceAccountSearch",
      "getDataUrl":"finance/reference/account/get-data",
      "valueField":"account_code",
      "displayField":"account_name",
      "targetInput":"#account_code",
      "columns":[
            {"data":"no","title":"No"},
            {"data":"account_code","title":"Account Code"},
            {"data":"account_name","title":"Account Name"}
      ]
}'>
</div>
