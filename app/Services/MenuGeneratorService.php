<?php

namespace App\Services;

use CodeIgniter\Database\BaseConnection;

class MenuGeneratorService {

    protected $db;

    public function __construct(){
        $this->db = \Config\Database::connect();
    }

    /* ========= Auto Primary Key ========= */
    public function nextMenuId(){
        return $this->db->query("SELECT nextval('digi_menu_digi_menu_id_seq') AS id")->getRow()->id;
    }

    /* ========= Auto Child Code ========= */
    public function nextChild($parentCode)
    {
        $count = $this->db->query("
            SELECT COUNT(*) AS total 
            FROM digi_menu 
            WHERE parent_code = ?
        ", [$parentCode])->getRow()->total;

        return $parentCode . '_' . str_pad($count + 1, 3, '0', STR_PAD_LEFT);
    }

    /* ========= Auto Order ========= */
      public function nextOrder($parentCode)
      {
            // Ambil parent node (ROOT atau child)
            $parent = $this->db->query("
                  SELECT level, order_no 
                  FROM digi_menu 
                  WHERE child_code = ?
            ", [$parentCode])->getRow();

            //debugCode($parent);

            if (!$parent) return 77; // only if benar-benar node tidak ada

            // ambil max order anak
            $max = $this->db->query("
                  SELECT MAX(order_no) AS m
                  FROM digi_menu
                  WHERE parent_code = ?
            ", [$parentCode])->getRow()->m;

            // jika sudah ada anak → lanjutin sequence
            if ($max !== null) {
                  return (int)$max + 1;
            }

            // jika belum ada anak → mulai range berdasarkan level parent
            return match ((int)$parent->level) {
                  1 => ($parent->order_no * 100),     // MASTER → 2 → 200
                  2 => ($parent->order_no * 100),     // USER → 200 → 20000
                  3 => ($parent->order_no * 100),
                  default => ($parent->order_no * 100),
            };
      }
}

