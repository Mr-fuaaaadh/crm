<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<style>
#menu.crm-sidebar{padding-inline:10px;background:#fff;border-inline-end:1px solid #e0e5eb}
#menu.crm-sidebar .sidebar-user-profile{margin-inline:0;margin-bottom:14px}
#menu.crm-sidebar .sidebar-user-profile>a.profile{display:flex;align-items:center;justify-content:space-between;gap:6px;padding:10px 8px;border:1px solid #e0e5eb;border-radius:6px;background:#f8fafb;box-shadow:none;color:#253142}
#menu.crm-sidebar .profile>span{display:flex;align-items:center;gap:9px;min-width:0}
#menu.crm-sidebar .profile>span>span{min-width:0}
#menu.crm-sidebar .profile>span>span>span{width:auto;max-width:130px;font-size:12px}
#menu.crm-sidebar .profile>span>span>span+span{font-size:11px;color:#64748b}
#menu.crm-sidebar .profile img{width:32px;height:32px;flex-shrink:0;object-fit:cover}
#menu.crm-sidebar #side-menu{margin-top:0}
#menu.crm-sidebar #side-menu>li{border:0;margin:2px 0}
#menu.crm-sidebar #side-menu>li>a{display:flex;align-items:center;gap:10px;min-height:35px;padding:7px 9px;margin:0;border:1px solid transparent;border-radius:5px;box-shadow:none;background:transparent;color:#475569;font-size:13px;font-weight:500;line-height:1.4}
#menu.crm-sidebar #side-menu>li>a .menu-icon{float:none;flex:0 0 18px;width:18px;margin:0;font-size:15px;color:#64748b}
#menu.crm-sidebar #side-menu>li>a .menu-text{flex:1;min-width:0}
#menu.crm-sidebar #side-menu>li>a .arrow{float:none;margin:0;padding:0;color:inherit}
#menu.crm-sidebar #side-menu>li>a:hover,#menu.crm-sidebar #side-menu>li>a:focus-visible{background:#f1f5f9;color:#253142}
#menu.crm-sidebar #side-menu>li.active>a{background:#eaf3ef;color:#087f68;font-weight:600}
#menu.crm-sidebar #side-menu>li.active>a .menu-icon{color:#087f68}
#menu.crm-sidebar #side-menu .nav-second-level{margin:4px 0 6px 17px;margin-inline-start:17px;margin-inline-end:0;border-inline-start:1px solid #e0e5eb;padding-inline-start:8px}
#menu.crm-sidebar #side-menu .nav-second-level>li>a{display:block;padding:7px 9px;margin:2px 0;border-radius:4px;font-size:12px;line-height:1.4;color:#64748b}
#menu.crm-sidebar #side-menu .nav-second-level>li.active>a{background:#eaf3ef!important;color:#087f68;font-weight:600}
#menu.crm-sidebar #side-menu .nav-second-level>li>a:hover{background:#f1f5f9!important;color:#253142}
#menu.crm-sidebar #side-menu .nav-second-level>li:has(>.badge)>a{padding-inline-end:38px}
#menu.crm-sidebar #side-menu .badge{font-size:10px;box-shadow:none}
#menu.crm-sidebar #side-menu .pinned_project>a{display:block;overflow-wrap:anywhere}
#menu.crm-sidebar #side-menu .pinned_project .progress{height:4px;margin-bottom:8px}
#menu.crm-sidebar a:focus-visible{outline:2px solid #087f68;outline-offset:1px}
</style>
<aside id="menu" class="sidebar crm-sidebar">
    <?php $isSidebarDark = function_exists('is_admin_sidebar_background_light') ?
            is_admin_sidebar_background_light() :
            false; ?>
    <div class="dropdown sidebar-user-profile tw-mt-[80px] tw-mx-1.5 ">
        <a href="#"
            class="dropdown-toggle profile -tw-mt-1 tw-font-medium tw-border tw-border-solid tw-rounded-lg tw-bg-white tw-py-2 tw-px-2.5 tw-block tw-shadow-xs <?= $isSidebarDark ? 'tw-text-white tw-border-white/10 hover:tw-border-white/30 focus:tw-border-white/30 hover:tw-text-white focus:tw-text-white hover:tw-bg-neutral-900/10 focus:tw-bg-neutral-900/10' : 'tw-border-neutral-300 tw-text-neutral-700 hover:tw-text-neutral-800 focus:tw-text-neutral-800 hover:tw-bg-neutral-900/5 focus:tw-bg-neutral-900/5'; ?>"
            data-toggle="dropdown" aria-expanded="false">
            <span class="tw-inline-flex tw-items-center tw-gap-x-3 tw-pt-0.5">
                <?= staff_profile_image($current_user->staffid, ['img', 'img-responsive', 'staff-profile-image-small']); ?>
                <span>
                    <span
                        class="tw-truncate tw-block tw-w-[140px] tw-font-semibold"><?= get_staff_full_name(); ?></span>
                    <span
                        class="tw-font-normal tw-truncate tw-block tw-w-[140px] tw-text-sm <?= $isSidebarDark ? 'tw-text-neutral-300' : 'tw-text-neutral-500' ?>">
                        <?= get_staff()->email; ?>
                    </span>
                </span>
            </span>
            <i class="fa fa-angle-down" aria-hidden="true"></i>
        </a>
        <ul class="dropdown-menu tw-w-full">
            <li class="header-my-profile"><a
                    href="<?= admin_url('profile'); ?>"><?= _l('nav_my_profile'); ?></a>
            </li>
            <li class="header-my-timesheets"><a
                    href="<?= admin_url('staff/timesheets'); ?>"><?= _l('my_timesheets'); ?></a>
            </li>
            <li class="header-edit-profile"><a
                    href="<?= admin_url('staff/edit_profile'); ?>"><?= _l('nav_edit_profile'); ?>
                </a>
            </li>
            <?php if (! is_language_disabled()) { ?>
            <li class="dropdown-submenu pull-left header-languages">
                <a href="#"
                    tabindex="-1"><?= _l('language'); ?></a>
                <ul class="dropdown-menu dropdown-menu">
                    <li
                        class="<?= $current_user->default_language == '' ? 'active' : ''; ?>">
                        <a
                            href="<?= admin_url('staff/change_language'); ?>">
                            <?= _l('system_default_string'); ?>
                        </a>
                    </li>
                    <?php foreach ($this->app->get_available_languages() as $user_lang) { ?>
                    <li
                        class="<?= $current_user->default_language == $user_lang ? 'active' : ''; ?>">
                        <a
                            href="<?= admin_url('staff/change_language/' . $user_lang); ?>">
                            <?= e(ucfirst($user_lang)); ?>
                        </a>
                        <?php } ?>
                </ul>
            </li>
            <?php } ?>
            <li class="header-logout">
                <a href="#"
                    onclick="logout(); return false;"><?= _l('nav_logout'); ?></a>
            </li>
        </ul>
    </div>
    <ul class="nav metis-menu tw-mt-[15px]" id="side-menu">

        <?php
 hooks()->do_action('before_render_aside_menu');
?>
        <?php foreach ($sidebar_menu as $key => $item) {
            if ((isset($item['collapse']) && $item['collapse']) && count($item['children']) === 0) {
                continue;
            } ?>
        <li class="menu-item-<?= e($item['slug']); ?>"
            <?= _attributes_to_string($item['li_attributes'] ?? []); ?>>
            <a href="<?= count($item['children']) > 0 ? '#' : $item['href']; ?>"
                aria-expanded="false"
                <?= _attributes_to_string($item['href_attributes'] ?? []); ?>>
                <i
                    class="<?= e($item['icon']); ?> menu-icon"></i>
                <span class="menu-text">
                    <?= e(_l($item['name'], '', false)); ?>
                </span>
                <?php if (count($item['children']) > 0) { ?>
                <span class="fa arrow pleft5 fa-sm tw-mt-1.5"></span>
                <?php } ?>
                <?php if (isset($item['badge'], $item['badge']['value']) && ! empty($item['badge'])) {?>
                <span
                    class="badge pull-right
               <?= isset($item['badge']['type']) && $item['badge']['type'] != '' ? "bg-{$item['badge']['type']}" : 'bg-info' ?>"
                    <?= (isset($item['badge']['type']) && $item['badge']['type'] == '')
                       || isset($item['badge']['color']) ? "style='background-color: {$item['badge']['color']}'" : '' ?>>
                    <?= e($item['badge']['value']) ?>
                </span>
                <?php } ?>
            </a>
            <?php if (count($item['children']) > 0) { ?>
            <ul class="nav nav-second-level collapse" aria-expanded="false">
                <?php foreach ($item['children'] as $submenu) { ?>
                <li class="sub-menu-item-<?= e($submenu['slug']); ?>"
                    <?= _attributes_to_string($submenu['li_attributes'] ?? []); ?>>
                    <a href="<?= e($submenu['href']); ?>"
                        <?= _attributes_to_string($submenu['href_attributes'] ?? []); ?>>
                        <?php if (! empty($submenu['icon'])) { ?>
                        <i
                            class="<?= e($submenu['icon']); ?> menu-icon"></i>
                        <?php } ?>
                        <span class="sub-menu-text">
                            <?= _l($submenu['name'], '', false); ?>
                        </span>
                    </a>
                    <?php if (isset($submenu['badge'], $submenu['badge']['value']) && ! empty($submenu['badge'])) {?>
                    <span
                        class="badge pull-right
               <?= isset($submenu['badge']['type']) && $submenu['badge']['type'] != '' ? "bg-{$submenu['badge']['type']}" : 'bg-info' ?>"
                        <?= (isset($submenu['badge']['type']) && $submenu['badge']['type'] == '')
               || isset($submenu['badge']['color']) ? "style='background-color: {$submenu['badge']['color']}'" : '' ?>>
                        <?= e($submenu['badge']['value']) ?>
                    </span>
                    <?php } ?>
                </li>
                <?php } ?>
            </ul>
            <?php } ?>
        </li>
        <?php hooks()->do_action('after_render_single_aside_menu', $item); ?>
        <?php
        } ?>
        <?php if ($this->app->show_setup_menu() == true && (is_staff_member() || is_admin())) { ?>
        <li<?php if (get_option('show_setup_menu_item_only_on_hover') == 1) {
            echo ' style="display:none;"';
        } ?> id="setup-menu-item">
            <a href="#" class="open-customizer"><i class="fa fa-cog menu-icon"></i>
                <span class="menu-text">
                    <?= _l('setting_bar_heading'); ?>
                    <?php
               if ($modulesNeedsUpgrade = $this->app_modules->number_of_modules_that_require_database_upgrade()) {
                   echo '<span class="badge menu-badge !tw-bg-warning-600">' . $modulesNeedsUpgrade . '</span>';
               }
            ?>
                </span>
            </a>
            <?php } ?>
            </li>
            <?php hooks()->do_action('after_render_aside_menu'); ?>
            <?php $this->load->view('admin/projects/pinned'); ?>
    </ul>
</aside>