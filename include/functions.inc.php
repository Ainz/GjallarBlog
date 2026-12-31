<?php
// GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

const GJALLARBLOG_TITLE_LIMIT = 255;
const GJALLARBLOG_BODY_LIMIT = 50000;
const GJALLARBLOG_PAGE_SIZE_LIMIT = 999;
// Home and album pages show full entries above or below the albums, so only a few.
const GJALLARBLOG_RECENT_LIMIT = 5;
const GJALLARBLOG_EXCERPT_LIMIT = 500;
// The Entries tab holds a complete editor for every entry on the page.
const GJALLARBLOG_ADMIN_PAGE_LIMIT = 20;

function gjallarblog_defaults()
{
    return [
        'blog_name' => 'GjallarBlog',
        'blog_description' => 'Notes from the gallery',
        'posts_per_page' => 3,
        'recent_entries' => 3,
        'show_on_main_page' => false,
        'show_on_category_page' => false,
        'show_date' => true,
        'date_format' => 'j F Y',
        'time_format' => '24',
        'menu_label' => 'Blog',
        'show_menu' => true,
        'excerpts' => false,
        'excerpt_words' => 60,
        'more_label' => '',
        'home_display' => 'hidden',
        'album_display' => 'hidden'
    ];
}

function gjallarblog_settings($stored)
{
    $value = $stored;
    if (is_string($stored))
    {
        $value = json_decode($stored, true);
        if (!is_array($value))
        {
            $value = @unserialize($stored, ['allowed_classes' => false]);
        }
    }
    $result = gjallarblog_defaults();
    if (!is_array($value))
    {
        return $result;
    }
    foreach (['blog_name', 'blog_description', 'date_format', 'menu_label'] as $key)
    {
        if (isset($value[$key]) && is_string($value[$key]) && mb_check_encoding($value[$key], 'UTF-8'))
        {
            $result[$key] = mb_substr($value[$key], 0, $key === 'date_format' ? 80 : 255, 'UTF-8');
        }
    }
    $result['blog_name'] = gjallarblog_plain_title($result['blog_name']);
    if ($result['blog_name'] === '')
    {
        $result['blog_name'] = 'GjallarBlog';
    }
    // Older releases stored a separate menu label. Use one name everywhere.
    $result['menu_label'] = $result['blog_name'];
    if (!in_array($result['date_format'], ['j F Y', 'j-M-Y', 'Y-m-d', 'd/m/Y'], true))
    {
        $result['date_format'] = 'j F Y';
    }
    if (isset($value['time_format']) && in_array($value['time_format'], ['24', '12'], true))
    {
        $result['time_format'] = $value['time_format'];
    }
    if (isset($value['more_label']) && is_string($value['more_label']) && mb_check_encoding($value['more_label'], 'UTF-8'))
    {
        $result['more_label'] = mb_substr(trim($value['more_label']), 0, 60, 'UTF-8');
    }
    if (isset($value['excerpt_words']) && is_scalar($value['excerpt_words']))
    {
        $result['excerpt_words'] = max(10, min(GJALLARBLOG_EXCERPT_LIMIT, (int) $value['excerpt_words']));
    }
    // Up to 0.24beta one number applied to the journal page and to home and album pages.
    $value['recent_entries'] ??= $value['posts_per_page'] ?? null;
    $limits = ['posts_per_page' => GJALLARBLOG_PAGE_SIZE_LIMIT, 'recent_entries' => GJALLARBLOG_RECENT_LIMIT];
    foreach ($limits as $key => $limit)
    {
        if (isset($value[$key]) && is_scalar($value[$key]) && preg_match('/^[0-9]{1,3}$/D', (string) $value[$key]))
        {
            $result[$key] = max(1, min($limit, (int) $value[$key]));
        }
    }
    foreach (['show_on_main_page', 'show_on_category_page', 'show_date', 'show_menu', 'excerpts'] as $key)
    {
        if (array_key_exists($key, $value))
        {
            $result[$key] = in_array($value[$key], [true, 1, '1', 'on'], true);
        }
    }
    foreach (['home_display' => 'show_on_main_page', 'album_display' => 'show_on_category_page'] as $key => $legacy)
    {
        $result[$key] =
            isset($value[$key]) && in_array($value[$key], ['hidden', 'before', 'after'], true)
                ? $value[$key]
                : ($result[$legacy]
                    ? 'before'
                    : 'hidden');
        $result[$legacy] = $result[$key] !== 'hidden';
    }
    if (trim($result['menu_label']) === '')
    {
        $result['menu_label'] = $result['blog_name'] ?: 'Blog';
    }
    return $result;
}

function gjallarblog_requirements_met()
{
    return function_exists('mb_check_encoding');
}

// Settings as visitors see them: ExtendedDescription language tags are resolved.
function gjallarblog_public_settings($stored)
{
    $settings = gjallarblog_settings($stored);
    if (gjallarblog_extended_description_active())
    {
        foreach (['blog_name', 'blog_description', 'more_label'] as $key)
        {
            $settings[$key] = get_user_language_desc($settings[$key]);
        }
    }
    return $settings;
}

// Only people who can open the Entries tab see the link to it. On an entry's own page it opens that entry.
function gjallarblog_assign_edit_link($id = 0)
{
    global $template;
    $address = get_root_url() . 'admin.php?page=plugin-GjallarBlog-manage' . ($id ? "&edit=$id#entry-$id" : '');
    $template->assign([
        'GB_EDIT_LINK' => is_admin() ? $address : '',
        'GB_EDIT_LINK_TEMPLATE' => __DIR__ . '/../template/edit_link.tpl'
    ]);
}

function gjallarblog_escape($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function gjallarblog_plain_title($value)
{
    $decoded = html_entity_decode((string) $value, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    return trim(strip_tags($decoded));
}

function gjallarblog_id($value)
{
    if (!is_scalar($value) || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $value) || (float) $value > 2147483647)
    {
        bad_request('Invalid blog identifier');
    }
    return (int) $value;
}

// User-correctable errors stay in the form. Limits count Unicode code points.
function gjallarblog_input($key, $label, $limit, &$errors, $required = false, $multiline = false)
{
    if (!isset($_POST[$key]) || !is_string($_POST[$key]))
    {
        $errors[$key] = l10n('%s: enter a text value.', $label);
        return '';
    }
    $value = str_replace(["\r\n", "\r"], "\n", stripslashes($_POST[$key]));
    if (!mb_check_encoding($value, 'UTF-8'))
    {
        $errors[$key] = l10n('%s: use valid Unicode text.', $label);
        return '';
    }
    if (strlen($value) > 1048576)
    {
        $errors[$key] = l10n('%s: the submitted text is too large.', $label);
        return mb_strcut($value, 0, 1048576, 'UTF-8');
    }
    $hasControl = preg_match($multiline ? '/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/' : '/[\x00-\x1F\x7F]/', $value) === 1;
    if (in_array($key, ['blog_name', 'post_header', 'edit_post_header'], true))
    {
        $value = gjallarblog_plain_title($value);
    }
    if (!$multiline)
    {
        $value = trim($value);
    }
    if ($hasControl)
    {
        $errors[$key] = l10n('%s: remove unsupported control characters.', $label);
    }
    elseif (mb_strlen($value, 'UTF-8') > $limit)
    {
        $errors[$key] = l10n('%s: use no more than %s characters.', $label, $limit);
    }
    elseif ($required && trim($value) === '')
    {
        $errors[$key] = l10n('%s is required.', $label);
    }
    return $value;
}

function gjallarblog_sanitize_html($html)
{
    static $purifier;
    if (!$purifier)
    {
        require_once __DIR__ . '/vendor/htmlpurifier/HTMLPurifier.auto.php';
        $config = HTMLPurifier_Config::createDefault();
        $config->set('Core.Encoding', 'UTF-8');
        $config->set('Cache.DefinitionImpl', null);
        $config->set(
            'HTML.Allowed',
            'p[class],br,strong,b,em,i,u,s,h2[class],h3[class],h4[class],ul,ol,li,blockquote,pre,code,hr,a[href|title],img[src|alt|width|height|title|class],figure[class],figcaption,table,caption,thead,tbody,tfoot,tr,th[colspan|rowspan|scope|class],td[colspan|rowspan|class]'
        );
        $config->set('Attr.AllowedClasses', [
            'gb-image' => true,
            'gb-image--inline' => true,
            'gb-image--left' => true,
            'gb-image--center' => true,
            'gb-image--right' => true,
            'gb-image--small' => true,
            'gb-image--medium' => true,
            'gb-image--full' => true,
            'gb-text--left' => true,
            'gb-text--center' => true,
            'gb-text--right' => true
        ]);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);
        $config->set('HTML.ForbiddenElements', [
            'script',
            'style',
            'iframe',
            'object',
            'embed',
            'form',
            'input',
            'button',
            'svg',
            'math'
        ]);
        $definition = $config->getHTMLDefinition(true);
        $definition->addElement('figure', 'Block', 'Flow', 'Common', ['class' => 'Class']);
        $definition->addElement('figcaption', 'Block', 'Flow', 'Common');
        $purifier = new HTMLPurifier($config);
    }
    return $purifier->purify($html);
}

function gjallarblog_render_body($html)
{
    if (gjallarblog_extended_description_active())
    {
        $html = get_extended_desc($html);
    }
    // Also protect old entries without rewriting their stored source on upgrade.
    return gjallarblog_sanitize_html($html);
}

/**
 * Shortens filtered HTML to a number of words, with the first large image on top.
 * The number of words decides: returns null when the entry has no more than that and is shown as written.
 * Also returns null when nothing would be left out, because a caption alone took the entry over the limit.
 */
function gjallarblog_excerpt($html, $limit)
{
    // Chinese and Japanese are written without spaces; two characters count as one word.
    $characters = '\p{Han}\p{Hiragana}\p{Katakana}';
    $word = "~[$characters]{1,2}|[^\s\x{A0}$characters]+~u";
    $isWord = fn($value) => preg_match('~[\p{L}\p{N}]~u', $value) === 1;
    // Words in tables and captions count too, because leaving them out shortens the entry.
    preg_match_all($word, preg_replace('~<[^>]*>~', ' ', $html), $all);
    if (count(array_filter($all[0], $isWord)) <= $limit)
    {
        return null;
    }
    $image = '';
    $leftOut = false;
    // Take the images on rows of their own out of the text, and tables too. Small images in a line stay.
    $text = preg_replace_callback(
        '~<figure\b.*?</figure>|<table\b.*?</table>|(?:<a [^>]*>\s*)?<img (?![^>]*gb-image--inline)[^>]*>(?:\s*</a>)?~s',
        function ($match) use (&$image, &$leftOut)
        {
            if ($image === '' && strpos($match[0], '<table') !== 0 && strpos($match[0], '<img') !== false)
            {
                $image = strpos($match[0], '<figure') === 0 ? $match[0] : '<p>' . $match[0] . '</p>';
            }
            else
            {
                $leftOut = true;
            }
            return '';
        },
        $html
    );
    if ($text === null)
    {
        return null;
    }
    $parts = preg_split('~(<[^>]*>)~', $text, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    $count = 0;
    $end = null;
    $open = [];
    $result = '';
    $beforeHeading = null;
    foreach ($parts as $part)
    {
        if ($part[0] === '<')
        {
            if ($end !== null)
            {
                continue;
            }
            if (preg_match('~^<h[2-4]\b~', $part))
            {
                $beforeHeading = [$result, $open];
            }
            $result .= $part;
            if (preg_match('~^</~', $part))
            {
                array_pop($open);
                $beforeHeading = preg_match('~^</h[2-4]>~', $part) ? null : $beforeHeading;
            }
            elseif (substr($part, -2) !== '/>' && preg_match('~^<([a-z0-9]+)~', $part, $tag))
            {
                $open[] = $tag[1];
            }
            continue;
        }
        preg_match_all($word, $part, $found, PREG_OFFSET_CAPTURE);
        foreach ($found[0] as [$value, $offset])
        {
            if (!$isWord($value))
            {
                continue;
            }
            $count++;
            if ($count === $limit)
            {
                $end = gjallarblog_excerpt_end($result . substr($part, 0, $offset + strlen($value)));
                $closing = $open;
                if ($beforeHeading !== null)
                {
                    // A heading without its text is no ending; stop before it, unless nothing comes before it.
                    [$start, $startOpen] = $beforeHeading;
                    $start = preg_replace('~(?:\s*<(h[2-4])\b[^>]*>(?:(?!</\1>).)*</\1>)+\s*$~s', '', $start) ?? $start;
                    while (preg_match('~<[a-z][a-z0-9]*>\s*$~', $start) && $startOpen)
                    {
                        $start = preg_replace('~<[a-z][a-z0-9]*>\s*$~', '', $start);
                        array_pop($startOpen);
                    }
                    if (preg_match('~[\p{L}\p{N}]~u', strip_tags($start)))
                    {
                        [$end, $closing] = [$start, $startOpen];
                    }
                }
            }
        }
        $result .= $end === null ? $part : '';
    }
    if ($count > $limit)
    {
        return $image . $end . implode('', array_map(fn($tag) => "</$tag>", array_reverse($closing)));
    }
    // Few words outside tables and captions: the remaining text fits as it is.
    return $leftOut ? $image . $text : null;
}

/**
 * Ends a shortened text with an ellipsis instead of the full stop, comma or colon after the last word.
 */
function gjallarblog_excerpt_end($text)
{
    // The semicolon of an entity such as &amp; belongs to its character.
    $marks = '(?:[.,:…。，、：；]|(?<!&amp|&lt|&gt|&quot|&#039);)+';
    return (preg_replace('~' . $marks . '([\'"”’»)\]]*)$~u', '$1', $text) ?? $text) . '…';
}

/**
 * Lets each paragraph, heading, list item and quotation start from the side of its own language.
 * Most of its letters decide, so an English line about an Arabic word stays an English line.
 * The text that comes first decides the direction of the whole entry and stays unmarked.
 * Only the output changes, not the stored entry. The visual editor does the same in directions().
 */
function gjallarblog_add_directions($html)
{
    $parts = preg_split('~(<[^>]*>)~', $html, -1, PREG_SPLIT_DELIM_CAPTURE | PREG_SPLIT_NO_EMPTY);
    $open = [];
    $first = null;
    foreach ($parts as $index => $part)
    {
        if (preg_match('~^</([a-z0-9]+)~', $part))
        {
            array_pop($open);
        }
        elseif (preg_match('~^<([a-z0-9]+)~', $part, $tag))
        {
            if (substr($part, -2) !== '/>')
            {
                $open[$index] = $tag[1];
            }
        }
        elseif ($letters = preg_match_all('~\p{L}~u', $text = html_entity_decode($part, ENT_QUOTES | ENT_HTML5, 'UTF-8')))
        {
            $fromRight = preg_match_all('~(?=\p{L})[\p{Arabic}\p{Hebrew}\p{Syriac}\p{Thaana}\p{Nko}]~u', $text);
            $find = fn($names) => array_keys(array_intersect($open, $names));
            $quotes = $find(['blockquote']);
            $items = $find(['li']);
            $texts = $find(['p', 'h2', 'h3', 'h4', 'figcaption']);
            $block = $find(['table', 'pre']) ? false : $quotes[0] ?? (end($items) ?: end($texts));
            // Keys are positions in $parts; the first tag has position 0.
            $first ??= $block === false ? -1 : $block;
            if ($block !== false && $block !== $first)
            {
                $marked[$block] = ($marked[$block] ?? 0) + 2 * $fromRight - $letters;
            }
        }
    }
    foreach ($marked ?? [] as $index => $balance)
    {
        $parts[$index] = substr($parts[$index], 0, -1) . ($balance > 0 ? ' dir="rtl">' : ' dir="ltr">');
    }
    return implode('', $parts);
}

/**
 * Tells the browser the size of each image, so that the text does not move while images load.
 * Only the output changes, not the stored entry.
 */
function gjallarblog_add_image_sizes($html, $isFirst = false)
{
    return preg_replace_callback(
        '~<img ([^>]*?)\s*/?>~',
        function ($match) use (&$isFirst)
        {
            $attributes = $match[1];
            $hasSize = preg_match('~\bwidth="\d+"~', $attributes) && preg_match('~\bheight="\d+"~', $attributes);
            if (!$hasSize && !preg_match('~\b(?:width|height)="~', $attributes))
            {
                preg_match('~\bsrc="([^"]*)"~', $attributes, $source);
                $path = gjallarblog_local_image(html_entity_decode($source[1] ?? '', ENT_QUOTES, 'UTF-8'));
                $size = $path === null ? false : @getimagesize($path);
                if ($size && $size[0] > 0 && $size[1] > 0)
                {
                    $attributes .= ' width="' . $size[0] . '" height="' . $size[1] . '"';
                    $hasSize = true;
                }
            }
            // The first image on a page is probably visible at once, so it is not delayed.
            if ($hasSize && !$isFirst)
            {
                $attributes .= ' loading="lazy"';
            }
            $isFirst = false;
            return '<img ' . $attributes . ' />';
        },
        $html
    ) ?? $html;
}

/** The file of an uploaded journal image or a resized gallery photo, or null for any other address. */
function gjallarblog_local_image($address)
{
    $address = preg_replace('~^https?:~', '', $address);
    $gallery = preg_replace('~^https?:~', '', get_absolute_root_url());
    if (strpos($address, $gallery) === 0)
    {
        $address = substr($address, strlen($gallery));
    }
    $address = preg_replace('~^\./~', '', $address);
    if (preg_match('~^(?:index\.php)?\?/blog/media/([a-f0-9]{32})$~D', $address, $token))
    {
        return gjallarblog_media_path($token[1]);
    }
    if (!preg_match('~^_data/i/[^?#]+\.(?:jpe?g|png|webp|gif)$~Di', $address))
    {
        return null;
    }
    $directory = realpath(PHPWG_ROOT_PATH . '_data/i');
    $path = realpath(PHPWG_ROOT_PATH . rawurldecode($address));
    return $directory !== false && $path !== false && strpos($path, $directory . DIRECTORY_SEPARATOR) === 0
        ? $path
        : null;
}

function gjallarblog_extended_description_active()
{
    global $pwg_loaded_plugins;
    return isset($pwg_loaded_plugins['ExtendedDescription']) &&
        function_exists('get_extended_desc') &&
        function_exists('get_user_language_desc');
}

function gjallarblog_page_links($current, $last)
{
    // The first, the last and three pages on either side. Null stands for a gap of two or more pages.
    $numbers = array_merge([1], range(max(1, $current - 3), min($last, $current + 3)), [$last]);
    $links = [];
    $previous = 0;
    foreach (array_unique($numbers) as $number)
    {
        if ($number - $previous === 2)
        {
            $links[] = $number - 1;
        }
        elseif ($number - $previous > 2)
        {
            $links[] = null;
        }
        $links[] = $number;
        $previous = $number;
    }
    return $links;
}

function gjallarblog_entry_page($id, $perPage)
{
    $row = pwg_db_fetch_assoc(gjallarblog_query('SELECT date FROM ' . Gjallarblog_Table . ' WHERE id=' . (int) $id));
    if (!$row)
    {
        return 1;
    }
    $date = pwg_db_real_escape_string($row['date']);
    [$ahead] = pwg_db_fetch_row(
        gjallarblog_query(
            'SELECT COUNT(*) FROM ' .
                Gjallarblog_Table .
                " WHERE date>'$date' OR (date='$date' AND id>" .
                (int) $id .
                ')'
        )
    );
    return 1 + (int) floor($ahead / $perPage);
}

function gjallarblog_date($timestamp, $format = 'j F Y')
{
    global $user;
    // Piwigo asks PHP for "en_UK", which is not a standard code, and so gets American dates for English [UK].
    if ($format === 'j F Y' && ($user['language'] ?? '') !== 'en_UK')
    {
        return strip_tags(format_date(date('Y-m-d H:i:s', $timestamp), ['day', 'month', 'year']));
    }
    if ($format === 'j-M-Y')
    {
        // PHP only knows the English short names, so the language files carry the twelve names in order.
        $months = explode(' ', l10n('Jan Feb Mar Apr May Jun Jul Aug Sep Oct Nov Dec'));
        return date('j', $timestamp) . '-' . $months[date('n', $timestamp) - 1] . '-' . date('Y', $timestamp);
    }
    return date($format, $timestamp);
}

function gjallarblog_time($timestamp, $format = '24')
{
    return date($format === '12' ? 'g:i A' : 'H:i', $timestamp);
}

// Reads a typed time such as 14:30, 14.30, 1430 or 2:30 PM. Returns H:i, or false when it is invalid or unclear.
function gjallarblog_parse_time($value, $format = '24')
{
    if (!is_string($value))
    {
        return false;
    }
    $value = trim($value);
    if (preg_match('/^(\d{1,2})(?:[:.]?(\d{2}))?\s*([ap])\.?m\.?$/Di', $value, $match))
    {
        $hour = (int) $match[1];
        $minute = (int) $match[2];
        if ($hour < 1 || $hour > 12 || $minute > 59)
        {
            return false;
        }
        return sprintf('%02d:%02d', ($hour % 12) + (strtolower($match[3]) === 'p' ? 12 : 0), $minute);
    }
    if (!preg_match('/^(\d{1,2})[:.]?(\d{2})$/D', $value, $match))
    {
        return false;
    }
    $hour = (int) $match[1];
    $minute = (int) $match[2];
    if ($hour > 23 || $minute > 59)
    {
        return false;
    }
    // With the 12-hour setting, 2:30 alone could be night or afternoon.
    if ($format === '12' && $hour >= 1 && $hour <= 12)
    {
        return false;
    }
    return sprintf('%02d:%02d', $hour, $minute);
}

function gjallarblog_flash_redirect($message, $url)
{
    $_SESSION['gjallarblog_notice'] = $message;
    if (ob_get_length() !== false)
    {
        ob_clean();
    }
    header('Location: ' . html_entity_decode($url, ENT_QUOTES, 'UTF-8'), true, 303);
    exit();
}

/** The logo with the version, author and links beside it, shown above the title of the administration page. */
function gjallarblog_admin_header()
{
    global $template;
    $template->assign([
        'GB_LOGO' => get_root_url() . 'plugins/' . basename(Gjallarblog_PATH) . '/gjallarblog-logo.png',
        'GB_VERSION' => GJALLARBLOG_VERSION,
        'GB_ADMIN_THEME' => userprefs_get_param('admin_theme', 'clear') === 'roma' ? 'roma' : 'clear'
    ]);
    $template->set_filename('gjallarblog_header', __DIR__ . '/../template/header.tpl');
    $template->assign('GB_HEADER', $template->parse('gjallarblog_header', true));
    $template->set_prefilter('admin', 'gjallarblog_admin_prefilter');
}

/** Piwigo's page has no place for plugins above the title, so its template gets one while our pages are shown. */
function gjallarblog_admin_prefilter($source)
{
    $place = strpos($source, '<h1>') === false ? '{$ADMIN_CONTENT}' : '<h1>';
    return str_replace($place, '{$GB_HEADER}' . $place, $source);
}
function gjallarblog_admin_assign($values)
{
    global $template;
    $notice = $_SESSION['gjallarblog_notice'] ?? '';
    unset($_SESSION['gjallarblog_notice']);
    $template->assign(
        array_merge(
            [
                'GB_NOTICE' => $notice,
                'GB_ERRORS' => [],
                'GB_PREVIEW' => '',
                'GB_ADMIN_THEME' => userprefs_get_param('admin_theme', 'clear') === 'roma' ? 'roma' : 'clear',
                'GB_TITLE_LIMIT' => GJALLARBLOG_TITLE_LIMIT,
                'GB_BODY_LIMIT' => GJALLARBLOG_BODY_LIMIT,
                'GB_UPLOAD_LIMIT' => gjallarblog_upload_limit(),
                'GB_UNSAVED' => false,
                'GB_TODAY' => date('Y-m-d'),
                'GB_EDITOR_TEMPLATE' => __DIR__ . '/../template/editor.tpl',
                'GB_INTRO_TEMPLATE' => __DIR__ . '/../template/intro.tpl',
                'GB_ICON_TEMPLATE' => __DIR__ . '/../template/icons.tpl',
                'PWG_TOKEN' => get_pwg_token()
            ],
            $values
        )
    );
}

function gjallarblog_preview_document($title, $body)
{
    return '<!doctype html><html><head><meta charset="utf-8"><meta http-equiv="Content-Security-Policy" content="default-src &#39;none&#39;; img-src http: https:; style-src &#39;unsafe-inline&#39;; base-uri &#39;none&#39;; form-action &#39;none&#39;"><style>body{font:16px/1.7 system-ui,sans-serif;color:#202124;background:#fff;max-width:72ch;padding:20px;margin:auto;overflow-wrap:anywhere}img{max-width:100%;height:auto}figure.gb-image{box-sizing:border-box;max-width:100%;margin:1.25em 0}figure.gb-image img{display:block;width:100%;height:auto;border-radius:4px}figure.gb-image.gb-image--small{width:35%}figure.gb-image.gb-image--medium{width:65%}figure.gb-image.gb-image--full{width:100%}figure.gb-image.gb-image--center{margin-left:auto;margin-right:auto}figure.gb-image.gb-image--right{margin-left:auto}figure.gb-image figcaption{font-size:.9em;opacity:.8;margin-top:.4em}img.gb-image--inline{display:inline-block;width:auto;max-width:min(12em,40%);height:auto;vertical-align:middle;margin:0 .25em}.gb-text--left{text-align:left}.gb-text--center{text-align:center}.gb-text--right{text-align:right}blockquote{margin:1em 0;padding:.25em 1em;border-inline-start:3px solid #888;opacity:.9}:is(ul,ol){padding:0;padding-inline-start:2em}:is(ul,ol):dir(ltr)>li:dir(rtl){margin-left:-2em;margin-right:2em}:is(ul,ol):dir(rtl)>li:dir(ltr){margin-left:2em;margin-right:-2em}code{font-family:ui-monospace,SFMono-Regular,Consolas,monospace;background:#f1f1f1;padding:.1em .3em}pre{max-width:100%;white-space:pre-wrap;padding:.85em 1em;border:1px solid #888;background:#f6f6f6}pre code{background:none;padding:0}hr{border:0;border-top:1px solid #888;margin:1.5em 0}table{display:block;max-width:100%;overflow-x:auto;border-collapse:collapse}td,th{border:1px solid #888;padding:.4em}td,th,td code,th code{overflow-wrap:normal}@media(max-width:600px){figure.gb-image.gb-image--small,figure.gb-image.gb-image--medium{width:100%}}</style></head><body><h1 dir="auto">' .
        gjallarblog_escape($title) .
        '</h1><div dir="auto">' .
        gjallarblog_add_directions($body) .
        '</div></body></html>';
}

function gjallarblog_media_directory()
{
    return rtrim(PHPWG_ROOT_PATH, '/\\') .
        DIRECTORY_SEPARATOR .
        '_data' .
        DIRECTORY_SEPARATOR .
        'GjallarBlog' .
        DIRECTORY_SEPARATOR .
        'media';
}

function gjallarblog_media_url($token)
{
    return get_root_url() . 'index.php?/blog/media/' . rawurlencode($token);
}

function gjallarblog_media_path($token)
{
    if (!is_string($token) || !preg_match('/^[a-f0-9]{32}$/D', $token))
    {
        return null;
    }
    $token = pwg_db_real_escape_string($token);
    $row = pwg_db_fetch_assoc(
        gjallarblog_query('SELECT filename FROM ' . Gjallarblog_Media_Table . " WHERE token='$token'")
    );
    $filename = $row['filename'] ?? '';
    if (!preg_match('/^[a-f0-9]{32}\\.(?:jpg|png|webp)$/D', $filename))
    {
        return null;
    }
    $directory = realpath(gjallarblog_media_directory());
    $path = $directory === false ? false : realpath($directory . DIRECTORY_SEPARATOR . $filename);
    if ($path === false || strpos($path, $directory . DIRECTORY_SEPARATOR) !== 0 || !is_file($path))
    {
        return null;
    }
    return $path;
}

function gjallarblog_serve_media($token)
{
    $path = gjallarblog_media_path($token);
    if ($path === null)
    {
        page_not_found(l10n('This journal image does not exist.'));
    }
    $filename = basename($path);
    $mime = ['jpg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'][
        pathinfo($filename, PATHINFO_EXTENSION)
    ];
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . (string) filesize($path));
    header('X-Content-Type-Options: nosniff');
    header('Content-Disposition: inline; filename="' . $filename . '"');
    header('Cache-Control: private, max-age=3600');
    readfile($path);
    exit();
}

function gjallarblog_media_files()
{
    $dir = gjallarblog_media_directory();
    if (!is_dir($dir))
    {
        return [];
    }
    $files = [];
    foreach (new DirectoryIterator($dir) as $file)
    {
        if ($file->isFile() && preg_match('/^[a-f0-9]{32}\\.(?:jpg|png|webp)$/D', $file->getFilename()))
        {
            $files[] = $file->getFilename();
        }
    }
    return $files;
}

// What an erased journal still leaves in the gallery: its place in the saved menu order and the folder around the images.
function gjallarblog_remove_leftovers(): bool
{
    global $conf;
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
    $directory = dirname(gjallarblog_media_directory());
    clearstatcache();
    // rmdir only deletes an empty folder, so files from elsewhere are safe.
    return !is_dir($directory) || @rmdir($directory);
}

function gjallarblog_parse_post_date($value)
{
    if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/D', $value))
    {
        return false;
    }
    $zone = new DateTimeZone(date_default_timezone_get());
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i', $value, $zone);
    $issues = DateTimeImmutable::getLastErrors();
    if (
        !$date ||
        ($issues && ($issues['warning_count'] || $issues['error_count'])) ||
        $date->format('Y-m-d\\TH:i') !== $value ||
        $date > new DateTimeImmutable('now', $zone)
    ) {
        return false;
    }
    return $date->format('Y-m-d H:i:s');
}

// Largest image the plugin and this server's PHP settings both accept, in bytes.
function gjallarblog_upload_limit()
{
    $limit = 10 * 1024 * 1024;
    foreach (['upload_max_filesize' => 0, 'post_max_size' => 65536] as $name => $formOverhead)
    {
        $value = trim((string) ini_get($name));
        $bytes = (int) $value * (['k' => 1024, 'm' => 1048576, 'g' => 1073741824][strtolower(substr($value, -1))] ?? 1);
        if ($bytes > 0)
        {
            $limit = min($limit, max(1, $bytes - $formOverhead));
        }
    }
    return $limit;
}

function gjallarblog_insert_media($file)
{
    $maxBytes = 10 * 1024 * 1024;
    if (
        !is_array($file) ||
        !isset($file['error'], $file['tmp_name'], $file['size']) ||
        $file['error'] !== UPLOAD_ERR_OK ||
        !is_uploaded_file($file['tmp_name'])
    ) {
        throw new RuntimeException(l10n('The image could not be uploaded. Try a smaller PNG, JPEG or WebP image.'));
    }
    if ((int) $file['size'] < 1 || (int) $file['size'] > $maxBytes)
    {
        throw new RuntimeException(l10n('Images must be 10 MB or smaller.'));
    }
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);
    $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $image = @getimagesize($file['tmp_name']);
    if (
        !isset($extensions[$mime]) ||
        !$image ||
        (int) $image[0] < 1 ||
        (int) $image[1] < 1 ||
        (int) $image[0] > 12000 ||
        (int) $image[1] > 12000 ||
        (int) $image[0] * (int) $image[1] > 16000000
    ) {
        throw new RuntimeException(
            l10n('This image format or size is not supported. Use PNG, JPEG or WebP up to 16 megapixels.')
        );
    }
    if (!function_exists('imagecreatefromstring') || ($mime === 'image/webp' && !function_exists('imagewebp')))
    {
        throw new RuntimeException(l10n('The gallery image library cannot safely process this image format.'));
    }
    $dir = gjallarblog_media_directory();
    if (!is_dir($dir) && !@mkdir($dir, 0755, true) && !is_dir($dir))
    {
        throw new RuntimeException(l10n('The image folder could not be created. Check gallery permissions.'));
    }
    $denyFile = $dir . DIRECTORY_SEPARATOR . '.htaccess';
    if (!is_file($denyFile) && @file_put_contents($denyFile, "Require all denied\n", LOCK_EX) === false)
    {
        throw new RuntimeException(l10n('The image folder could not be protected from direct access.'));
    }
    $filename = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
    $temporary = $dir . DIRECTORY_SEPARATOR . '.' . bin2hex(random_bytes(16)) . '.tmp';
    $bytes = @file_get_contents($file['tmp_name']);
    $picture = $bytes === false ? false : @imagecreatefromstring($bytes);
    unset($bytes);
    if (!$picture)
    {
        throw new RuntimeException(l10n('The image could not be decoded safely.'));
    }
    if ($mime === 'image/jpeg' && function_exists('exif_read_data'))
    {
        $exif = @exif_read_data($file['tmp_name']);
        $orientation = (int) ($exif['Orientation'] ?? 1);
        if ($orientation === 2)
        {
            imageflip($picture, IMG_FLIP_HORIZONTAL);
        }
        elseif ($orientation === 3)
        {
            $picture = imagerotate($picture, 180, 0);
        }
        elseif ($orientation === 4)
        {
            imageflip($picture, IMG_FLIP_VERTICAL);
        }
        elseif ($orientation === 5)
        {
            $picture = imagerotate($picture, -90, 0);
            if ($picture)
            {
                imageflip($picture, IMG_FLIP_HORIZONTAL);
            }
        }
        elseif ($orientation === 6)
        {
            $picture = imagerotate($picture, -90, 0);
        }
        elseif ($orientation === 7)
        {
            $picture = imagerotate($picture, 90, 0);
            if ($picture)
            {
                imageflip($picture, IMG_FLIP_HORIZONTAL);
            }
        }
        elseif ($orientation === 8)
        {
            $picture = imagerotate($picture, 90, 0);
        }
        if (!$picture)
        {
            throw new RuntimeException(l10n('The image orientation could not be corrected.'));
        }
    }
    if ($mime !== 'image/jpeg')
    {
        imagesavealpha($picture, true);
    }
    $saved =
        $mime === 'image/jpeg'
            ? @imagejpeg($picture, $temporary, 90)
            : ($mime === 'image/png'
                ? @imagepng($picture, $temporary, 6)
                : @imagewebp($picture, $temporary, 88));
    if (!$saved || !@rename($temporary, $dir . DIRECTORY_SEPARATOR . $filename))
    {
        @unlink($temporary);
        throw new RuntimeException(l10n('The image could not be saved. Check gallery permissions.'));
    }
    @chmod($dir . DIRECTORY_SEPARATOR . $filename, 0644);
    $token = bin2hex(random_bytes(16));
    try
    {
        $escapedFilename = pwg_db_real_escape_string($filename);
        gjallarblog_query(
            'INSERT INTO ' .
                Gjallarblog_Media_Table .
                " (token,filename,created_at) VALUES ('$token','$escapedFilename',NOW())"
        );
    }
    catch (Throwable $error)
    {
        @unlink($dir . DIRECTORY_SEPARATOR . $filename);
        throw $error;
    }
    return $token;
}

function gjallarblog_remove_media()
{
    $dir = gjallarblog_media_directory();
    if (!is_dir($dir))
    {
        return true;
    }
    if (!gjallarblog_media_removable())
    {
        return false;
    }
    foreach (array_diff(scandir($dir), ['.', '..']) as $name)
    {
        if (!@unlink($dir . DIRECTORY_SEPARATOR . $name))
        {
            return false;
        }
    }
    return @rmdir($dir);
}

// Checked before the plugin folder is deleted, because the images cannot be erased from this screen afterwards.
function gjallarblog_media_removable()
{
    $dir = gjallarblog_media_directory();
    if (!is_dir($dir))
    {
        return true;
    }
    $names = @scandir($dir);
    if ($names === false || !is_writable($dir) || !is_writable(dirname($dir)))
    {
        return false;
    }
    foreach (array_diff($names, ['.', '..']) as $name)
    {
        // Our own files: the access rule, images, and temporary files from interrupted uploads.
        $known =
            $name === '.htaccess' ||
            preg_match('/^(?:[a-f0-9]{32}\\.(?:jpg|png|webp)|\\.[a-f0-9]{32}\\.tmp)$/D', $name);
        if (!$known || !is_file($dir . DIRECTORY_SEPARATOR . $name))
        {
            return false;
        }
    }
    return true;
}

function gjallarblog_cleanup_orphan_media()
{
    $result = gjallarblog_query(
        'SELECT token,filename FROM ' . Gjallarblog_Media_Table . ' WHERE created_at < DATE_SUB(NOW(), INTERVAL 1 DAY)'
    );
    $directory = gjallarblog_media_directory();
    while ($row = pwg_db_fetch_assoc($result))
    {
        $token = pwg_db_real_escape_string($row['token']);
        [$references] = pwg_db_fetch_row(
            gjallarblog_query(
                'SELECT COUNT(*) FROM ' . Gjallarblog_Table . " WHERE LOCATE('?/blog/media/$token', text)>0"
            )
        );
        if ((int) $references > 0)
        {
            continue;
        }
        $filename = $row['filename'];
        if (!preg_match('/^[a-f0-9]{32}\\.(?:jpg|png|webp)$/D', $filename))
        {
            continue;
        }
        $path = $directory . DIRECTORY_SEPARATOR . $filename;
        if (is_file($path) && !@unlink($path))
        {
            continue;
        }
        gjallarblog_query('DELETE FROM ' . Gjallarblog_Media_Table . " WHERE token='$token'");
    }
}

function gjallarblog_query($sql, &$insertId = null)
{
    global $mysqli;
    $previous = $mysqli->character_set_name();
    if ($previous !== 'utf8mb4')
    {
        $mysqli->set_charset('utf8mb4');
    }
    try
    {
        $result = pwg_query($sql);
        $insertId = (int) $mysqli->insert_id;
        return $result;
    }
    finally
    {
        if ($previous !== 'utf8mb4')
        {
            $mysqli->set_charset($previous);
        }
    }
}

// Phones can get another theme than the one in the account.
function gjallarblog_active_theme(): string
{
    global $conf, $user;
    return (string) (mobile_theme() ? $conf['mobile_theme'] : $user['theme'] ?? '');
}

// Smart Pocket has none of Piwigo's plugin slots; its only free place is CONTENT, below the albums.
function gjallarblog_slot(string $slot): string
{
    return gjallarblog_active_theme() === 'smartpocket' ? 'CONTENT' : $slot;
}

// Every folder in language/ is listed here, with the name and variant that Piwigo's Languages page shows.
function gjallarblog_languages(): array
{
    return [
        'en_UK' => 'English [UK]',
        'de_DE' => 'Deutsch [DE]',
        'es_ES' => 'Español [ES]',
        'fr_FR' => 'Français [FR]',
        'id_ID' => 'Bahasa Indonesia [ID]',
        'pt_PT' => 'Português [PT]',
        'ru_RU' => 'Русский [RU]',
        'ar_SA' => 'العربية [AR]',
        'zh_CN' => '简体中文 [CN]',
        'ja_JP' => '日本語 [JP]'
    ];
}

// Chinese is left out, because its variants use different scripts.
function gjallarblog_related_language(string $language): ?string
{
    $prefix = substr($language, 0, 3);
    if ($prefix === 'zh_')
    {
        return null;
    }
    foreach (gjallarblog_languages() as $code => $name)
    {
        if (substr($code, 0, 3) === $prefix)
        {
            return $code;
        }
    }
    return null;
}
