<?php

namespace App\Modules\Inventory\Models;

use App\Modules\BaseModuleModel;

class MeasureUnitModel extends BaseModuleModel
{
      protected $table = 'tax_satuan_ukur';
      protected $allowedFields = []; 
      protected $useSoftDeletes = false;
      protected $useTimestamps = false;
    
      public function __construct() {
		parent::__construct();
	}

      public function getReferenceData($start,$length,$search,$columns)
      {
            // total filtered
            $filtered = $this->allCount($search);

            // total data (tanpa search)
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_meas";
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
                                    $where .= " AND LOWER(ias_meas.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_meas.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_meas.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        ias_meas.*
                  FROM
                        ias_meas
                  {$where}
                  ORDER BY ias_meas.customer_code ASC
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
                              $where .= " AND LOWER(ias_meas.{$field}) LIKE '%{$value}%' ";
                              break;

                        case 'status':
                              $where .= " AND ias_meas.status = '{$value}' ";
                              break;

                        default:
                              $where .= " AND LOWER(ias_meas.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT COUNT(*) AS total
                  FROM ias_meas
                  {$where}
            ";

            $count = $this->db->query($sql)->getRowArray();

            return $count['total'] ?? 0;
      }

      public function getMeasureUnitOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['code_satuan_ukur']] = $row['name_satuan_ukur'] . ' -> Code : ' . $row['code_satuan_ukur'];
            }
            return $options;
      }
}