<?php
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
check_status(ACCESS_ADMINISTRATOR);
$settings = gjallarblog_settings($conf['gjallarblog'] ?? null);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST')
{
    check_pwg_token();
    if (isset($_POST['submit_config']) && $_POST['submit_config'] !== '1')
    {
        bad_request('Invalid settings action');
    }
    $fields = ['blog_name' => l10n('Journal name'), 'blog_description' => l10n('Description')];
    foreach ($fields as $key => $label)
    {
        $value = gjallarblog_input($key, $label, 255, $errors, $key === 'blog_name');
        $settings[$key] = $key === 'blog_name' ? gjallarblog_plain_title($value) : $value;
        if ($key === 'blog_name' && $settings[$key] === '')
        {
            $errors[$key] = l10n('%s is required.', $label);
        }
    }
    $perPage = gjallarblog_input('posts_per_page', l10n('Entries per page'), 3, $errors, true);
    if (!preg_match('/^[1-9][0-9]{0,2}$/D', $perPage))
    {
        $errors['posts_per_page'] = l10n('Entries per page must be between 1 and 999.');
    }
    $settings['posts_per_page'] = $perPage;
    $recent = gjallarblog_input('recent_entries', l10n('Number of latest entries'), 1, $errors, true);
    if (!preg_match('/^[1-5]$/D', $recent))
    {
        $errors['recent_entries'] = l10n('The number of latest entries must be between 1 and 5.');
    }
    $settings['recent_entries'] = $recent;
    $dateFormat = $_POST['date_format'] ?? null;
    if (!is_string($dateFormat) || !in_array($dateFormat, ['j F Y', 'j-M-Y', 'Y-m-d', 'd/m/Y'], true))
    {
        $errors['date_format'] = l10n('Choose one of the available date formats.');
    }
    else
    {
        $settings['date_format'] = $dateFormat;
    }
    $timeFormat = $_POST['time_format'] ?? null;
    if (!is_string($timeFormat) || !in_array($timeFormat, ['24', '12'], true))
    {
        $errors['time_format'] = l10n('Choose the 24-hour or 12-hour clock.');
    }
    else
    {
        $settings['time_format'] = $timeFormat;
    }
    foreach (['show_date', 'show_menu'] as $key)
    {
        if (isset($_POST[$key]) && (!is_string($_POST[$key]) || !in_array($_POST[$key], ['on', '1'], true)))
        {
            $errors[$key] = l10n('Choose a valid checkbox value.');
        }
        $settings[$key] = isset($_POST[$key]);
    }
    foreach (['home_display' => 'show_on_main_page', 'album_display' => 'show_on_category_page'] as $key => $legacy)
    {
        $value = $_POST[$key] ?? null;
        if (!is_string($value) || !in_array($value, ['hidden', 'before', 'after'], true))
        {
            $errors[$key] = l10n('Choose Hidden, Above the albums or Below the albums.');
        }
        else
        {
            $settings[$key] = $value;
            $settings[$legacy] = $value !== 'hidden';
        }
    }
    if (!$errors)
    {
        $settings['menu_label'] = $settings['blog_name'];
        $settings['posts_per_page'] = (int) $perPage;
        $settings['recent_entries'] = (int) $recent;
        // ASCII JSON escapes preserve all Unicode in the core's three-byte UTF-8 table.
        conf_update_param(
            'gjallarblog',
            json_encode($settings, JSON_THROW_ON_ERROR),
            true,
            'pwg_db_real_escape_string'
        );
        gjallarblog_flash_redirect(l10n('Settings saved.'), Gjallarblog_Admin . '-config');
    }
    http_response_code(400);
}
$languageNames = [];
foreach (gjallarblog_languages() as $code => $name)
{
    $languageNames[] = '<bdi lang="' . str_replace('_', '-', $code) . '">' . gjallarblog_escape($name) . '</bdi>';
}
gjallarblog_admin_assign([
    'GB_LANGUAGES' => implode(', ', $languageNames),
    'GB_UNSAVED' => (bool) $errors,
    'GB_SETTINGS' => $settings,
    'GB_ERRORS' => $errors,
    'GB_ADMIN' => Gjallarblog_Admin . '-config',
    'GB_JOURNAL' => get_root_url() . 'index.php?/blog',
    'GB_MENU_SETTINGS' => get_root_url() . 'admin.php?page=menubar'
]);
$template->set_filename('gjallarblog_config', __DIR__ . '/template/config.tpl');
$template->assign_var_from_handle('ADMIN_CONTENT', 'gjallarblog_config');
