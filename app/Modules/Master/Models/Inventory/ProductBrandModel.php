<?php

namespace App\Modules\Inventory\Models;

use App\Modules\BaseModuleModel;

class ProductBrandModel extends BaseModuleModel
{
      protected $table = 'ias_item_brand';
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
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_item_brand";
            $total = $this->db->query($sqlCountAll)->getRow('total');

            // fetch data
            $results = $this->allByLimit($start, $length, $search);

            $data = [];
            $no = $start + 1;

            foreach ($results as $row) {
                  $data[] = [
                        'DT_RowId' => 'row_'.$row['id'], 
                        $no++,
                        $row['item_brand_code'],
                        $row['item_brand_name'],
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
                              case 'item_brand_code':
                              case 'item_brand_name':
                                    $where .= " AND LOWER(ias_item_brand.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_item_brand.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_item_brand.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        *
                  FROM
                        ias_item_brand
                  {$where}
                  ORDER BY ias_item_brand.item_brand_code ASC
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
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_item_brand";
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
                                    $where .= " AND LOWER(ias_item_brand.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_item_brand.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_item_brand.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        ias_item_brand.*
                  FROM
                        ias_item_brand
                  {$where}
                  ORDER BY ias_item_brand.customer_code ASC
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
                              $where .= " AND LOWER(ias_item_brand.{$field}) LIKE '%{$value}%' ";
                              break;

                        case 'status':
                              $where .= " AND ias_item_brand.status = '{$value}' ";
                              break;

                        default:
                              $where .= " AND LOWER(ias_item_brand.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT COUNT(*) AS total
                  FROM ias_item_brand
                  {$where}
            ";

            $count = $this->db->query($sql)->getRowArray();

            return $count['total'] ?? 0;
      }

      public function getProductBrandOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['item_brand_code']] = $row['item_brand_name'];
            }
            return $options;
      }
}