<?php

namespace App\Modules\Auth\Models;

use App\Modules\BaseModuleModel;
use App\Libraries\CustomEncryption;

class AuthModel extends BaseModuleModel
{
        protected $table = 'digi_user';
      protected $primaryKey = 'digi_user_id';
        protected $allowedFields = ['username', 'password'];
    
        public function __construct() {
		parent::__construct();
                $this->encrypter = service('encrypter');
                $this->cus_encryption = new CustomEncryption();
                //$this->db = \Config\Database::connect('clinics');
	}
        // Add model-specific methods here

      public function getLoginData($username, $password)
      {
            $query = $this->db->query("
                  SELECT 
                        u.digi_user_id,
                        u.digi_tenant_id,
                        u.username,
                        u.fullname,
                        u.password,
                        ur.role_code
                  FROM digi_user u
                  JOIN digi_user_role ur 
                        ON ur.digi_user_id = u.digi_user_id
                  AND ur.role_default = 1
                  WHERE u.username = ?
                  AND u.status = 'ACTIVE'
                  LIMIT 1
            ", [$username]);

            if ($query->getNumRows() === 0) {
                  return 'User is not exist';
            }

            $row = $query->getRowArray();
            $exPass = $this->encrypter->decrypt(hex2bin($row['password']));

            if ($exPass !== $password) {
                  return 'Incorrect Password';
            }

            //check ke module clinic untuk dapat digi_clinic_profile_id;
            $row['digi_clinic_profile_id'] = $this->db->query("
                  SELECT COALESCE(
                        (
                              SELECT digi_clinic_profile_id
                              FROM digi_clinic_profile_user
                              WHERE digi_user_id = ?
                              AND status = 'ACTIVE'
                              LIMIT 1
                        ),
                        0
                  ) AS digi_clinic_profile_id
            ", [$row['digi_user_id']])->getRow()->digi_clinic_profile_id;

            return [$row]; // tetap return array supaya kompatibel engine lama
      }


      public function getPrivsByJobs($roleCode)
      {
      return $this->db->query("
            SELECT 
                  m.controller,
                  mr.privilege_mask
            FROM digi_role_menu mr
            JOIN digi_menu m 
            ON mr.digi_menu_id = m.digi_menu_id
            WHERE mr.role_code = ?
      ", [$roleCode])->getResultArray();
      }

}