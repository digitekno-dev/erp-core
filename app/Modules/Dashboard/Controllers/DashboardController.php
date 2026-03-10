<?php

namespace App\Modules\Dashboard\Controllers;

use App\Modules\BaseModuleController;

class DashboardController extends BaseModuleController
{
        public function index(){
                return view('App\Modules\Dashboard\Views\dashboard');
        }

        public function getVisitor(){
                $chartSeries[0]['name'] = 'Growth';
                $chartSeries[0]['data'] = [9, 25, 18, 30, 9, 14, 26, 22, 28, 16, 9, 8, 16];
                $chartCategories = ["0", "", "10k", "", "20k", "", "30k", "", "40k", "", "50k", "", "60k"];

                return $this->response->setJSON([
                        'Series' => $chartSeries,
                        "Categories" => $chartCategories
                ]);
        }

        public function getCurrentSales(){
                $chartSeries[0]['name'] = 'Earning';
                $chartSeries[0]['data'] = [300, 150, 250, 270, 400, 420, 600, 420, 400, 700, 600, 200];

                $chartSeries[1]['name'] = 'Expense';
                $chartSeries[1]['data'] = [300, 750, 700, 840, 850, 999, 900, 999, 850, 470, 400, 500];

                $chartCategories = ["Jan", "Feb", "Mar", " Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                return $this->response->setJSON([
                        'Series' => $chartSeries,
                        "Categories" => $chartCategories
                ]);
        }

        public function getMonthlyTarget(){
                $chartSeries = [92.77];

                $chartCategories = [];
                return $this->response->setJSON([
                        'Series' => $chartSeries,
                        "Categories" => $chartCategories
                ]);
        }

        public function getSalesReport(){

                $chartSeries[0]['name'] = 'Refunds';
                $chartSeries[0]['type'] = 'column';
                $chartSeries[0]['data'] = [25, 18, 15, 32, 16, 22, 18, 24, 15, 22, 19, 24];

                $chartSeries[1]['name'] = 'Earning';
                $chartSeries[1]['type'] = 'line';
                $chartSeries[1]['data'] = [50, 66, 22, 40, 50, 79, 53, 66, 42, 19, 42, 63];
                
                $chartSeries[2]['name'] = 'Orders';
                $chartSeries[2]['type'] = 'line';
                $chartSeries[2]['data'] = [48, 33, 38, 32, 42, 33, 50, 22, 33, 48, 24, 35];

                $chartCategories = ["Jan", "Feb", "Mar", " Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
                return $this->response->setJSON([
                        'Series' => $chartSeries,
                        "Categories" => $chartCategories
                ]);
        }

}