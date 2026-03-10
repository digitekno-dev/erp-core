<form id="referenceCustomerSearch" class="row g-2 mb-3">
      <div class="col-md-4">
            <?= form_input(['name'=>'customer_code','class'=>'form-control','placeholder'=>'Customer Code']) ?>
      </div>
      <div class="col-md-6">
            <?= form_input(['name'=>'customer_name','class'=>'form-control','placeholder'=>'Customer Name']) ?>
      </div>
      <div class="col-md-2">
            <button type="button" class="btn btn-primary w-100"
                  onclick="$('#referenceCustomerTable').DataTable().draw()">Search</button>
      </div>
</form>
<table id="referenceCustomerTable" class="table table-bordered table-hover w-100">
      <thead class="bg-light">
            <tr>
                  <th width="40">No</th>
                  <th>Code</th>
                  <th>Name</th>
            </tr>
      </thead>
</table>

<div data-reference-config='{
      "tableId":"referenceCustomerTable",
      "searchId":"referenceCustomerSearch",
      "getDataUrl":"master/reference/customer/get-data",
      "valueField":"customer_code",
      "displayField":"customer_name",
      "targetInput":"#customer_code",
      "multiple":false,
      "columns":[
            {"data":"no","title":"No"},
            {"data":"customer_code","title":"Customer Code"},
            {"data":"customer_name","title":"Customer Name"}
      ]
}'>
</div>
