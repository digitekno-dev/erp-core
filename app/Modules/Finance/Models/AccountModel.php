<?php

namespace App\Modules\Finance\Models;

use App\Modules\BaseModuleModel;

class AccountModel extends BaseModuleModel
{
      protected $table = 'ias_account';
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
            $sqlCountAll = "SELECT COUNT(*) AS total FROM ias_account";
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
                              case 'account_code':
                              case 'account_name':
                                    $where .= " AND LOWER(ias_account.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_account.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_account.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        ias_account.*
                  FROM
                        ias_account
                  {$where}
                  ORDER BY ias_account.account_code ASC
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
                              case 'account_code':
                              case 'account_name':
                                    $where .= " AND LOWER(ias_account.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND ias_account.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(ias_account.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT COUNT(*) AS total
                  FROM ias_account
                  {$where}
            ";

            $count = $this->db->query($sql)->getRowArray();

            return $count['total'] ?? 0;
      }

      public function getAccountOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['account_code']] = $row['account_name'];
            }
            return $options;
      }
}