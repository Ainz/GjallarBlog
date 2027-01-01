<?php
// GjallarBlog - Copyright (C) 2024-2027 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
// While the plugin is still active in its old folder, these functions are loaded from there already.
if (!function_exists('gjallarblog_query'))
{
    require_once __DIR__ . '/include/functions.inc.php';
}
// Not part of older versions, whose functions can still be loaded during an update.
require_once __DIR__ . '/include/images.inc.php';
class gjallarblog_maintain extends PluginMaintain
{
    function install($plugin_version, &$errors = [])
    {
        global $prefixeTable, $conf;
        if (!gjallarblog_requirements_met())
        {
            $errors[] = 'GjallarBlog needs the PHP extension mbstring. Enable it on the server, then try again.';
            return;
        }
        // scandir gives the real names, also on systems where upper and lower case do not matter.
        if (in_array('gjallarblog', scandir(dirname(__DIR__)), true))
        {
            $errors[] =
                'The plugin is now called GjallarBlog and has a new folder. Delete the old folder plugins/gjallarblog, then activate GjallarBlog. Entries, images and settings are kept.';
            return;
        }
        $this->adopt_old_names();
        gjallarblog_query(
            'CREATE TABLE IF NOT EXISTS ' .
                $prefixeTable .
                'gjallarblog (id INT UNSIGNED NOT NULL AUTO_INCREMENT,date DATETIME NOT NULL,header VARCHAR(255) NOT NULL,text LONGTEXT NOT NULL,PRIMARY KEY(id),KEY chronological(date,id)) DEFAULT CHARACTER SET utf8mb4'
        );
        gjallarblog_query(
            'CREATE TABLE IF NOT EXISTS ' .
                $prefixeTable .
                'gjallarblog_media (token CHAR(32) NOT NULL,filename VARCHAR(40) NOT NULL,created_at DATETIME NOT NULL,PRIMARY KEY(token),UNIQUE KEY filename(filename)) DEFAULT CHARACTER SET utf8mb4'
        );
        $settings = gjallarblog_settings($conf['gjallarblog'] ?? null);
        if ($settings['blog_name'] === 'Gjallarblog')
        {
            $settings['blog_name'] = 'GjallarBlog';
        }
        conf_update_param(
            'gjallarblog',
            json_encode($settings, JSON_THROW_ON_ERROR),
            true,
            'pwg_db_real_escape_string'
        );
        // What cannot be moved now still works. The administration pages try again and tell the administrator.
        gjallarblog_move_images();
    }
    // Up to 0.06-beta.22 the plugin was called gjallarblog. Database tables and settings keep that name.
    private function adopt_old_names(): void
    {
        global $conf;
        $positions = $conf['blk_menubar'] ?? null;
        if (is_string($positions))
        {
            $positions = @unserialize($positions, ['allowed_classes' => false]);
        }
        if (is_array($positions) && isset($positions['mbGjallarblog']))
        {
            $positions['mbGjallarBlog'] ??= $positions['mbGjallarblog'];
            unset($positions['mbGjallarblog']);
            conf_update_param('blk_menubar', $positions, true);
        }
        // Without its folder, Piwigo would keep listing the old name as a missing plugin.
        pwg_query('DELETE FROM ' . PLUGINS_TABLE . " WHERE id='gjallarblog'");
    }
    function activate($plugin_version, &$errors = [])
    {
        $this->install($plugin_version, $errors);
    }
    function update($old_version, $new_version, &$errors = [])
    {
        $this->install($new_version, $errors);
    }
    // As everywhere in Piwigo: deactivating keeps all data, uninstalling removes it. Updates do neither.
    function deactivate()
    {
    }
    function uninstall()
    {
        global $prefixeTable, $conf;
        // The images first: the table says which files in the old place are ours.
        gjallarblog_delete_images();
        pwg_query('DROP TABLE IF EXISTS ' . $prefixeTable . 'gjallarblog, ' . $prefixeTable . 'gjallarblog_media');
        conf_delete_param('gjallarblog');
        $positions = $conf['blk_menubar'] ?? null;
        if (is_string($positions))
        {
            $positions = @unserialize($positions, ['allowed_classes' => false]);
        }
        if (is_array($positions) && array_key_exists('mbGjallarBlog', $positions))
        {
            unset($positions['mbGjallarBlog']);
            conf_update_param('blk_menubar', $positions, true);
        }
    }
}
