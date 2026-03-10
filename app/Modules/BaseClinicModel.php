<?php

namespace App\Modules;

use CodeIgniter\Model;

class BaseClinicModel extends Model
{
    /**
     * DB utama untuk klinik
     */
    protected $DBGroup = 'clinics';
    protected $db;

    /**
     * DB reference untuk data dari digi_platform
     */
    protected $refsDB;
    
    protected $useSoftDeletes = true;
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    public function __construct()
    {
        parent::__construct();

        // DB utama digi_clinic
        $this->db = \Config\Database::connect($this->DBGroup);

        // DB reference digi_platform
        $this->refsDB = \Config\Database::connect('default');
    }

      protected array $dbFieldsCache = [];

      protected function getDbFields(): array
      {
            if (isset($this->dbFieldsCache[$this->table])) {
                  return $this->dbFieldsCache[$this->table];
            }

            $fields = $this->db->getFieldNames($this->table);
            return $this->dbFieldsCache[$this->table] = $fields;
      }

    /* ================= Helper CRUD ================= */

    /**
     * Ambil semua data dengan limit dan search
     * Bisa otomatis join reference table
     */
    public function getAllWithReference(array $options = [])
    {
        $table = $options['table'] ?? $this->table;
        $limit = $options['limit'] ?? 50;
        $offset = $options['offset'] ?? 0;
        $search = $options['search'] ?? [];
        $refJoin = $options['refJoin'] ?? null; // array: ['ref_table'=>'digi_tenant','local_key'=>'digi_tenant_id','ref_key'=>'digi_tenant_id','select'=>'tenant_name']

        $where = " WHERE deleted_at IS NULL ";
        foreach ($search as $f => $v) {
            if ($v === '') continue;
            $where .= " AND LOWER($f) ILIKE '%" . strtolower($v) . "%' ";
        }

        // 1️⃣ ambil data utama dari digi_clinic
        $mainRows = $this->db->query("
            SELECT *
            FROM {$table}
            $where
            ORDER BY created_at DESC
            LIMIT {$limit} OFFSET {$offset}
        ")->getResultArray();

        // 2️⃣ join reference jika ada
        if ($refJoin && !empty($mainRows)) {
            $refIds = array_column($mainRows, $refJoin['local_key']);
            $refRows = $this->refsDB->table($refJoin['ref_table'])
                ->select($refJoin['ref_key'] . ',' . $refJoin['select'])
                ->whereIn($refJoin['ref_key'], $refIds)
                ->get()
                ->getResultArray();

            $refMap = [];
            foreach ($refRows as $r) {
                $refMap[$r[$refJoin['ref_key']]] = $r[$refJoin['select']];
            }

            foreach ($mainRows as &$row) {
                $row[$refJoin['select']] = $refMap[$row[$refJoin['local_key']]] ?? null;
            }
        }

        return $mainRows;
    }

    /**
     * Ambil count dengan search
     */
    public function getCount(array $options = [])
    {
        $table = $options['table'] ?? $this->table;
        $search = $options['search'] ?? [];
        $where = " WHERE deleted_at IS NULL ";
        foreach ($search as $f => $v) {
            if ($v === '') continue;
            $where .= " AND LOWER($f) ILIKE '%" . strtolower($v) . "%' ";
        }

        return $this->db->query("SELECT COUNT(*) as cnt FROM {$table} $where")->getRow('cnt') ?? 0;
    }

    /* ================= Helper Insert / Update / Delete ================= */

    public function insertClinic(array $data)
    {
        return $this->db->table($this->table)->insert($data);
    }

    public function updateClinic($id, array $data)
    {
        return $this->db->table($this->table)->where($this->primaryKey, $id)->update($data);
    }

    public function deleteClinic($id)
    {
        if ($this->useSoftDeletes) {
            return $this->db->table($this->table)->where($this->primaryKey, $id)->update([$this->deletedField => date('Y-m-d H:i:s')]);
        }
        return $this->db->table($this->table)->where($this->primaryKey, $id)->delete();
    }

    // BaseClinicModel
      public function saveFromRequest(array $data = null)
      {
            $request = service('request');
            $data = $request->getPost();
            $mode = $data['mode'];
            $id = ($data['mode'] ?? '') === 'edit' ? ($data[$this->primaryKey] ?? null) : null;

            // allow only allowedFields
            $fields = $this->getDbFields();
            $data = array_intersect_key($data, array_flip($fields));

            // normalize empty string to NULL
            foreach ($data as $key => $value) {
                  if ($value === '') {
                        $data[$key] = null;
                  }
            }

            if($mode == 'new'){
                  unset($data[$this->primaryKey]);
            }
            //debugCode($data);

            if (empty($data)) {
                  return ['status'=>false,'error'=>'No valid data submitted'];
            }

            // validation layer
            if (!$this->validate($data)) {
                  return ['status'=>false,'error'=>$this->errors()];
            }

            if ($id) {
                  if(in_array('updated_user_id', $fields)){
                        $data['updated_at'] = date('Y-m-d H:i:s');
                        $data['updated_user_id'] = session('id');
                  }
                  $this->updateClinic($id, $data);
                  return ['status'=>true, 'id'=>$id, 'message'=>'Updated successfully'];
            } else {
                   if(in_array('created_user_id', $fields)){
                        $data['created_at'] = date('Y-m-d H:i:s');
                        $data['created_user_id'] = session('id');
                   }
                  $this->insertClinic($data);
                  return ['status'=>true, 'id'=>$this->db->insertID(), 'message'=>'Inserted successfully'];
            }
      }

      public function deleteFromRequest($id = null)
      {
            $request = service('request');
            $id = $id ?? $request->getPost($this->primaryKey);
            if (!$id) return ['success'=>false,'message'=>'ID not provided'];

            $this->deleteClinic($id);
            return ['success'=>true,'id'=>$id,'message'=>'Deleted successfully'];
      }
}
