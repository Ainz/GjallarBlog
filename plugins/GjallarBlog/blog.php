<?php
// GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
$settings = $page['gjallarblog'];
[$count] = pwg_db_fetch_row(gjallarblog_query('SELECT COUNT(*) FROM ' . Gjallarblog_Table));
$embedded = ($tokens[0] ?? '') !== 'blog';
// Home and album pages show the latest entries and a link to the journal page, without page numbers of their own.
$limit = $settings[$embedded ? 'recent_entries' : 'posts_per_page'];
$pages = $embedded ? 1 : max(1, (int) ceil($count / $limit));
// ?/blog/ with a trailing slash is the first page too.
$requested = $embedded || ($tokens[1] ?? '') === '' ? 1 : $tokens[1];
$npage = min($pages, gjallarblog_id($requested));
$offset = ($npage - 1) * $limit;
$result = gjallarblog_query(
    'SELECT id,date,header,text FROM ' .
        Gjallarblog_Table .
        ' ORDER BY date DESC,id DESC LIMIT ' .
        $offset .
        ',' .
        $limit
);
$rows = [];
while ($row = pwg_db_fetch_assoc($result))
{
    $row['date'] = gjallarblog_date(strtotime($row['date']), $settings['date_format']);
    $row['header'] = gjallarblog_plain_title($row['header']);
    if ($ExDesc['state'] === 'active')
    {
        $row['header'] = get_user_language_desc($row['header']);
    }
    $text = gjallarblog_render_body($row['text']);
    $excerpt = $settings['excerpts'] ? gjallarblog_excerpt($text, $settings['excerpt_words']) : null;
    $row['text'] = gjallarblog_add_directions(gjallarblog_add_image_sizes($excerpt ?? $text, !$rows));
    // Only a shortened entry gets a link below it; the title always leads to the entry's own page.
    $row['more'] = '';
    if ($excerpt !== null)
    {
        $row['more'] = $settings['more_label'] !== '' ? $settings['more_label'] : l10n('Read more');
    }
    $rows[] = $row;
}
if (!$embedded)
{
    $page['gjallarblog_canonical'] = get_root_url() . 'index.php?/blog' . ($npage > 1 ? '/' . $npage : '');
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
}
$template->assign([
    'row' => $rows,
    'npage' => $npage,
    'pages' => $pages,
    'pagi' => gjallarblog_page_links($npage, $pages),
    'show_date' => $settings['show_date'],
    'show_on_main_page' => $settings['show_on_main_page'],
    'GB_EMBEDDED' => $embedded,
    'GB_MORE' => $embedded && $count > $limit,
    'GB_NAME' => $settings['blog_name'],
    'GB_DESCRIPTION' => $settings['blog_description']
]);
gjallarblog_assign_edit_link();
$template->set_filename('gjallarblog_list', __DIR__ . '/template/blog.tpl');
$template->func_combine_css(['path' => Gjallarblog_PATH . 'posts.css', 'version' => GJALLARBLOG_VERSION]);
// BEGIN, not END: Bootstrap Darkroom prints END below its empty content box, leaving a gap above the journal.
$slot = 'PLUGIN_INDEX_CONTENT_BEGIN';
if ($embedded)
{
    $placement = $settings[($tokens[0] ?? '') === 'category' ? 'album_display' : 'home_display'];
    $slot = $placement === 'after' ? 'PLUGIN_INDEX_CONTENT_AFTER' : 'PLUGIN_INDEX_CONTENT_BEFORE';
}
$template->concat(gjallarblog_slot($slot), $template->parse('gjallarblog_list', true));
