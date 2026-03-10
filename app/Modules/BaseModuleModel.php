<?php

namespace App\Modules;

use CodeIgniter\Model;

class BaseModuleModel extends Model
{
    protected $DBGroup          = 'default';
    protected $returnType       = 'array';
    protected $useSoftDeletes   = true;
    protected $protectFields    = false;
    
    // Common timestamp fields
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';
    
    // Common validation rules
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    
    /**
     * Common method to handle soft deletes
     */
    public function softDelete($id)
    {
        return $this->update($id, [
            $this->deletedField => date('Y-m-d H:i:s')
        ]);
    }

      protected array $dbFieldsCache = [];

      protected function getDbFields(): array
      {
            if (isset($this->dbFieldsCache[$this->table])) {
                  return $this->dbFieldsCache[$this->table];
            }

            $fields = $this->db->getFieldNames($this->table);
            return $this->dbFieldsCache[$this->table] = $fields;
      }

    
    /**
     * Common method to restore soft deleted records
     */
    public function restore($id)
    {
        return $this->update($id, [
            $this->deletedField => null
        ]);
    }
    
    /**
     * Common method to get active records
     */
    public function getActive()
    {
        return $this->where($this->deletedField, null)
                    ->findAll();
    }

      /**
       * Common method to collect search parameters
       */
      public function collectSearch(array $search)
      {
            $returnSearch = [];

            foreach ($search as $item) {
                  $field = $item['field'] ?? null;
                  $value = $item['value'] ?? null;

                  if ($field) {
                        $returnSearch[$field] = $value;
                  }
            }

            return $returnSearch;
      }

      /**
       * AUTO CRUD save (insert / update) from ajax request
       */
      public function saveFromRequest()
      {
            $this->db->transBegin();
            try {
                  $request = service('request');
                  $data = $request->getPost();
                  $mode = $data['mode'];
                  $id = ($data['mode'] ?? '') === 'edit' ? ($data[$this->primaryKey] ?? null) : null;

                  // allow only allowedFields
                  $fields = $this->getDbFields();
                  $data = array_intersect_key($data, array_flip($fields));

                  // normalize empty string to NULL
                  foreach ($data as $key => $value) {
                        if ($value === '') {
                              $data[$key] = null;
                        }
                  }
            
                  if($mode == 'edit'){
                        if(in_array('password', $fields)){
                              if(empty($data['password'])){
                                    unset($data['password']);
                              }
                        }
                  }

                  if($mode == 'new'){
                        unset($data[$this->primaryKey]);
                  }
                  

                  if (empty($data)) {
                        return ['status'=>false,'error'=>'No valid data submitted'];
                  }

                  // validation layer
                  if (!$this->validate($data)) {
                        return ['status'=>false,'error'=>$this->errors()];
                  }

                  // auto update or insert
                  if ($id) {
                        $this->update($id, $data);
                  } else {
                        //debugCode($data);
                        $this->insert($data);
                        $id = $this->getInsertID();
                  }

                  $this->db->transCommit();

                  return [
                        'status'=>true,
                        'id' => $id,
                        'message'=>$id ? 'Data updated successfully' : 'Data inserted successfully'
                  ];
            } catch (\Throwable $e) {
                  $this->db->transRollback();
                  return ['status'=>false, 'message'=>$e->getMessage()];
            }
      }

      /**
       * Generic delete handler (soft delete aware)
       */
      public function deleteFromRequest()
      {
            $request = service('request');
            $id = $request->getPost($this->primaryKey);

            if (!$id) {
                  return ['status'=>false,'error'=>'No ID specified'];
            }

            // Soft delete ON
            if ($this->useSoftDeletes) {
                  $this->softDelete($id);
            } else {
                  $this->delete($id);
            }

            return ['status'=>true];
      }


}