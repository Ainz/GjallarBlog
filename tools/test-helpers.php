<?php
if (PHP_SAPI !== 'cli') exit;
// Isolated helper tests: no gallery/database is loaded.
define('PHPWG_ROOT_PATH', './');
function bad_request($message) { throw new InvalidArgumentException($message); }
$pluginRoot = $argv[1] ?? dirname(__DIR__);
require $pluginRoot.'/include/functions.inc.php';
$checks = 0;
function verify($ok, $message) { global $checks; if (!$ok) throw new RuntimeException($message); ++$checks; }
foreach (['1', '2147483647'] as $id) verify(gjallarblog_id($id) === (int) $id, 'Valid ID');
foreach ([0, -1, '01', '1 OR 1=1', '2147483648', [], null, '1.0'] as $id) {
    try { gjallarblog_id($id); throw new RuntimeException('Invalid ID accepted'); }
    catch (InvalidArgumentException $e) { ++$checks; }
}
verify(gjallarblog_settings('broken') === gjallarblog_defaults(), 'Malformed configuration fallback');
verify(gjallarblog_settings(serialize((object) ['blog_name'=>'wrong'])) === gjallarblog_defaults(), 'Objects are not configuration arrays');
$settings = gjallarblog_settings(['blog_name'=>str_repeat('北', 100), 'posts_per_page'=>999, 'recent_entries'=>9, 'show_number'=>true]);
verify(mb_check_encoding($settings['blog_name'], 'UTF-8') && mb_strlen($settings['blog_name'],'UTF-8') <= 255, 'UTF-8 truncation remains valid');
verify($settings['posts_per_page'] === 999 && $settings['recent_entries'] === 5, 'Only the latest entries are bounded to five');
verify(gjallarblog_settings(['posts_per_page'=>4])['recent_entries'] === 4, 'One number of older versions applies to both settings');
verify(gjallarblog_settings(['home_display'=>'before'])['home_display'] === 'before' && gjallarblog_defaults()['home_display'] === 'hidden', 'New galleries start with the journal page only');
verify(!isset($settings['show_number']), 'The old entry-number setting is dropped');
verify($settings['date_format'] === 'j F Y', 'Unsupported legacy date format falls back to localized default');
verify(gjallarblog_escape('<script>"&') === '&lt;script&gt;&quot;&amp;', 'HTML context escaped');
verify(gjallarblog_plain_title('<H2>News</H2> &amp; notes') === 'News & notes', 'Title formatting is removed while text and entities are preserved');
verify(count(gjallarblog_page_links(50000, 100000)) <= 11, 'Pagination memory bounded');
verify(gjallarblog_page_links(1, 1) === [1], 'Single page navigation');
verify(gjallarblog_page_links(1, 6) === [1, 2, 3, 4, 5, 6] && gjallarblog_page_links(6, 6) === [1, 2, 3, 4, 5, 6], 'One missing page is shown');
verify(gjallarblog_page_links(1, 7) === [1, 2, 3, 4, null, 7], 'A larger gap is marked');
verify(gjallarblog_page_links(10, 20) === [1, null, 7, 8, 9, 10, 11, 12, 13, null, 20], 'Gaps on both sides are marked');
verify(gjallarblog_excerpt('<p>One two <b>three</b>.</p>', 3) === null, 'A short entry has no excerpt');
verify(gjallarblog_excerpt('<p>One – two <b>three four</b> five.</p>', 3) === '<p>One – two <b>three…</b></p>', 'Excerpt ends after the last word and closes its elements');
verify(gjallarblog_excerpt('<p>One</p><h2>Two three</h2><p>four</p>', 1) === '<p>One…</p>', 'No empty blocks after the end');
verify(gjallarblog_excerpt('<ul><li>One</li><li>Two<br />three &amp; four</li></ul>', 3) === '<ul><li>One</li><li>Two<br />three…</li></ul>', 'Lists and line breaks');
verify(gjallarblog_excerpt('<p>One idea. Two</p>', 2) === '<p>One idea…</p>' && gjallarblog_excerpt('<p>One AT&amp; two</p>', 2) === '<p>One AT&amp;…</p>', 'No full stop before the ellipsis, entities stay whole');
verify(gjallarblog_excerpt('<p>One two.</p><h2>Where the road ends</h2><p>x</p>', 4) === '<p>One two.</p>' && gjallarblog_excerpt('<h2>Where the road</h2><p>x</p>', 2) === '<h2>Where the…</h2>', 'An excerpt does not end in a heading, unless it has nothing else');
verify(gjallarblog_add_directions('<p>One</p><p>مرحبا</p><p>5</p><table><tr><td>مرحبا</td></tr></table>') === '<p>One</p><p dir="rtl">مرحبا</p><p>5</p><table><tr><td>مرحبا</td></tr></table>', 'Text after the first gets its own direction, tables do not');
verify(gjallarblog_add_directions('<p>One</p><ul><li>مرحبا (marhaban), Arabic</li></ul>') === '<p>One</p><ul><li dir="ltr">مرحبا (marhaban), Arabic</li></ul>', 'Most letters decide the direction');
verify(gjallarblog_excerpt('<p>一二三四五六</p>', 2) === '<p>一二三四…</p>', 'Two Chinese characters count as one word');
$figure = '<figure class="gb-image"><a href="x"><img src="a" alt="a &gt; b" /></a><figcaption>By me</figcaption></figure>';
verify(gjallarblog_excerpt('<p>One two</p>'.$figure.$figure.'<p>three</p>', 2) === $figure.'<p>One two…</p>', 'First image with its caption on top');
verify(gjallarblog_excerpt('<p>One two</p>'.$figure, 2) === null && gjallarblog_excerpt('<p>One two</p>'.$figure, 3) === null, 'No excerpt when only a caption is over the limit and nothing is left out');
verify(gjallarblog_excerpt('<p>One two</p>'.$figure.$figure, 2) === $figure.'<p>One two</p>' && gjallarblog_excerpt('<p>One two</p>'.$figure.'<table><tr><td>x</td></tr></table>', 2) === $figure.'<p>One two</p>', 'A second image or a table left out still makes an excerpt');
verify(gjallarblog_excerpt('<p>One</p>'.$figure, 5) === null, 'One image and few words are shown in full');
verify(gjallarblog_excerpt('<p>One</p>'.$figure.$figure.'<table><tr><td>x y</td></tr></table>', 10) === null, 'Up to the limit an entry keeps all images and tables');
verify(gjallarblog_excerpt('<p>One</p><table><tr><td>a b c d e</td></tr></table>', 5) === '<p>One</p>', 'Words in tables count');
verify(gjallarblog_excerpt('<p>a b c d – e</p>', 5) === null && gjallarblog_excerpt('<p>a b c d – e f</p>', 5) === '<p>a b c d – e…</p>', 'Exactly the limit is not shortened, one word more is');
verify(gjallarblog_excerpt('<p>A <img class="gb-image--inline" src="i" alt="" /> b c</p>', 2) === '<p>A <img class="gb-image--inline" src="i" alt="" /> b…</p>', 'Inline images stay in their line');
verify(gjallarblog_settings(['excerpt_words'=>9999])['excerpt_words'] === 500 && gjallarblog_settings([])['excerpts'] === false, 'Excerpts are off by default and bounded');
verify(gjallarblog_parse_post_date('2000-02-29T12:34') === '2000-02-29 12:34:00', 'Parse historical date using gallery timezone');
verify(gjallarblog_parse_post_date('2023-02-29T12:34') === false, 'Reject impossible calendar date');
verify(gjallarblog_parse_post_date(date('Y-m-d\\TH:i', time()+86400)) === false, 'Reject future publication time');
verify(gjallarblog_parse_post_date(['2020-01-01T12:00']) === false, 'Reject array-shaped publication date');
foreach (['14:30'=>'14:30','1430'=>'14:30','9.05'=>'09:05','00:00'=>'00:00','2:30 PM'=>'14:30','12 am'=>'00:00','12:15 p.m.'=>'12:15'] as $typed=>$time) {
    verify(gjallarblog_parse_time((string)$typed) === $time, "Read typed time $typed");
}
foreach (['24:00','12:60','13:00 PM','0:30 AM','14','noon',"14:30\n<b>",'',['14:30']] as $typed) verify(gjallarblog_parse_time($typed) === false, 'Reject invalid time');
verify(gjallarblog_parse_time('2:30','12') === false && gjallarblog_parse_time('14:30','12') === '14:30', 'With the 12-hour clock, an hour that could be AM or PM needs it');
verify(gjallarblog_settings(['time_format'=>'x'])['time_format'] === '24' && gjallarblog_settings(['time_format'=>'12'])['time_format'] === '12', 'Time format falls back to 24-hour');
verify(str_contains(gjallarblog_sanitize_html('<figure class="gb-image gb-image--center gb-image--medium"><img src="index.php?/blog/media/'.str_repeat('a',32).'.png" alt="Ship"><figcaption>Caption</figcaption></figure>'), '<figure class="gb-image gb-image--center gb-image--medium">'), 'Allow controlled image layout classes and captions');
verify(!str_contains(gjallarblog_sanitize_html('<figure class="gb-image dangerous"><img src="x" alt="a"></figure>'), 'dangerous'), 'Strip unapproved image layout classes');
function l10n($text, ...$values) { return vsprintf($text, $values); }
$_POST['field'] = "\xff"; $inputErrors = [];
verify(gjallarblog_input('field', 'Field', 100, $inputErrors) === '' && isset($inputErrors['field']), 'Reject invalid UTF-8');
$_POST['field'] = ['array']; $inputErrors = [];
verify(gjallarblog_input('field', 'Field', 100, $inputErrors) === '' && isset($inputErrors['field']), 'Reject array-shaped text');
$limit = gjallarblog_upload_limit();
verify($limit > 0 && $limit <= 10*1024*1024, 'Upload limit stays within the plugin maximum');
function format_date($date, $show) { return 'Piwigo date'; }
$user = ['language'=>'en_UK'];
verify(gjallarblog_date(mktime(12, 0, 0, 10, 22, 2026)) === '22 October 2026', 'British date in English [UK]');
$user = ['language'=>'fr_FR'];
verify(gjallarblog_date(time()) === 'Piwigo date', 'Other languages use the date text of Piwigo');
verify(gjallarblog_date(mktime(12, 0, 0, 10, 22, 2026), 'Y-m-d') === '2026-10-22', 'Fixed date formats do not depend on the language');
echo "PASS: $checks helper checks on PHP ".PHP_VERSION."\n";
