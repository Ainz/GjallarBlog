<?php
// GjallarBlog - Copyright (C) 2024-2027 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

// Check whether we are indeed included by Piwigo.
if (!defined('PHPWG_ROOT_PATH'))
{
    die('Hacking attempt!');
}

// Fetch the template.
global $page, $template, $lang;

include_once PHPWG_ROOT_PATH . 'admin/include/tabsheet.class.php';

$page['tab'] = isset($_GET['tab']) ? $_GET['tab'] : 'manage';

// Up to 0.92beta, Layout and Options were one tab named Settings. Up to 1.0.0, there was a tab named Removal.
if ($page['tab'] === 'config')
{
    $page['tab'] = 'layout';
}
if ($page['tab'] === 'remove')
{
    $page['tab'] = 'about';
}
if (!in_array($page['tab'], ['manage', 'layout', 'options', 'about'], true))
{
    bad_request('Unknown blog tab');
}
check_status(ACCESS_ADMINISTRATOR);
$template->assign('ADMIN_PAGE_TITLE', 'GjallarBlog');
if (!gjallarblog_requirements_met())
{
    $page['errors'][] =
        'GjallarBlog needs the PHP extension mbstring. The journal is switched off until the server has it.';
    return;
}
// An update moves the images out of Piwigo's cache folder. This finishes the job if something stopped it.
$waitingImages = gjallarblog_move_images();
if ($waitingImages > 0)
{
    $page['warnings'][] = gjallarblog_escape(
        l10n(
            'Journal images not yet moved from %1$s to %2$s: %3$d. Do not empty the first folder, or these images are lost. Reload this page to go on. If the number stays the same, give Piwigo write access to both folders.',
            '_data/GjallarBlog',
            PWG_LOCAL_DIR . 'GjallarBlog',
            $waitingImages
        )
    );
}
$settingsTab = in_array($page['tab'], ['layout', 'options'], true);
include Gjallarblog_PATH . ($settingsTab ? 'config' : $page['tab']) . '.inc.php';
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
$tabsheet->set_id('gjallarblog');
$tabsheet->add('manage', '<span class="icon-pencil"></span>' . l10n('Entries'), Gjallarblog_Admin . '-manage');
$tabsheet->add('layout', '<span class="icon-th-large"></span>' . l10n('Layout'), Gjallarblog_Admin . '-layout');
$tabsheet->add('options', '<span class="icon-cog"></span>' . l10n('Options'), Gjallarblog_Admin . '-options');
// Piwigo's own word is made for its About page; in some languages it says "About Piwigo".
$about = isset($lang['About GjallarBlog']) ? l10n('About GjallarBlog') : l10n('About');
$tabsheet->add('about', '<span class="icon-info-circled-1"></span>' . $about, Gjallarblog_Admin . '-about');
$tabsheet->select($page['tab']);
$tabsheet->assign();
?>
