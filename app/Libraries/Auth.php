<?php

namespace App\Libraries;

class Auth
{
    private $session;
    private static $publicRoutes = [
        'auth/*',          // All auth routes (login, logout, etc.)
        'public/*',        // Any public pages
        'assets/*',        // Static assets
        'favicon.ico',     // Favicon
    ];

    public function __construct()
    {
        $this->session = session();
    }

    public static function isPublicRoute($uri)
    {
        $uri = trim($uri, '/ ');
        
        foreach (self::$publicRoutes as $route) {
            $pattern = str_replace('*', '.*', $route);
            if (preg_match('#^' . $pattern . '$#', $uri)) {
                return true;
            }
        }
        
        return false;
    }

    public static function addPublicRoute($route)
    {
        if (!in_array($route, self::$publicRoutes)) {
            self::$publicRoutes[] = $route;
        }
    }

    public function check()
    {
        return (bool) $this->session->get('logged_in');
    }

    public function user()
    {
        return $this->session->get('user');
    }
}