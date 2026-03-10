<?php

namespace App\Modules\Master\Models;

use App\Modules\BaseModuleModel;

class LocationModel extends BaseModuleModel
{
      protected $table = 'ias_store';
      protected $allowedFields = ['store_code', 'store_name'];
      protected $useSoftDeletes = false;
      protected $useTimestamps = false;
    
      public function __construct() {
		parent::__construct();
	}

      public function getStoreOptions()
      {
            $results = $this->findAll();
            $options = [];
            foreach ($results as $row) {
                  $options[$row['store_code']] = $row['store_name'];
            }
            return $options;
      }
}