<?php

namespace Config;

use CodeIgniter\Database\Config;

class Database extends Config
{
    public string $filesPath = APPPATH . 'Database' . DIRECTORY_SEPARATOR;
    public string $defaultGroup = 'default';

    // WAJIB ada default array supaya CI4 BaseConfig tidak set null
    public array $default = [];
    //public array $clinics = [];
    public array $tests = [];

    public function __construct()
    {
        parent::__construct();

        $this->default = [
            'DSN'      => '',
            'hostname' => env('DIGI_HOST'),
            'username' => env('DIGI_USER'),
            'password' => env('DIGI_PASS'),
            'database' => env('DIGI_DB'),
            'schema'   => null,
            'DBDriver' => 'Postgre',
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => true,
            'charset'  => 'utf8',
            'swapPre'  => '',
            'port'     => env('DIGI_PORT'),
        ];

        // DIGI CLINICS
        /*$this->clinics = [
            'DSN'      => '',
            'hostname' => env('DIGI_CLINIC_HOST'),
            'username' => env('DIGI_CLINIC_USER'),
            'password' => env('DIGI_CLINIC_PASS'),
            'database' => env('DIGI_CLINIC_DB'),
            'schema'   => 'public',
            'DBDriver' => 'Postgre',
            'DBPrefix' => '',
            'pConnect' => false,
            'DBDebug'  => true,
            'charset'  => 'utf8',
            'swapPre'  => '',
            'port'     => env('DIGI_CLINIC_PORT'),
        ];*/

        // PHPUnit test DB (default)
        $this->tests = [
            'DSN'      => '',
            'hostname' => '127.0.0.1',
            'username' => '',
            'password' => '',
            'database' => ':memory:',
            'DBDriver' => 'SQLite3',
        ];

        if (ENVIRONMENT === 'testing') {
            $this->defaultGroup = 'tests';
        }
    }
}
