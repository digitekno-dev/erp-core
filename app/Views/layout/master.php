<!DOCTYPE html>
<html lang="en">
<head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="<?= csrf_hash() ?>">
        <meta name="description"
                content="Cuba admin is super flexible, powerful, clean &amp; modern responsive bootstrap 5 admin template with unlimited possibilities.">
        <meta name="keywords"
                content="admin template, Cuba admin template, dashboard template, flat admin template, responsive admin template, web app">
        <meta name="author" content="pixelstrap">
        <link rel="icon" href="<?=base_url()?>/assets/images/favicon.png" type="image/x-icon">
        <link rel="shortcut icon" href="<?=base_url()?>/assets/images/favicon.png" type="image/x-icon">
        <title>Default Dashboard | New RedsFin - ERP System By Pixelstrap</title>
        <!-- Google font-->
        <link href="https://fonts.googleapis.com/css?family=Rubik:400,400i,500,500i,700,700i&amp;display=swap"
                rel="stylesheet">
        <link href="https://fonts.googleapis.com/css?family=Roboto:300,300i,400,400i,500,500i,700,700i,900&amp;display=swap"
                rel="stylesheet">
        <!-- css -->
        <?= $this->include('layout/css') ?>
</head>

<body onload="startTime()">
        <!-- loader starts-->
        <div class="loader-wrapper">
                <div class="loader-index"> <span></span></div>
                <svg>
                        <defs></defs>
                        <filter id="goo">
                                <fegaussianblur in="SourceGraphic" stddeviation="11" result="blur"></fegaussianblur>
                                <fecolormatrix in="blur" values="1 0 0 0 0  0 1 0 0 0  0 0 1 0 0  0 0 0 19 -9"
                                        result="goo"> </fecolormatrix>
                        </filter>
                </svg>
        </div>
        <!-- loader ends-->
        <!-- tap on top starts-->
        <div class="tap-top"><i data-feather="chevrons-up"></i></div>
        <!-- tap on tap ends-->
        <!-- page-wrapper Start-->
        <div class="page-wrapper compact-wrapper" id="pageWrapper">
                <!-- Page Header Start-->
                <?= $this->include('layout/header') ?>
                <!-- Page Header Ends -->
                <!-- Page Body Start-->
                <div class="page-body-wrapper">
                        <div id="web-base-url" data-url="<?= base_url(); ?>"></div>
                        <!-- Page Sidebar Start-->
                        <?= $this->include('layout/sidebar') ?>
                        <!-- Page Sidebar Ends-->
                        <div class="page-body pt-4">
                                <!-- Tab navigation Starts -->
                                <div class="card mt-6"> <!-- Added mt-4 for top margin -->
                                        <div class="card-body p-0">
                                                <div class="d-flex align-items-center border-bottom p-3">
                                                        <ul class="nav nav-tabs" id="dynamic-tab-container" role="tablist">
                                                                <!-- Dynamic tabs will be inserted here -->
                                                        </ul>
                                                </div>
                                                
                                                <!-- Tab content -->
                                                <div class="tab-content p-3" id="dynamic-tab-content">
                                                        <!-- Dynamic content will be loaded here -->
                                                </div>
                                        </div>
                                </div>
                                <!-- Tab navigation Starts -->
                        </div>
                        <!-- Page Footer start-->
                        <?= $this->include('layout/footer') ?>
                        <!-- Page Footer start-->
                </div>
        </div>
        <div id="global-loader" style="display:none">
            <div class="global-loader-backdrop"></div>
            <div class="global-loader-box">
                  <div class="spinner-border text-primary"></div>
                  <div class="mt-2">Processing...</div>
            </div>
      </div>
        <!-- Script-->
        <?= $this->include('layout/script') ?>
</body>

</html>