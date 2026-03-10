<?php

namespace App\Modules\Master\Models\Inventory;

use App\Modules\BaseModuleModel;

class ItemModel extends BaseModuleModel
{
      protected $table = 'digi_item';
      protected $allowedFields = []; 
      protected $useSoftDeletes = true;
      protected $useTimestamps = true;
    
      public function __construct() {
		parent::__construct();
	}

      public function getData($start, $length, $search)
      {
            // total filtered
            $filtered = $this->allCount($search);

            // total data (tanpa search)
            $sqlCountAll = "SELECT COUNT(*) AS total FROM digi_item";
            $total = $this->db->query($sqlCountAll)->getRow('total');

            // fetch data
            $results = $this->allByLimit($start, $length, $search);

            $data = [];
            $no = $start + 1;

            foreach ($results as $row) {
                  $data[] = [
                        'DT_RowId' => 'row_'.$row['id'], 
                        $no++,
                        $row['item_code'],
                        $row['item_name'],
                        $row['style_name'],
                        $row['unit_name'],
                        $row['family_name'],
                        $row['is_active'],
                        $row['created_by'],
                        $row['created']
                  ];
            }

            return [
                  'total'    => $total,
                  'filtered' => $filtered,
                  'data'     => $data
            ];
      }


      public function allByLimit($start, $length, $search = [])
      {
            $where = " WHERE 1=1 ";

            if (!empty($search)) {
                  $search = $this->collectSearch($search);

                  foreach ($search as $field => $value) {
                        if ($value === '' || $value === null) continue;

                        $value = strtolower($value);

                        switch ($field) {
                              case 'item_code':
                              case 'item_name':
                                    $where .= " AND LOWER(item.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              /*case 'status':
                                    $where .= " AND i.status = '{$value}' ";
                                    break;*/

                              default:
                                    $where .= " AND LOWER(item.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        item.*,
                        cat.category_name,
                        grp.group_name,
                        fam.family_name,
                        sty.style_name,
                        unit.unit_name
                  FROM
                        digi_item item
                  LEFT JOIN
                        digi_item_category cat on cat.digi_item_category_id = item.digi_item_category_id
                  LEFT JOIN
                        digi_item_group grp on grp.digi_item_group_id = item.digi_item_group_id
                  LEFT JOIN
                        digi_item_family fam on fam.digi_item_family_id = item.digi_item_family_id
                  LEFT JOIN
                        digi_item_style sty on sty.digi_item_style_id = item.digi_item_style_id
                  LEFT JOIN
                        digi_item_unit unit on unit.digi_item_unit_id = item.digi_item_unit_id
                  {$where}
                  ORDER BY item.item_code ASC
                  LIMIT {$length} OFFSET {$start}
            ";

            $results = $this->db->query($sql)->getResultArray();

            return $results;
      }

      public function getReferenceData($start,$length,$search,$columns)
      {
            // total filtered
            $filtered = $this->allCount($search);

            // total data (tanpa search)
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_item";
            $total = $this->db->query($sqlCountAll)->getRow('total');

            // fetch data
            $results = $this->getReferenceByLimit($start, $length, $search);

            $data = [];
            $no = $start + 1;

            foreach($results as $row){

                  foreach($columns as $col){
                        $field = $col['data'];   // ← ini key dari view
                        if($field != 'no'){
                              $item[$field] = $row[$field] ?? null;
                        } else {
                              $item[$field] = $no;
                        }
                  }
                  $no++;

                  $data[] = $item;
            }

            return [
                  'total'    => $total,
                  'filtered' => $filtered,
                  'data'     => $data
            ];
      }

      public function getReferenceByLimit($start, $length, $search)
      {
            $where = " WHERE 1=1 ";

            if (!empty($search)) {
                  $search = $this->collectSearch($search);

                  foreach ($search as $field => $value) {
                        if ($value === '' || $value === null) continue;

                        $value = strtolower($value);

                        switch ($field) {
                              case 'usercode':
                              case 'username':
                              case 'description':
                                    $where .= " AND LOWER(ias_item.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_item.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_item.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        ias_item.*
                  FROM
                        ias_item
                  {$where}
                  ORDER BY ias_item.customer_code ASC
                  LIMIT {$length} OFFSET {$start}
            ";

            $results = $this->db->query($sql)->getResultArray();

            return $results;
      }

      public function allCount($search = [])
      {
            $where = " WHERE 1=1 ";

            if (!empty($search)) {
                  $search = $this->collectSearch($search);

                  foreach ($search as $field => $value) {
                        if ($value === '' || $value === null) continue;

                        $value = strtolower($value);

                        switch ($field) {
                        case 'customer_code':
                        case 'customer_name':
                              $where .= " AND LOWER(item.{$field}) LIKE '%{$value}%' ";
                              break;

                        /*case 'status':
                              $where .= " AND item.status = '{$value}' ";
                              break;*/

                        default:
                              $where .= " AND LOWER(item.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT COUNT(*) AS total
                  FROM digi_item
                  {$where}
            ";

            $count = $this->db->query($sql)->getRowArray();

            return $count['total'] ?? 0;
      }

      public function getProductOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['item_code']] = $row['item_name'];
            }
            return $options;
      }
}