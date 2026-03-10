<?php

namespace App\Modules\Utility\Models;

use App\Modules\BaseModuleModel;

class MenuModel extends BaseModuleModel
{
    protected $table = 'digi_menu';
    protected $primaryKey = 'digi_menu_id';
    protected $allowedFields = [];
    protected $useSoftDeletes = false;
    protected $useTimestamps = false;

    /* ======================================================
        MAIN GRID
    ====================================================== */

    public function getData($start, $length, $search)
    {
        $filtered = $this->allCount($search);
        $total = $this->db->query("SELECT COUNT(*) AS total FROM digi_menu")->getRow('total');
        $results = $this->allByLimit($start, $length, $search);

        $data = [];
        $no = $start + 1;

        foreach ($results as $r) {
            $data[] = [
                'DT_RowId' => 'row_'.$r['digi_menu_id'],
                $no++,
                $r['order_no'],
                $r['level'],
                $r['parent_code'],
                $r['child_code'],
                $r['label'],
                $r['controller'],
                $r['icon'],
                $r['is_active']
            ];
        }

        return [
            'total'=>$total,
            'filtered'=>$filtered,
            'data'=>$data
        ];
    }

    protected function allByLimit($start,$length,$search=[])
    {
        $where="WHERE 1=1";

        foreach($this->collectSearch($search) as $f=>$v){
            if(!$v) continue;
            $v=strtolower($v);
            if($f=='label')      $where.=" AND LOWER(label) ILIKE '%$v%'";
            if($f=='controller') $where.=" AND LOWER(controller) ILIKE '%$v%'";
        }

        return $this->db->query("
            SELECT * FROM digi_menu
            $where
            ORDER BY order_no ASC
            LIMIT $length OFFSET $start
        ")->getResultArray();
    }

    protected function allCount($search=[])
    {
        $where="WHERE 1=1";

        foreach($this->collectSearch($search) as $f=>$v){
            if(!$v) continue;
            $v=strtolower($v);
            if($f=='label')      $where.=" AND LOWER(label) ILIKE '%$v%'";
            if($f=='controller') $where.=" AND LOWER(controller) ILIKE '%$v%'";
        }

        return $this->db->query("SELECT COUNT(*) total FROM digi_menu $where")->getRow('total');
    }

    /* ======================================================
        TREE REFERENCE
    ====================================================== */

    public function getReferenceTreeData($start,$length,$search,$columns)
    {
        $keyword = $search['value'] ?? '';

        $rows = $this->db->query("
            SELECT 
                  digi_menu_id,label,parent_code,child_code,module_group,order_no
            FROM digi_menu
            WHERE is_active='Y'
            AND label ILIKE '%$keyword%'
            ORDER BY parent_code,order_no
        ")->getResultArray();

        $byParent=[];
        foreach($rows as $r) $byParent[$r['parent_code']][]=$r;

        $flat=[]; $no=1;
        $walk=function($p,$path='') use (&$walk,&$byParent,&$flat,&$no){
            foreach($byParent[$p]??[] as $r){
                $curr=$path?$path.' > '.$r['label']:$r['label'];
                $flat[]=['no'=>$no++,'path'=>$curr,'module_group' => $r['module_group'],'child_code'=>$r['child_code']];
                $walk($r['child_code'],$curr);
            }
        };
        $walk('');

        return [
            'total'=>count($flat),
            'filtered'=>count($flat),
            'data'=>array_slice($flat,$start,$length)
        ];
    }
}
