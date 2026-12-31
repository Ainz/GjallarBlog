<?php
if (PHP_SAPI !== 'cli') exit;
// Every text the plugin shows must have a line in the maintained language files, and no unused lines may remain.
$root = ($argv[1] ?? dirname(__DIR__));
// The Settings page lists the same languages.
preg_match_all("/'([a-z]{2}_[A-Z]{2})'\s*=>\s*'/", file_get_contents($root.'/include/functions.inc.php'), $listed);
$maintained = $listed[1];
$used = [];
foreach (array_merge(glob($root.'/*.php'), glob($root.'/include/*.php')) as $path) {
    preg_match_all("/l10n\(\s*'((?:[^'\\\\]|\\\\.)*)'/u", file_get_contents($path), $matches);
    foreach ($matches[1] as $key) $used[stripslashes($key)] = true;
}
foreach (glob($root.'/template/*.tpl') as $path) {
    $template = file_get_contents($path);
    preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'\|translate/u", $template, $direct);
    preg_match_all("/=>'([^']*)'/u", $template, $options); // Labels in {foreach} option lists.
    foreach (array_merge($direct[1], $options[1]) as $key) $used[stripslashes($key)] = true;
}
// Chosen by a condition inside one l10n() call in manage.inc.php.
$used += ['Entry updated.' => true, 'Entry published.' => true];
$errors = [];
foreach (array_diff(array_map('basename', glob($root.'/language/*')), $maintained) as $extra) $errors[] = "Unmaintained language folder or file: $extra";
foreach ($maintained as $code) {
    $lang = [];
    include $root.'/language/'.$code.'/plugin.lang.php';
    foreach (array_diff_key($used, $lang) as $key => $unused) $errors[] = "$code misses: $key";
    foreach (array_diff_key($lang, $used) as $key => $unused) $errors[] = "$code has an unused line: $key";
    foreach ($lang as $key => $text) {
        if (substr_count($key, '%s') !== substr_count($text, '%s')) $errors[] = "$code has different %s placeholders: $key";
    }
}
if ($errors) { fwrite(STDERR, implode("\n", $errors)."\n"); exit(1); }
echo 'PASS: '.count($used).' texts covered in '.implode(' and ', $maintained).".\n";
