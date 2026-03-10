<?php

namespace App\Modules\Master\Models;

use App\Modules\BaseModuleModel;

class ProvinceModel extends BaseModuleModel
{
      protected $table = 'ias_provinces';
      protected $useSoftDeletes = false;
      protected $createdField  = 'created_at';
    
      public function __construct() {
		parent::__construct();
	}
}