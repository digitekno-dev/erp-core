<?php

namespace App\Modules\Inventory\Models;

use App\Modules\BaseModuleModel;

class ProductStyleModel extends BaseModuleModel
{
      protected $table = 'ias_item_style';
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
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_item_style";
            $total = $this->db->query($sqlCountAll)->getRow('total');

            // fetch data
            $results = $this->allByLimit($start, $length, $search);

            $data = [];
            $no = $start + 1;

            foreach ($results as $row) {
                  $data[] = [
                        'DT_RowId' => 'row_'.$row['id'], 
                        $no++,
                        $row['item_style_code'],
                        $row['item_style_name'],
                        $row['status'],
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
                              case 'item_style_code':
                              case 'item_style_name':
                                    $where .= " AND LOWER(ias_item_style.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_item_style.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_item_style.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        *
                  FROM
                        ias_item_style
                  {$where}
                  ORDER BY ias_item_style.item_style_code ASC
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
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_item_style";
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
                                    $where .= " AND LOWER(ias_item_style.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_item_style.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_item_style.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        ias_item_style.*
                  FROM
                        ias_item_style
                  {$where}
                  ORDER BY ias_item_style.customer_code ASC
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
                              $where .= " AND LOWER(ias_item_style.{$field}) LIKE '%{$value}%' ";
                              break;

                        case 'status':
                              $where .= " AND ias_item_style.status = '{$value}' ";
                              break;

                        default:
                              $where .= " AND LOWER(ias_item_style.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT COUNT(*) AS total
                  FROM ias_item_style
                  {$where}
            ";

            $count = $this->db->query($sql)->getRowArray();

            return $count['total'] ?? 0;
      }

      public function getProductStyleOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['item_style_code']] = $row['item_style_name'];
            }
            return $options;
      }
}