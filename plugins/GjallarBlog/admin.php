<?php
// GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

// Check whether we are indeed included by Piwigo.
if (!defined('PHPWG_ROOT_PATH'))
{
    die('Hacking attempt!');
}

// Fetch the template.
global $page, $template;

include_once PHPWG_ROOT_PATH . 'admin/include/tabsheet.class.php';

$page['tab'] = isset($_GET['tab']) ? $_GET['tab'] : 'manage';

// Up to 0.92beta, Layout and Options were one tab named Settings.
if ($page['tab'] === 'config')
{
    $page['tab'] = 'layout';
}
if (!in_array($page['tab'], ['manage', 'layout', 'options', 'remove'], true))
{
    bad_request('Unknown blog tab');
}
check_status(ACCESS_ADMINISTRATOR);
if (!gjallarblog_requirements_met())
{
    $page['errors'][] =
        'GjallarBlog needs the PHP extension mbstring. The journal is switched off until the server has it.';
    return;
}
$settingsTab = in_array($page['tab'], ['layout', 'options'], true);
include Gjallarblog_PATH . ($settingsTab ? 'config' : $page['tab']) . '.inc.php';
if (!empty($gbRemovalComplete))
{
    return;
}
$template->func_combine_script([
    'id' => 'gjallarblog-visual-editor',
    'load' => 'footer',
    'path' => Gjallarblog_PATH . 'visual-editor.js',
    'version' => GJALLARBLOG_VERSION
]);
$template->func_combine_script([
    'id' => 'gjallarblog-editor',
    'load' => 'footer',
    'require' => 'gjallarblog-visual-editor',
    'path' => Gjallarblog_PATH . 'editor.js',
    'version' => GJALLARBLOG_VERSION
]);

// The visual editor shows an entry with the same rules as the journal page.
$template->func_combine_css([
    'path' => Gjallarblog_PATH . 'posts.css',
    'version' => GJALLARBLOG_VERSION
]);
$template->func_combine_css([
    'path' => Gjallarblog_PATH . 'admin.css',
    'version' => GJALLARBLOG_VERSION
]);

$tabsheet = new tabsheet();
$tabsheet->add('manage', '<span class="icon-pencil"></span>' . l10n('Entries'), Gjallarblog_Admin . '-manage');
$tabsheet->add('layout', '<span class="icon-th-large"></span>' . l10n('Layout'), Gjallarblog_Admin . '-layout');
$tabsheet->add('options', '<span class="icon-cog"></span>' . l10n('Options'), Gjallarblog_Admin . '-options');
if (is_webmaster())
{
    $tabsheet->add('remove', '<span class="icon-trash-1"></span>' . l10n('Removal'), Gjallarblog_Admin . '-remove');
}
$tabsheet->select($page['tab']);
$tabsheet->assign();
// The logo and the author information stand above the page title, in the same place on each tab.
gjallarblog_admin_header();
?>
