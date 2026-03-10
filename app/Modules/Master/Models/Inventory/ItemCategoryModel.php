<?php

namespace App\Modules\Master\Models\Inventory;

use App\Modules\BaseModuleModel;

class ItemCategoryModel extends BaseModuleModel
{
      protected $table = 'digi_item_category';
      protected $allowedFields = []; 
      protected $useSoftDeletes = false;
      protected $useTimestamps = false;
    
      public function __construct() {
		parent::__construct();
	}

      public function getData($start, $length, $search)
      {
            // total filtered
            $filtered = $this->allCount($search);

            // total data (tanpa search)
            $sqlCountAll = "SELECT COUNT(*) AS total FROM digi_item_category";
            $total = $this->db->query($sqlCountAll)->getRow('total');

            // fetch data
            $results = $this->allByLimit($start, $length, $search);

            $data = [];
            $no = $start + 1;

            foreach ($results as $row) {
                  $data[] = [
                        'DT_RowId' => 'row_'.$row['digi_item_category_id'], 
                        $no++,
                        $row['category_code'],
                        $row['category_name'],
                        $row['is_active'],
                        $row['created_user_id'],
                        $row['created_at']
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
                              case 'is_active':
                                    $where .= " AND is_active = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER({$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        *
                  FROM
                        digi_item_category
                  {$where}
                  ORDER BY digi_item_category_id ASC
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
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_item_ktg";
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
                                    $where .= " AND LOWER(ias_item_ktg.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_item_ktg.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_item_ktg.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        ias_item_ktg.*
                  FROM
                        ias_item_ktg
                  {$where}
                  ORDER BY ias_item_ktg.customer_code ASC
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
                              case 'is_active':
                                    $where .= " AND is_active = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER({$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT COUNT(*) AS total
                  FROM digi_item_category
                  {$where}
            ";

            $count = $this->db->query($sql)->getRowArray();

            return $count['total'] ?? 0;
      }

      public function getProductCategoryOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['category_code']] = $row['category_name'];
            }
            return $options;
      }
}