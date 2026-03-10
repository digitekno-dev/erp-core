<?php

if (!function_exists('log_activity')) {
    function log_activity($user_id, $action, $module, $description)
    {
        $db = \Config\Database::connect();
        
        return $db->table('activity_logs')->insert([
            'user_id' => $user_id,
            'action' => $action,
            'module' => $module,
            'description' => $description,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'created_at' => date('Y-m-d H:i:s')
        ]);
    }
}

if (!function_exists('get_audit_trail')) {
    function get_audit_trail($module, $record_id)
    {
        $db = \Config\Database::connect();
        
        return $db->table('audit_trails')
                  ->where('module', $module)
                  ->where('record_id', $record_id)
                  ->orderBy('created_at', 'DESC')
                  ->get()
                  ->getResult();
    }
}