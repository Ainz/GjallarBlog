<?php
/*
Version: 1.0.1
Plugin Name: GjallarBlog
Plugin URI: https://piwigo.org/ext/extension_view.php?eid=1149
Author: Ainz (dev@conram.it)
Author URI: https://github.com/Ainz/GjallarBlog
Description: A journal for your gallery, with photos, layouts and its own menu link. Deactivating keeps the journal; deleting or restoring the plugin erases it.
Has Settings: true
*/

/*
 * +---------------------------------------------------------+
 * | CONRAM.IT · GjallarBlog 1.0.1
 * | A journal plugin for Piwigo (piwigo.org)
 * | Based on Evil_Blog by EvilKant
 * +---------------------------------------------------------+
 * | Author:  Rikard Malmborg (Ainz)
 * | Human:   HUMAN DIRECTION AND EXTENSIVE TESTING by the author
 * | Code:    Claude (Anthropic), under that direction
 * | Review:  Additional review and input by ChatGPT (OpenAI)
 * | Web:     https://www.conram.it
 * | Source:  https://github.com/Ainz/GjallarBlog
 * | Contact: dev [at] conram.it
 * +---------------------------------------------------------+
 * | Copyright (C) 2024-2027 Rikard Malmborg / CONRAM.IT
 * | and contributors, see NOTICE.md
 * | License: GNU GPL version 2 or later, as Piwigo
 * | HTML Purifier (C) Edward Z. Yang, LGPL 2.1 or later
 * +---------------------------------------------------------+
 */
defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
global $prefixeTable;
define('Gjallarblog_PATH', PHPWG_PLUGINS_PATH . basename(__DIR__) . '/');
define('Gjallarblog_Admin', get_root_url() . 'admin.php?page=plugin-' . basename(__DIR__));
// Used in CSS and JavaScript addresses. Keep it equal to the header above.
define('GJALLARBLOG_VERSION', '1.0.1');
define('Gjallarblog_Table', $prefixeTable . 'gjallarblog');
define('Gjallarblog_Media_Table', $prefixeTable . 'gjallarblog_media');
require_once __DIR__ . '/include/functions.inc.php';

// Without mbstring every page would stop with a fatal error, so leave the gallery untouched instead.
if (!gjallarblog_requirements_met())
{
    return;
}

add_event_handler('loading_lang', 'Gjallarblog_loading_lang');
function Gjallarblog_loading_lang()
{
    // Follow the visitor's Piwigo language. Without a translation, load nothing: the texts are English already,
    // and an English file would replace Piwigo's own translated words, such as "Settings", in the whole gallery.
    // A regional variant, such as Spanish (Mexico), uses the main translation of its language.
    global $user, $lang;
    if (load_language('plugin.lang', Gjallarblog_PATH, ['no_fallback' => true]))
    {
        return;
    }
    $variant = gjallarblog_related_language($user['language'] ?? '');
    if ($variant === null)
    {
        return;
    }
    // Piwigo's own words in the visitor's exact variant win.
    $piwigoTexts = $lang;
    load_language('plugin.lang', Gjallarblog_PATH, ['language' => $variant, 'no_fallback' => true]);
    $lang = array_replace($lang, $piwigoTexts);
}
add_event_handler('blockmanager_register_blocks', 'gjallarblog_register_menu');
add_event_handler('blockmanager_prepare_display', 'gjallarblog_position_menu');
add_event_handler('blockmanager_apply', 'gjallarblog_add_to_menu');

add_event_handler('loc_begin_index', 'Gjallarblog_main');
function Gjallarblog_main()
{
    global $template, $tokens, $conf, $page;
    $page['gjallarblog'] = gjallarblog_public_settings($conf['gjallarblog'] ?? null);
    $ExDesc = ['state' => gjallarblog_extended_description_active() ? 'active' : 'inactive'];
    $section = $tokens[0] ?? '';
    if ($section === 'blog' && ($tokens[1] ?? '') === 'media')
    {
        gjallarblog_serve_media($tokens[2] ?? null);
        return;
    }
    if ($section === 'blog' && ($tokens[1] ?? '') === 'feed')
    {
        include __DIR__ . '/feed.php';
        return;
    }
    if ($section === 'blog' && ($tokens[1] ?? '') === 'id')
    {
        gjallarblog_id($tokens[2] ?? null);
        include __DIR__ . '/post.php';
    }
    elseif (
        $section === 'blog' ||
        (in_array($section, ['', 'categories'], true) && $page['gjallarblog']['home_display'] !== 'hidden') ||
        ($section === 'category' && $page['gjallarblog']['album_display'] !== 'hidden')
    ) {
        include __DIR__ . '/blog.php';
    }
}

function gjallarblog_register_menu($refs)
{
    global $conf;
    if ($refs[0]->get_id() === 'menubar')
    {
        // Configuration > Menus lists the journal by the name chosen in the settings. Piwigo prints it unescaped.
        $name = gjallarblog_escape(gjallarblog_public_settings($conf['gjallarblog'] ?? null)['blog_name']);
        $refs[0]->register_block(new RegisteredBlock('mbGjallarBlog', $name, 'GjallarBlog'));
    }
}

function gjallarblog_position_menu($refs)
{
    global $conf;
    if ($refs[0]->get_id() !== 'menubar')
    {
        return;
    }
    $positions = $conf['blk_menubar'] ?? [];
    if (is_string($positions))
    {
        $positions = @unserialize($positions, ['allowed_classes' => false]);
    }
    if (!is_array($positions) || !array_key_exists('mbGjallarBlog', $positions))
    {
        $albums = $refs[0]->get_block('mbCategories');
        if ($albums !== null)
        {
            $refs[0]->set_block_position('mbGjallarBlog', $albums->get_position() + 1);
        }
    }
}

function gjallarblog_add_to_menu($refs)
{
    global $conf;
    if ($refs[0]->get_id() !== 'menubar')
    {
        return;
    }
    $block = $refs[0]->get_block('mbGjallarBlog');
    if ($block === null)
    {
        return;
    }
    $settings = gjallarblog_public_settings($conf['gjallarblog'] ?? null);
    if (!$settings['show_menu'])
    {
        return;
    }
    $block->data = ['NAME' => $settings['blog_name'], 'URL' => make_index_url(['section' => 'blog'])];
    $templates = [
        'bootstrap_darkroom' => 'menubar_gjallarblog_bootstrap.tpl',
        'smartpocket' => 'menubar_gjallarblog_smartpocket.tpl'
    ];
    $block->template = __DIR__ . '/template/' . ($templates[gjallarblog_active_theme()] ?? 'menubar_gjallarblog.tpl');
}

add_event_handler('loc_end_section_init', 'section_init_gjallarblog');
function section_init_gjallarblog()
{
    global $page, $tokens, $conf;
    if (($tokens[0] ?? '') === 'blog')
    {
        // Set here, before other plugins and themes look at the page. An entry's own page changes the title later.
        $settings = gjallarblog_public_settings($conf['gjallarblog'] ?? null);
        $page['section'] = 'blog';
        $page['title'] = gjallarblog_escape($settings['blog_name']);
        $page['section_title'] =
            '<a href="' .
            gjallarblog_escape(get_gallery_home_url()) .
            '">' .
            gjallarblog_escape(l10n('Home')) .
            '</a>' .
            $conf['level_separator'] .
            '<a href="' .
            gjallarblog_escape(get_root_url() . '?/blog') .
            '">' .
            gjallarblog_escape($settings['blog_name']) .
            '</a>';
        $page['body_id'] = 'theGjallarblogPage';
        $page['is_external'] = true;
    }
}

add_event_handler('loc_begin_page_header', 'gjallarblog_set_canonical');
// Piwigo treats journal pages as the home page and would give them all its canonical address.
function gjallarblog_set_canonical()
{
    global $page, $template;
    if (isset($page['gjallarblog_canonical']))
    {
        $template->assign('U_CANONICAL', $page['gjallarblog_canonical']);
    }
}
