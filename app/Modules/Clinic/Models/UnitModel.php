<?php

namespace App\Modules\Clinic\Models;

use App\Modules\BaseModuleModel;

class UnitModel extends BaseModuleModel
{
    protected $table = 'digi_clinic_unit';
    protected $primaryKey = 'digi_clinic_unit_id';

    protected $validationRules = [
        'unit_code' => 'required|min_length[2]',
        'unit_name' => 'required|min_length[3]',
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
                $r['unit_code'],
                $r['unit_name'],
                get_user_fullname($r['created_user_id']),
                $r['created_at'],
                ($r['is_active'] == 'Y') ? 'Active' : 'In Active'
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
                digi_clinic_unit_id,
                digi_tenant_id,
                digi_clinic_profile_id,
                unit_code,
                unit_name,
                unit_type,
                is_active,
                created_user_id,
                created_at
            FROM {$this->table}
            $where
            ORDER BY unit_name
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
