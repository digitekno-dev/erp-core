<?php

namespace App\Modules\Master\Models;

use App\Modules\BaseModuleModel;

class TenantModel extends BaseModuleModel
{
    protected $table = 'digi_tenant';
    protected $primaryKey = 'digi_tenant_id';

    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [];

    protected $validationRules = [
        'tenant_code' => 'required|min_length[2]',
        'tenant_name' => 'required|min_length[3]',
        'email'       => 'permit_empty|valid_email',
    ];

    /* ================= DATATABLE ================= */

    public function getData($start, $length, $search)
    {
        $filtered = $this->allCount($search);
        $total = $this->db->query(
            "SELECT COUNT(*) FROM digi_tenant WHERE deleted_at IS NULL"
        )->getRow('count');

        $rows = $this->allByLimit($start, $length, $search);

        $data = [];
        $no = $start + 1;

        foreach ($rows as $r) {
            $data[] = [
                'DT_RowId' => 'row_' . $r['digi_tenant_id'],
                $no++,
                $r['tenant_code'],
                $r['tenant_name'],
                $r['tenant_type'],
                $r['phone'],
                $r['email'],
                $r['status'],
                $r['created_at']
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
        $where = " WHERE deleted_at IS NULL ";

        if ($search) {
            $search = $this->collectSearch($search);
            foreach ($search as $f => $v) {
                if ($v === '') continue;
                $where .= " AND LOWER($f) ILIKE '%" . strtolower($v) . "%' ";
            }
        }

        return $this->db->query("
            SELECT 
                digi_tenant_id,
                tenant_code,
                tenant_name,
                tenant_type,
                phone,
                email,
                status,
                created_at
            FROM digi_tenant
            $where
            ORDER BY tenant_name
            LIMIT $length OFFSET $start
        ")->getResultArray();
    }

    protected function allCount($search = [])
    {
        $where = " WHERE deleted_at IS NULL ";

        if ($search) {
            $search = $this->collectSearch($search);
            foreach ($search as $f => $v) {
                if ($v === '') continue;
                $where .= " AND LOWER($f) ILIKE '%" . strtolower($v) . "%' ";
            }
        }

        return $this->db->query(
            "SELECT COUNT(*) FROM digi_tenant $where"
        )->getRow('count') ?? 0;
    }
}