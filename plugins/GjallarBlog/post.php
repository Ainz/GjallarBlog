<?php
// GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');
$id = gjallarblog_id($tokens[2] ?? null);
$row = pwg_db_fetch_assoc(
    gjallarblog_query('SELECT id,date,header,text FROM ' . Gjallarblog_Table . ' WHERE id=' . $id)
);
if (!$row)
{
    page_not_found(l10n('This journal entry does not exist.'));
    return;
}
$settings = $page['gjallarblog'];
$npage = gjallarblog_entry_page($id, $settings['posts_per_page']);
$dateSql = pwg_db_real_escape_string($row['date']);
$older = pwg_db_fetch_assoc(
    gjallarblog_query(
        'SELECT id FROM ' .
            Gjallarblog_Table .
            " WHERE (date<'$dateSql' OR (date='$dateSql' AND id<$id)) ORDER BY date DESC,id DESC LIMIT 1"
    )
);
$newer = pwg_db_fetch_assoc(
    gjallarblog_query(
        'SELECT id FROM ' .
            Gjallarblog_Table .
            " WHERE (date>'$dateSql' OR (date='$dateSql' AND id>$id)) ORDER BY date ASC,id ASC LIMIT 1"
    )
);
$row['date'] = gjallarblog_date(strtotime($row['date']), $settings['date_format']);
$row['header'] = gjallarblog_plain_title($row['header']);
if ($ExDesc['state'] === 'active')
{
    $row['header'] = get_user_language_desc($row['header']);
}
$row['text'] = gjallarblog_add_directions(
    gjallarblog_add_image_sizes(gjallarblog_render_body($row['text']), true)
);
$page['gjallarblog_canonical'] = get_root_url() . 'index.php?/blog/id/' . $id;
$page['title'] = gjallarblog_escape($row['header']);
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
$template->assign([
    'row' => $row,
    'npage' => $npage,
    'older' => $older,
    'newer' => $newer,
    'show_date' => $settings['show_date'],
    'show_on_main_page' => false,
    'GB_BACK_LABEL' => l10n('Back to %s', $settings['blog_name'])
]);
gjallarblog_assign_edit_link($id);
$template->set_filename('gjallarblog_post', __DIR__ . '/template/post.tpl');
$template->func_combine_css(['path' => Gjallarblog_PATH . 'posts.css', 'version' => GJALLARBLOG_VERSION]);
$template->concat(gjallarblog_slot('PLUGIN_INDEX_CONTENT_BEGIN'), $template->parse('gjallarblog_post', true));
