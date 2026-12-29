<?php
// Check whether we are indeed included by Piwigo.
if (!defined('PHPWG_ROOT_PATH'))
{
    die('Hacking attempt!');
}

// Fetch the template.
global $page, $template;

include_once PHPWG_ROOT_PATH . 'admin/include/tabsheet.class.php';

$page['tab'] = isset($_GET['tab']) ? $_GET['tab'] : 'manage';

if (!in_array($page['tab'], ['manage', 'config', 'remove'], true))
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
include Gjallarblog_PATH . $page['tab'] . '.inc.php';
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
$tabsheet->add('manage', l10n('Entries'), Gjallarblog_Admin . '-manage');
$tabsheet->add('config', l10n('Settings'), Gjallarblog_Admin . '-config');
if (is_webmaster())
{
    $tabsheet->add('remove', l10n('Removal'), Gjallarblog_Admin . '-remove');
}
$tabsheet->select($page['tab']);
$tabsheet->assign();
?>
