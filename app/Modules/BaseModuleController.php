<?php

namespace App\Modules;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

class BaseModuleController extends Controller
{
      protected $helpers = [];
      protected string $moduleName;

      public function initController(
            RequestInterface $request,
            ResponseInterface $response,
            LoggerInterface $logger
      )
      {
            parent::initController($request, $response, $logger);

            // Ambil class name controller
            $class = get_class($this);
            $parts = explode('\\', $class);

            // Cari index "Modules"
            $moduleIndex = array_search('Modules', $parts);

            $this->moduleName = $parts[$moduleIndex + 1] ?? '';

            $this->session = \Config\Services::session();
            
            // Load common helpers
            helper(['url', 'form']);
      }

      protected function viewFile(string $view)
      {
            $view = str_replace('\\','/',$view);

            $base = APPPATH . 'Modules/' . $this->moduleName . '/Views/';
            if ($this->viewFolder !== '') {
                  $base .= $this->viewFolder . '/';
            }

                  

            $file = $base . $view . '.php';

            if (!is_file($file)) {
                  throw new \RuntimeException("View file not found: ".$file);
            }

            return $file;
      }

      protected function render(string $view, array $data = [])
      {
            extract($data);
            include $this->viewFile($view);
            exit;
      }
}