<?php

namespace App\Modules\Clinic\Models;

use App\Modules\BaseModuleModel;

class ProfileModel extends BaseModuleModel
{
    protected $table = 'digi_clinic_profile';
    protected $primaryKey = 'digi_clinic_profile_id';

    protected $validationRules = [
        'clinic_code' => 'required|min_length[2]',
        'clinic_name' => 'required|min_length[3]',
        'email'       => 'permit_empty|valid_email',
    ];

    /* ================= DATATABLE ================= */

    public function getData($start, $length, $search = [])
    {
        // 1️⃣ ambil data utama dari digi_clinic (BaseClinicModel sudah punya db connection)
        $rows = $this->allByLimit($start, $length, $search);
        $filtered = $this->allCount($search);

        // 2️⃣ ambil tenant_name dari digi_platform
        $tenantIds = array_column($rows, 'digi_tenant_id');

        $tenants = [];
        if ($tenantIds) {
            $tenantRows = $this->db->table('digi_tenant')
                ->select('digi_tenant_id, tenant_name')
                ->whereIn('digi_tenant_id', $tenantIds)
                ->get()
                ->getResultArray();

            foreach ($tenantRows as $t) {
                $tenants[$t['digi_tenant_id']] = $t['tenant_name'];
            }
        }

        // 3️⃣ gabungkan hasil untuk datatable
        $data = [];
        $no = $start + 1;

        foreach ($rows as $r) {
            $data[] = [
                'DT_RowId'    => 'row_' . $r[$this->primaryKey],
                $no++,
                $r['clinic_code'],
                $r['clinic_name'],
                $r['clinic_type'],
                $r['phone'],
                $r['email'],
                $r['is_active'],
                $r['created_at'],
                'tenant_name' => $tenants[$r['digi_tenant_id']] ?? null
            ];
        }

        // 4️⃣ total dari digi_clinic
        $total = $this->db->table($this->table)->countAll();

        return [
            'total'    => $total,
            'filtered' => $filtered,
            'data'     => $data
        ];
    }

    /* ================= QUERY HELPERS ================= */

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
                digi_clinic_profile_id,
                digi_tenant_id,
                clinic_code,
                clinic_name,
                clinic_type,
                phone,
                email,
                is_active,
                created_at
            FROM {$this->table}
            $where
            ORDER BY clinic_name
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
            "SELECT COUNT(*) FROM {$this->table} $where"
        )->getRow('count') ?? 0;
    }
}
