<?php

namespace App\Modules\Inventory\Models;

use App\Modules\BaseModuleModel;

class MeasureModel extends BaseModuleModel
{
      protected $table = 'ias_meas';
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
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_meas";
            $total = $this->db->query($sqlCountAll)->getRow('total');

            // fetch data
            $results = $this->allByLimit($start, $length, $search);

            $data = [];
            $no = $start + 1;

            foreach ($results as $row) {
                  $data[] = [
                        'DT_RowId' => 'row_'.$row['id'], 
                        $no++,
                        $row['meas_code'],
                        $row['meas_name'],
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
                              case 'meas_code':
                              case 'meas_name':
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
                        ias_meas.id,
                        ias_meas.meas_code,
                        ias_meas.meas_name,
                        ias_meas.status,
                        ias_meas.created_by,
                        ias_meas.created
                  FROM
                        ias_meas
                  {$where}
                  ORDER BY ias_meas.meas_code ASC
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

      public function getMeasureOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['meas_code']] = $row['meas_name'];
            }
            return $options;
      }
}