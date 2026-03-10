<?php

namespace App\Modules\Master\Models;

use App\Modules\BaseModuleModel;

class RoleModel extends BaseModuleModel
{
    protected $table = 'digi_role';
    protected $primaryKey = 'digi_role_id';

    protected $useSoftDeletes = true;
    protected $deletedField  = 'deleted_at';

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $allowedFields = [];

    protected $validationRules = [
        'role_code' => 'required',
        'role_name' => 'required|min_length[3]',
    ];

    /* ================== DATATABLE ================== */

    public function getData($start, $length, $search)
    {
        $filtered = $this->allCount($search);
        $total = $this->db->query("SELECT COUNT(*) FROM digi_role WHERE deleted_at IS NULL")->getRow('count');

        $rows = $this->allByLimit($start, $length, $search);

        $data=[]; $no=$start+1;
        foreach($rows as $r){
            $data[]=[
                'DT_RowId'=>'row_'.$r['digi_role_id'],
                $no++,
                $r['role_code'],
                $r['role_name'],
                $r['role_desc'],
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
            SELECT digi_role_id,role_code,role_name,role_desc,created_at
            FROM digi_role
            $where
            ORDER BY role_code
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

        return $this->db->query("SELECT COUNT(*) FROM digi_role $where")->getRow('count') ?? 0;
    }

    /* ================= OPTIONS ================= */

    public function getRoleOptions(){
        $rows=$this->where('deleted_at',null)->findAll();
        $opt=[];
        foreach($rows as $r){
            $opt[$r['role_code']]=$r['role_name'];
        }
        return $opt;
    }

      /* ================= PERMISSION ENGINE ================= */

      public function __buildPermissionTree($group, $roleCode)
      {
            //$group = strtoupper($group);
            $nodes = $this->db->query("
            SELECT 
                  m.digi_menu_id AS id,
                  m.parent_code,
                  m.child_code,
                  m.label,
                  m.level,
                  rm.privilege_mask
            FROM digi_menu m
            LEFT JOIN digi_role_menu rm 
                  ON rm.digi_menu_id = m.digi_menu_id 
                  AND rm.role_code = ?
            WHERE m.module_group = ?
                  AND m.is_active = 'Y'
            ORDER BY m.order_no
            ", [$roleCode, $group])->getResultArray();

            $byParent=[]; $hasChild=[];
            foreach($nodes as $n){
                  $byParent[$n['parent_code']][]=$n;
                  if($n['child_code']) $hasChild[$n['child_code']]=true;
            }

            $walk = function($parent) use (&$walk, $byParent){
                  $out = [];

                  foreach ($byParent[$parent] ?? [] as $n) {

                        $kids = $walk($n['child_code']);

                        // LEVEL 1 / 2 PARENT WITH CHILD
                        if ($kids) {
                              $out[] = [
                              'type' => 'group',
                              'text' => $n['label']
                              ];
                              $out = array_merge($out, $kids);
                        }
                        // LEVEL 2 LEAF (PAGE)
                        else {
                              $n['privillages'] = $n['privilege_mask'] ?? '';
                              $out[] = $n;
                        }
                  }
                  return $out;
            };

            $tree=[];
            foreach ($nodes as $n) {
                  if ($n['level'] == 1) {
                        $kids = $walk($n['child_code']);

                        if ($kids) {
                              // parent with children
                              $tree[] = [
                              'type' => 'group',
                              'text' => $n['label']
                              ];
                              $tree = array_merge($tree, $kids);
                        } else {
                              // ROOT LEAF (Dashboard, Security, etc)
                              $n['privillages'] = $n['privilege_mask'] ?? '';
                              $tree[] = $n;
                        }
                  }
            }

            return $tree;
      }

      public function buildPermissionTree($group, $roleCode)
      {
            
            $nodes = $this->db->query("
                  SELECT 
                        m.digi_menu_id AS id,
                        m.parent_code,
                        m.child_code,
                        m.label,
                        m.level,
                        rm.privilege_mask
                  FROM digi_menu m
                  LEFT JOIN digi_role_menu rm 
                        ON rm.digi_menu_id = m.digi_menu_id 
                        AND rm.role_code = ?
                  WHERE m.module_group = ?
                  AND m.is_active = 'Y'
                  ORDER BY m.order_no
            ", [$roleCode, $group])->getResultArray();

            $byParent = [];
            foreach ($nodes as $n) {
                  $byParent[$n['parent_code']][] = $n;
            }

            $walk = function ($parent) use (&$walk, $byParent) {
                  $out = [];
                  foreach ($byParent[$parent] ?? [] as $n) {
                        $kids = $walk($n['child_code']);

                        if ($kids) {
                        $out[] = [
                              'type' => 'group',
                              'text' => $n['label']
                        ];
                        $out = array_merge($out, $kids);
                        } else {
                        $n['privillages'] = $n['privilege_mask'] ?? '';
                        $out[] = $n;
                        }
                  }
                  return $out;
            };

            // ROOT = parent_code IS NULL
            return $walk(null);
      }


      public function applyPermission($roleCode, $payload)
      {
            // reset dulu
            $this->db->query(
                  "DELETE FROM digi_role_menu WHERE role_code=?",
                  [$roleCode]
            );

            $menus = []; // [menu_id => privilege]

            // payload format: mid-show-mask.mid-show-mask
            foreach (explode('.', $payload) as $chunk) {

                  if (!$chunk) continue;

                  [$menuId, $show, $mask] = array_pad(explode('-', $chunk, 3), 3, '');

                  if (!$menuId || !$mask) continue;

                  // simpan leaf
                  $menus[$menuId] = $mask;

                  // ambil parent chain
                  $parents = $this->_getMenuParents($menuId);
                  foreach ($parents as $pid) {
                        // parent cukup READ
                        if (!isset($menus[$pid])) {
                        $menus[$pid] = 'R';
                        }
                  }
            }

            // insert final (no duplicate)
            foreach ($menus as $menuId => $mask) {
                  $this->db->query(
                        "INSERT INTO digi_role_menu (digi_menu_id, role_code, privilege_mask)
                        VALUES (?,?,?)",
                        [$menuId, $roleCode, $mask]
                  );
            }
      }

      public function getGeneralPerm($roleCode){
            return $this->where('role_code',$roleCode)->first();
      }

      public function saveGeneralPerm($roleCode,$data){
            $row = $this->where('role_code',$roleCode)->first();
            return $this->update($row['digi_role_id'],$data);
      }     

      public function getAllRoles()
      {
            return $this->db->query("
                  SELECT 
                        role_code,
                        role_name
                  FROM digi_role
                  ORDER BY role_name
            ")->getResultArray();
      }

      protected function _getMenuParents($menuId)
      {
      $parents = [];

      while ($menuId) {
            $row = $this->db->query(
                  "SELECT parent_code FROM digi_menu WHERE digi_menu_id = ?",
                  [$menuId]
            )->getRowArray();

            if (!$row || empty($row['parent_code'])) break;

            $parent = $this->db->query(
                  "SELECT digi_menu_id FROM digi_menu WHERE child_code = ?",
                  [$row['parent_code']]
            )->getRowArray();

            if (!$parent) break;

            $menuId = $parent['digi_menu_id'];
            $parents[] = $menuId;
      }

      return $parents;
      }
}
