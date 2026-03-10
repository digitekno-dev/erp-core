<?php

namespace App\Modules\Master\Models;

use App\Modules\BaseModuleModel;

class UserModel extends BaseModuleModel
{
    protected $table = 'digi_user';
    protected $primaryKey = 'digi_user_id';

    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [];

    protected $validationRules = [
        'username'=>'required|min_length[3]',
        'password'=>'permit_empty|min_length[5]',
    ];

    /* ================= DATATABLE ================= */

    public function getData($start,$length,$search){
        $filtered=$this->allCount($search);
        $total=$this->db->query("SELECT COUNT(*) FROM digi_user WHERE deleted_at IS NULL")->getRow('count');
        $rows=$this->allByLimit($start,$length,$search);

        $data=[]; $no=$start+1;
        foreach($rows as $r){
            $data[]=[
                'DT_RowId'=>'row_'.$r['digi_user_id'],
                $no++,
                $r['user_code'],
                $r['username'],
                $r['fullname'],
                $r['phone'],
                $r['status'],
                $r['created_at']
            ];
        }

        return ['total'=>$total,'filtered'=>$filtered,'data'=>$data];
    }

    public function allByLimit($start,$length,$search=[]){
        $where=" WHERE deleted_at IS NULL ";
        if($search){
            $search=$this->collectSearch($search);
            foreach($search as $f=>$v){
                if($v==='') continue;
                $where.=" AND LOWER($f) ILIKE '%".strtolower($v)."%' ";
            }
        }

        return $this->db->query("
            SELECT digi_user_id,user_code,username,fullname,phone,status,created_at
            FROM digi_user
            $where
            ORDER BY username
            LIMIT $length OFFSET $start
        ")->getResultArray();
    }

    public function allCount($search=[]){
        $where=" WHERE deleted_at IS NULL ";
        if($search){
            $search=$this->collectSearch($search);
            foreach($search as $f=>$v){
                if($v==='') continue;
                $where.=" AND LOWER($f) ILIKE '%".strtolower($v)."%' ";
            }
        }

        return $this->db->query("SELECT COUNT(*) FROM digi_user $where")->getRow('count') ?? 0;
    }

    /* ================= ROLE KERNEL ================= */

    public function __getUserRoles($userId){
        return $this->db->query("
            SELECT r.role_code, r.role_name, ur.role_default
            FROM digi_user_role ur
            JOIN digi_role r ON r.role_code = ur.role_code
            WHERE ur.digi_user_id=?
        ",[$userId])->getResultArray();
    }

    public function setDefaultRole($userId,$roleCode){
        $this->db->query("UPDATE digi_user_role SET role_default=0 WHERE digi_user_id=?",[$userId]);
        $this->db->query("UPDATE digi_user_role SET role_default=1 WHERE digi_user_id=? AND role_code=?",[$userId,$roleCode]);
    }

      /* ================= USER + ROLE ================= */

      public function saveUserWithRoles(array $post)
      {
            $this->db->transBegin();

            try {
                  $userData = [
                        'user_code' => $post['user_code'] ?? null,
                        'username'  => $post['username'],
                        'fullname'  => $post['fullname'] ?? null,
                        'phone'     => $post['phone'] ?? null,
                        'status'    => $post['status'] ?? 'ACTIVE',
                  ];

                  if (!empty($post['password'])) {
                  $userData['password'] = password_hash($post['password'], PASSWORD_BCRYPT);
                  }

                  if (!empty($post['digi_user_id'])) {
                  $this->update($post['digi_user_id'], $userData);
                        $userId = $post['digi_user_id'];
                  } else {
                  $this->insert($userData);
                        $userId = $this->getInsertID();
                  }

                  $this->syncUserRoles(
                        $userId,
                        $post['roles'] ?? [],
                        $post['default_role'] ?? null
                  );

                  $this->db->transCommit();
                  return [
                         'status'=>true,
                        'id' => $userId,
                        'message'=> $userId ? 'Data updated successfully' : 'Data inserted successfully'
                  ];

            } catch (\Throwable $e) {
                  $this->db->transRollback();
                  return ['status'=>'error','message'=>$e->getMessage()];
            }
      }

      private function syncUserRoles($userId, array $roles, $defaultRole)
      {
            // clear existing
            $this->db->query(
                  "DELETE FROM digi_user_role WHERE digi_user_id=?",
                  [$userId]
            );

            foreach ($roles as $roleCode) {
                  $this->db->query("
                  INSERT INTO digi_user_role
                  (digi_user_id, role_code, role_default)
                  VALUES (?,?,?)
                  ",[
                  $userId,
                  $roleCode,
                  ($roleCode === $defaultRole ? 1 : 0)
                  ]);
            }
      }

      public function getUserRoles($userId)
      {
            return $this->db->query("
                  SELECT role_code, role_default
                  FROM digi_user_role
                  WHERE digi_user_id=?
            ",[$userId])->getResultArray();
      }
}
