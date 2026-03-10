<div class="sidebar-wrapper" data-sidebar-layout="stroke-svg">
        <div>
                <div class="logo-wrapper"><a href="index.html"><img class="img-fluid for-light"
                                        src="<?=base_url()?>/assets/images/logo/logo-sdi-in.png" alt=""><img
                                        class="img-fluid for-dark"
                                        src="<?=base_url()?>/assets/images/logo/logo_dark.png" alt=""></a>
                        <div class="back-btn"><i class="fa-solid fa-angle-left"></i></div>
                        <div class="toggle-sidebar"><i
                                        class="status_toggle middle sidebar-toggle"
                                        data-feather="grid"> </i></div>
                </div>
                <div class="logo-icon-wrapper"><a href="index.html"><img class="img-fluid"
                                        src="<?=base_url()?>/assets/images/logo/logo-icon.png" alt=""></a>
                </div>
                <nav class="sidebar-main">
                        <div class="left-arrow" id="left-arrow"><i
                                        data-feather="arrow-left"></i></div>
                        <div id="sidebar-menu">
                                <ul class="sidebar-links" id="simple-bar">
                                        <li class="back-btn"><a href="index.html"><img
                                                                class="img-fluid"
                                                                src="<?=base_url()?>/assets/images/logo/logo-icon.png"
                                                                alt=""></a>
                                                <div class="mobile-back text-end">
                                                        <span>Back</span><i
                                                                class="fa-solid fa-angle-right ps-2"
                                                                aria-hidden="true"></i></div>
                                        </li>
                                        <li class="pin-title sidebar-main-title">
                                                <div>
                                                        <h6>Pinned</h6>
                                                </div>
                                        </li>
                                        <li class="sidebar-main-title">
                                                <div>
                                                        <h6 class="lan-1">General</h6>
                                                </div>
                                        </li>
                                        <?php 
                                                $menuService = service('menu');
                                                $menus = $menuService->getUserMenu();
                                                
                                                foreach ($menus as $menu): 
                                                      if($menu['active'] > 0):
                                        ?>
                                                <li class="sidebar-list">
                                                        <i class="fa-solid fa-thumbtack"> </i>
                                                        <?php
                                                                if(isset($menu['url'])){
                                                                        $menuUrl = base_url($menu['url']);
                                                                } else {
                                                                        $menuUrl = '#';
                                                                }
                                                        ?>
                                                        <a class="sidebar-link sidebar-title<?php if($menuUrl != '#'): ?> link-nav<?php endif ?>" <?php if($menuUrl != '#'): ?>data-dynamic-tab="true" data-tab-title="<?= $menu['nama'] ?>" <?php endif ?> href="<?=  $menuUrl ?>">
                                                                <svg class="stroke-icon">
                                                                        <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#stroke-<?= $menu['icon'] ?>"></use>
                                                                </svg>
                                                                <svg class="fill-icon">
                                                                        <use href="<?= base_url() ?>/assets/svg/icon-sprite.svg#fill-<?= $menu['icon'] ?>"></use>
                                                                </svg>
                                                                <span><?= $menu['nama'] ?></span>
                                                        </a>
                                                        <?php if (!empty($menu['submenu'])): ?>
                                                                <ul class="sidebar-submenu">
                                                                        <?php 
                                                                                foreach ($menu['submenu'] as $submenu): 
                                                                                        if(isset($submenu['url'])){
                                                                                                $subMenuUrl = base_url($submenu['url']);
                                                                                        } else {
                                                                                                $subMenuUrl = '#';
                                                                                        }
                                                                                        if($submenu['active'] > 0):
                                                                        ?>
                                                                                <li>
                                                                                        <a <?php if($subMenuUrl == '#'): ?>class="submenu-title"<?php endif ?> href="<?= $subMenuUrl ?>" <?php if($subMenuUrl != '#'): ?>data-dynamic-tab="true" data-tab-title="<?= $submenu['nama'] ?>" <?php endif ?>>
                                                                                                <?= $submenu['nama'] ?>
                                                                                        </a>
                                                                                        <?php if (!empty($submenu['submenu'])): ?>
                                                                                                <ul class="sidebar-submenu">
                                                                                                <?php 
                                                                                                        foreach ($submenu['submenu'] as $subchildmenu): 
                                                                                                            if($subchildmenu['active'] > 0):
                                                                                                ?>
                                                                                                        <li>
                                                                                                                <a href="<?= (isset($subchildmenu['url'])) ? base_url($subchildmenu['url']) :  'no-url' ?>" data-dynamic-tab="true" data-tab-title="<?= $subchildmenu['nama'] ?>">
                                                                                                                        <?= $subchildmenu['nama'] ?>
                                                                                                                </a>
                                                                                                        </li>
                                                                                                <?php 
                                                                                                            endif;
                                                                                                        endforeach
                                                                                                ?>
                                                                                                </ul>
                                                                                        <?php endif ?>
                                                                                </li>
                                                                        <?php 
                                                                                    endif;
                                                                              endforeach; 
                                                                        ?>
                                                                </ul>
                                                        <?php endif; ?>
                                                </li>
                                        <?php 
                                                      endif;
                                                endforeach; 
                                        ?>
                                </ul>
                        </div>
                        <div class="right-arrow" id="right-arrow"><i
                                        data-feather="arrow-right"></i></div>
                </nav>
        </div>
</div>