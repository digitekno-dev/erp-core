<table id="referenceMenuTree" class="table table-bordered table-hover w-100">
<thead>
<tr>
    <th>No</th>
    <th>Menu Path</th>
    <th>Group</th>
    <th>Code</th>
</tr>
</thead>
</table>

<div data-reference-config='{
   "tableId":"referenceMenuTree",
   "getDataUrl":"utility/menu/reference/get-data",
   "valueField":"child_code",
   "displayField":"path",
   "targetInput":"#parent_code",
   "multiple":false,
   "columns":[
      {"data":"no","title":"No"},
      {"data":"path","title":"Menu Path"},
      {"data":"module_group","title":"Group"},
      {"data":"child_code","title":"Code"}
   ]
}'></div>
