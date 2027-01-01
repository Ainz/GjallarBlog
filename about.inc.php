<?php
// GjallarBlog - Copyright (C) 2024-2027 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
gjallarblog_admin_assign([
    'GB_LOGO' => get_root_url() . 'plugins/' . basename(__DIR__) . '/gjallarblog-logo.png',
    'GB_VERSION' => GJALLARBLOG_VERSION
]);
$template->set_filename('gjallarblog_about', __DIR__ . '/template/about.tpl');
$template->assign_var_from_handle('ADMIN_CONTENT', 'gjallarblog_about');
