<?php

namespace App\Modules\Master\Models;

use App\Modules\BaseModuleModel;

class ReferenceModel extends BaseModuleModel
{
      protected $table = 'digi_ref_group';
      protected $primaryKey = 'digi_ref_group_id';
      protected $allowedFields = [];
      protected $useSoftDeletes = false;
      protected $useTimestamps = false;
    
      public function __construct() {
		parent::__construct();
	}

      /* ================= DATATABLE ================= */

    public function getData($start, $length, $search)
    {
        $filtered = $this->allCount($search);
        $total = $this->db->query(
            "SELECT COUNT(*) FROM digi_ref_group WHERE 1 = 1"
        )->getRow('count');

        $rows = $this->allByLimit($start, $length, $search);

        $data = [];
        $no = $start + 1;

        foreach ($rows as $r) {
            $data[] = [
                'DT_RowId' => 'row_' . $r['digi_ref_group_id'],
                $no++,
                $r['group_code'],
                $r['group_name'],
            ];
        }

        return [
            'total'    => $total,
            'filtered' => $filtered,
            'data'     => $data
        ];
    }

    protected function allByLimit($start, $length, $search = [])
    {
        $where = " WHERE 1 = 1 ";

        if ($search) {
            $search = $this->collectSearch($search);
            foreach ($search as $f => $v) {
                if ($v === '') continue;
                $where .= " AND LOWER($f) ILIKE '%" . strtolower($v) . "%' ";
            }
        }

        return $this->db->query("
            SELECT 
                digi_ref_group_id,
                group_code,
                group_name
            FROM digi_ref_group
            $where
            ORDER BY digi_ref_group_id ASC
            LIMIT $length OFFSET $start
        ")->getResultArray();
    }

    protected function allCount($search = [])
    {
        $where = " WHERE 1 = 1 ";

        if ($search) {
            $search = $this->collectSearch($search);
            foreach ($search as $f => $v) {
                if ($v === '') continue;
                $where .= " AND LOWER($f) ILIKE '%" . strtolower($v) . "%' ";
            }
        }

        return $this->db->query(
            "SELECT COUNT(*) FROM digi_ref_group $where"
        )->getRow('count') ?? 0;
    }

    public function getRefDataByGroupCode($groupCode)
      {
            $results = $this->db->query("
                  SELECT 
                  digi_ref_data_id,
                  ref_code,
                  ref_label,
                  ref_order
                  FROM digi_ref_data
                  WHERE group_code = ?
                  ORDER BY digi_ref_data_id ASC
            ", [$groupCode])->getResult();
            
            return $results;
      }

      public function saveRefWithData(array $post)
      {
            $this->db->transBegin();

            try {
                  $groupData = [
                        'group_code' => $post['group_code'] ?? null,
                        'group_name'  => $post['group_name']
                  ];

                  if (!empty($post['digi_ref_group_id'])) {
                        $this->update($post['digi_ref_group_id'], $groupData);
                        $groupId = $post['digi_ref_group_id'];
                  } else {
                        $this->insert($groupData);
                        $groupId = $this->getInsertID();
                  }

                  $this->syncGroupDatas(
                        $post['group_code'],
                        $post['refs'] ?? []
                  );

                  $this->db->transCommit();
                  return [
                         'status'=>true,
                        'message'=> $groupId ? 'Data updated successfully' : 'Data inserted successfully'
                  ];

            } catch (\Throwable $e) {
                  $this->db->transRollback();
                  return ['status'=>'error','message'=>$e->getMessage()];
            }
      }

      private function syncGroupDatas(string $groupCode, array $refDatas)
      {
            if (empty($refDatas)) {
                  return;
            }

            $db = $this->db;

            /* =========================
            * 1. Ambil data existing
            * ========================= */
            $existingRows = $db->table('digi_ref_data')
                  ->select('digi_ref_data_id, ref_code')
                  ->where('group_code', $groupCode)
                  ->get()
                  ->getResultArray();

            // map: ref_code => id
            $existingMap = [];
            foreach ($existingRows as $row) {
                  $existingMap[$row['ref_code']] = $row['digi_ref_data_id'];
            }

            /* =========================
            * 2. Track ref_code dari POST
            * ========================= */
            $postedCodes = [];

            foreach ($refDatas as $ref) {

                  if (empty($ref['ref_code'])) {
                        continue;
                  }

                  $postedCodes[] = $ref['ref_code'];

                  $data = [
                        'group_code' => $groupCode,
                        'ref_code'   => $ref['ref_code'],
                        'ref_label'  => $ref['ref_label'] ?? null,
                        'ref_order'  => $ref['ref_order'] ?? 0,
                  ];

                  // UPDATE
                  if (isset($existingMap[$ref['ref_code']])) {

                        $db->table('digi_ref_data')
                        ->where('digi_ref_data_id', $existingMap[$ref['ref_code']])
                        ->update($data);

                  }
                  // INSERT
                  else {

                        $db->table('digi_ref_data')->insert($data);

                  }
            }

            /* =========================
            * 3. DELETE data yang tidak dikirim lagi
            * ========================= */
            if (!empty($postedCodes)) {
                  $db->table('digi_ref_data')
                        ->where('group_code', $groupCode)
                        ->whereNotIn('ref_code', $postedCodes)
                        ->delete();
            }
      }


      public function getReferenceOptions($groupCode)
      {
            $results = $this->where('group_code', $groupCode)->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['ref_code']] = $row['ref_label'];
            }
            return $options;
      }

      public function getReferenceData($start,$length,$search,$columns)
      {
            // total filtered
            $filtered = $this->allCount($search);

            // total data (tanpa search)
            $sqlCountAll = "SELECT COUNT(*) AS total FROM digi_ref_data";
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
                                    $where .= " AND LOWER(digi_ref_data.{$field}) ILIKE '%{$value}%' ";
                                    break;

                              case 'status':
                                    $where .= " AND digi_ref_data.status = '{$value}' ";
                                    break;

                              default:
                                    $where .= " AND LOWER(digi_ref_data.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT
                        digi_ref_data.*
                  FROM
                        digi_ref_data
                  {$where}
                  ORDER BY digi_ref_data.ref_code ASC
                  LIMIT {$length} OFFSET {$start}
            ";

            $results = $this->db->query($sql)->getResultArray();

            return $results;
      }

      public function _allCount($search = [])
      {
            $where = " WHERE 1=1 ";

            if (!empty($search)) {
                  $search = $this->collectSearch($search);

                  foreach ($search as $field => $value) {
                        if ($value === '' || $value === null) continue;

                        $value = strtolower($value);

                        switch ($field) {
                        case 'ref_code':
                        case 'ref_label':
                              $where .= " AND LOWER(digi_ref_data.{$field}) LIKE '%{$value}%' ";
                              break;

                        case 'status':
                              $where .= " AND digi_ref_data.status = '{$value}' ";
                              break;

                        default:
                              $where .= " AND LOWER(digi_ref_data.{$field}) LIKE '%{$value}%' ";
                        }
                  }
            }

            $sql = "
                  SELECT COUNT(*) AS total
                  FROM digi_ref_data
                  {$where}
            ";

            $count = $this->db->query($sql)->getRowArray();

            return $count['total'] ?? 0;
      }
}