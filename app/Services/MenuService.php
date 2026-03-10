<?php

namespace App\Services;

class MenuService
{
    protected $db;
    protected $session;

    public function __construct()
    {
        $this->db = \Config\Database::connect(); // digi_platform
        $this->session = session();
    }

    public function getUserMenu()
    {
        $roleCode = $this->session->get('role_code');

        $mainMenus = $this->db->query("
            SELECT 
                a.order_no,
                a.label,
                a.controller,
                a.parent_code,
                a.child_code,
                a.level,
                a.icon,
                b.privilege_mask
            FROM digi_menu a
            JOIN digi_role_menu b 
              ON a.digi_menu_id = b.digi_menu_id
            WHERE a.level = 1
              AND a.is_active = 'Y'
              AND b.role_code = ?
              AND b.privilege_mask IS NOT NULL
            ORDER BY a.order_no
        ", [$roleCode])->getResult();

        $menuStructure = [];

        foreach ($mainMenus as $menu) {

            $modules_url = str_replace(' ', '-', strtolower($menu->label));

            $menuItem = [
                'privillages' => $menu->privilege_mask,
                'nama'        => $menu->label,
                'icon'        => $menu->icon,
                'active'      => 0
            ];

            $childs = $this->getSubMenu($menu->child_code, $roleCode, $menu->level, $modules_url);

            if (count($childs) > 0) {
                $menuItem['submenu'] = $childs;
                foreach ($childs as $child) {
                    if (strlen($child['privillages']) > 0) {
                        $menuItem['active'] = 1;
                    }
                }
            } else {
                // menu tanpa anak langsung aktif
                $menuItem['active'] = strlen($menu->privilege_mask) > 0 ? 1 : 0;
                $menuItem['url'] = $modules_url . '/' . str_replace('_', '-', strtolower(str_replace('ctrl_', '', $menu->controller)));
            }

            $menuStructure[] = $menuItem;
        }

        return $menuStructure;
    }

    protected function getSubMenu($parentCode, $roleCode, $level, $modulesUrl)
    {
        $level++;

        $subMenus = $this->db->query("
            SELECT 
                a.order_no,
                a.label,
                a.controller,
                a.parent_code,
                a.child_code,
                a.level,
                b.privilege_mask
            FROM digi_menu a
            JOIN digi_role_menu b 
              ON a.digi_menu_id = b.digi_menu_id
            WHERE a.level = ?
              AND a.parent_code = ?
              AND a.is_active = 'Y'
              AND b.role_code = ?
              AND b.privilege_mask IS NOT NULL
            ORDER BY a.order_no
        ", [$level, $parentCode, $roleCode])->getResult();

        $subMenuStructure = [];

        foreach ($subMenus as $menu) {

            $subMenuItem = [
                'privillages' => $menu->privilege_mask,
                'nama'        => $menu->label,
                'level'       => $menu->level,
                'active'      => strlen($menu->privilege_mask) > 0 ? 1 : 0
            ];

            $childs = $this->getSubMenu($menu->child_code, $roleCode, $level, $modulesUrl);

            if (count($childs) > 0) {
                $subMenuItem['submenu'] = $childs;
                foreach ($childs as $child) {
                    if (strlen($child['privillages']) > 0) {
                        $subMenuItem['active'] = 1;
                    }
                }
            } else {
                $subMenuItem['url'] = $modulesUrl . '/' . str_replace('_', '/', strtolower(str_replace('ctrl_', '', $menu->controller)));
            }

            $subMenuStructure[] = $subMenuItem;
        }

        return $subMenuStructure;
    }
}
