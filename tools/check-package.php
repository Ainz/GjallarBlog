<?php
if (PHP_SAPI !== 'cli') exit;
// Static validation; never loads plugin code.
$repoRoot = dirname(__DIR__);
$root = $repoRoot;
$errors = [];
require_once __DIR__.'/version.php';
$required = ['main.inc.php','maintain.class.php','admin.php','manage.inc.php','template/manage.tpl','template/menubar_gjallarblog.tpl','config.inc.php','template/layout.tpl','template/options.tpl','template/header.tpl','template/intro.tpl','remove.inc.php','template/remove.tpl','blog.php','template/blog.tpl','post.php','template/post.tpl','feed.php','index.php','admin.css','editor.js','visual-editor.js','template/icons.tpl','template/edit_link.tpl','template/editor.tpl','posts.css','COPYING.txt','LICENSE.txt','include/functions.inc.php','language/en_UK/plugin.lang.php'];
foreach ($required as $path) if (!is_file($root.'/'.$path)) $errors[] = 'Missing runtime file: '.$path;
$repoRequired = ['LICENSE','NOTICE.md','README.md','CHANGELOG.md','docs/RELEASE-NOTES.md'];
foreach ($repoRequired as $path) if (!is_file($repoRoot.'/'.$path)) $errors[] = 'Missing repository file: '.$path;
$main = file_get_contents($root.'/main.inc.php');
if (!preg_match('/^Plugin Name: GjallarBlog\r?$/m', $main)) $errors[] = 'Wrong plugin name';
try {
    $version = gjallarblog_release_version($root);
    foreach (['README.md','docs/RELEASE-NOTES.md'] as $doc) {
        if (!str_contains(file_get_contents($repoRoot.'/'.$doc), $version)) $errors[] = 'Current version missing from '.$doc;
    }
    if (!str_contains(file_get_contents($repoRoot.'/CHANGELOG.md'), '## '.$version.' —')) $errors[] = 'Current changelog entry missing';
} catch (RuntimeException $error) { $errors[] = $error->getMessage(); }
if (isset($version) && !str_contains($main, "define('GJALLARBLOG_VERSION', '".$version."');")) $errors[] = 'GJALLARBLOG_VERSION differs from the Version header';
if (!preg_match('~^Plugin URI: https://piwigo\.org/ext/extension_view\.php\?eid=1149\r?$~m', $main)) $errors[] = 'Plugin URI is not the page of GjallarBlog on piwigo.org';
if (preg_match('/^\d+\t/m', file_get_contents($root.'/admin.css'))) $errors[] = 'Copied CSS line numbers';
// The credit block belongs in every build: in full in main.inc.php, with the current version, and as a notice in our other files.
if (isset($version)) {
    $credits = str_replace('{version}', $version, rtrim(file_get_contents(__DIR__.'/credits.txt')));
    $block = "/*\n * ".str_replace("\n", "\n * ", $credits)."\n */\n";
    if (substr_count(str_replace("\r\n", "\n", $main), $block) !== 1) $errors[] = 'Credit block in main.inc.php differs from tools/credits.txt or names another version';
}
$own = array_merge(glob($root.'/*.php'), glob($root.'/include/*.php'), glob($root.'/template/*.tpl'), glob($root.'/*.css'), glob($root.'/*.js'));
foreach ($own as $path) {
    // index.php is Piwigo's own redirect file.
    if (in_array(basename($path), ['main.inc.php', 'index.php'], true)) continue;
    $top = substr(file_get_contents($path), 0, 400);
    if (!str_contains($top, 'GjallarBlog - Copyright (C) 2024-2026 Rikard Malmborg / CONRAM.IT') || !str_contains($top, 'License: GPL version 2 or later.')) $errors[] = 'Copyright notice missing: '.substr($path, strlen($root) + 1);
}
$phpFiles = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root.'/language', FilesystemIterator::SKIP_DOTS)) as $file) {
    if ($file->isFile() && $file->getExtension() === 'php') $phpFiles[] = $file->getPathname();
}
foreach (glob($root.'/*.php') as $path) $phpFiles[] = $path;
foreach (glob($root.'/include/*.php') as $path) $phpFiles[] = $path;
foreach ($phpFiles as $path) {
    if (preg_match('/\b(?:Evil_Blog|evil_blog)\b/', str_replace('| Based on Evil_Blog by EvilKant', '', file_get_contents($path)))) $errors[] = 'Old identity: '.basename($path);
    $output = []; $code = 0;
    exec(escapeshellarg(PHP_BINARY).' -l '.escapeshellarg($path).' 2>&1', $output, $code);
    if ($code !== 0) $errors[] = implode("\n", $output);
}
foreach (glob($root.'/*.php') as $path) {
    preg_match_all('/[\'"](?:[A-Za-z0-9_\.\/-]+\/)?([a-z_]+\.tpl)[\'"]/', file_get_contents($path), $matches);
    foreach ($matches[1] as $template) if (!is_file($root.'/template/'.$template)) $errors[] = basename($path).' references missing template/'.$template;
}
if (!str_contains($main, '$prefixeTable . '.chr(39).'gjallarblog'.chr(39))) $errors[] = 'Wrong posts table identity';
if (str_contains(file_get_contents($root.'/maintain.class.php'), 'evil_blog')) $errors[] = 'Original lifecycle storage remains';
if ($errors) {fwrite(STDERR, implode("\n", $errors)."\n"); exit(1);}
echo 'PASS: runtime files, metadata, storage, template references, CSS and '.count($phpFiles)." PHP syntax checks.\n";
