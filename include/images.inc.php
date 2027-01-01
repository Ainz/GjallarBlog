<?php
// GjallarBlog - Copyright (C) 2024-2027 Rikard Malmborg / CONRAM.IT
// License: GPL version 2 or later. Authors, credits and contact: see main.inc.php.

defined('PHPWG_ROOT_PATH') or die('Hacking attempt!');

// Where uploaded images are kept, how they are deleted, and the move from the place where versions up to 1.0.0 kept them.
// During an update the functions of the old version are still loaded. So this file uses only Piwigo's functions
// and its own, and the names of its functions must not exist in an older version.

/** Uploaded images cannot be made again, so they are in Piwigo's folder for persistent files. */
function gjallarblog_image_directory(): string
{
    return PHPWG_ROOT_PATH . PWG_LOCAL_DIR . 'GjallarBlog/media';
}

/** Up to 1.0.0 the images were in Piwigo's cache folder, up to 0.06-beta.22 with the name in lowercase. */
function gjallarblog_old_image_directories(): array
{
    return [PHPWG_ROOT_PATH . '_data/GjallarBlog/media', PHPWG_ROOT_PATH . '_data/gjallarblog/media'];
}

function gjallarblog_is_image_name($name): bool
{
    return is_string($name) && preg_match('/^[a-f0-9]{32}\.(?:jpg|png|webp)$/D', $name) === 1;
}

/** The file of an image, also while it is still in the old place; null if it is in neither. */
function gjallarblog_image_file($filename): ?string
{
    if (!gjallarblog_is_image_name($filename))
    {
        return null;
    }
    foreach (array_merge([gjallarblog_image_directory()], gjallarblog_old_image_directories()) as $directory)
    {
        if (is_file($directory . '/' . $filename))
        {
            return $directory . '/' . $filename;
        }
    }
    return null;
}

/** The names of all images in this journal's table. */
function gjallarblog_image_names(): array
{
    global $prefixeTable;
    $names = query2array('SELECT filename FROM ' . $prefixeTable . 'gjallarblog_media', null, 'filename');
    return array_values(array_filter($names, 'gjallarblog_is_image_name'));
}

/**
 * This journal's images in the old place, as path => file name.
 * Galleries that share Piwigo's files shared that folder too, so files that are not in the table are left alone.
 */
function gjallarblog_old_images(): array
{
    $images = [];
    clearstatcache();
    $directories = array_filter(gjallarblog_old_image_directories(), 'is_dir');
    foreach ($directories ? gjallarblog_image_names() : [] as $filename)
    {
        foreach ($directories as $directory)
        {
            if (is_file($directory . '/' . $filename))
            {
                $images[$directory . '/' . $filename] = $filename;
            }
        }
    }
    return $images;
}

/** Creates the image folder if needed. Visitors get the images through the plugin, not from the folder itself. */
function gjallarblog_prepare_image_directory(): void
{
    $directory = gjallarblog_image_directory();
    if (!mkgetdir($directory, MKGETDIR_DEFAULT & ~MKGETDIR_DIE_ON_ERROR))
    {
        throw new RuntimeException(l10n('The image folder could not be created. Check gallery permissions.'));
    }
    $denyFile = $directory . '/.htaccess';
    if (!is_file($denyFile) && @file_put_contents($denyFile, "Require all denied\n", LOCK_EX) === false)
    {
        throw new RuntimeException(l10n('The image folder could not be protected from direct access.'));
    }
}

/**
 * Moves this journal's images from the old place. An old file is deleted only when its copy has the same content.
 * Can stop at any point, and goes on the next time. Returns how many images are still only in the old place.
 */
function gjallarblog_move_images(float $seconds = 10): int
{
    $start = microtime(true);
    $images = gjallarblog_old_images();
    if ($images)
    {
        try
        {
            gjallarblog_prepare_image_directory();
        }
        catch (RuntimeException $error)
        {
            return count($images);
        }
    }
    foreach ($images as $path => $filename)
    {
        if (microtime(true) - $start > $seconds)
        {
            break;
        }
        if (gjallarblog_copy_image($path, gjallarblog_image_directory() . '/' . $filename))
        {
            @unlink($path);
        }
    }
    gjallarblog_remove_old_image_directories();
    clearstatcache();
    $waiting = array_filter(
        gjallarblog_old_images(),
        fn($filename) => !is_file(gjallarblog_image_directory() . '/' . $filename)
    );
    return count(array_unique($waiting));
}

function gjallarblog_copy_image(string $from, string $to): bool
{
    $hash = @hash_file('sha256', $from);
    if ($hash === false)
    {
        return false;
    }
    if (is_file($to) && @hash_file('sha256', $to) === $hash)
    {
        return true;
    }
    // A half-finished copy never gets the image's name.
    $temporary = dirname($to) . '/.' . bin2hex(random_bytes(16)) . '.tmp';
    if (@copy($from, $temporary) && @hash_file('sha256', $temporary) === $hash && @rename($temporary, $to))
    {
        @chmod($to, 0644);
        return true;
    }
    @unlink($temporary);
    return false;
}

/** Deletes the old folders when nothing but our own access rule is left in them. */
function gjallarblog_remove_old_image_directories(): void
{
    foreach (gjallarblog_old_image_directories() as $directory)
    {
        $names = is_dir($directory) ? @scandir($directory) : false;
        if ($names !== false && !array_diff($names, ['.', '..', '.htaccess']))
        {
            @unlink($directory . '/.htaccess');
            @rmdir($directory);
        }
        // rmdir only deletes an empty folder, so files from elsewhere are safe.
        if (!is_dir($directory) && is_dir(dirname($directory)))
        {
            @rmdir(dirname($directory));
        }
    }
}

/** Deletes all images of this journal. Files that the plugin did not create stay, with their folder. */
function gjallarblog_delete_images(): void
{
    foreach (array_keys(gjallarblog_old_images()) as $path)
    {
        @unlink($path);
    }
    gjallarblog_remove_old_image_directories();
    $directory = gjallarblog_image_directory();
    foreach (is_dir($directory) ? scandir($directory) : [] as $name)
    {
        // Images, and temporary files from interrupted uploads and moves.
        if (gjallarblog_is_image_name($name) || preg_match('/^\.[a-f0-9]{32}\.tmp$/D', $name))
        {
            @unlink($directory . '/' . $name);
        }
    }
    if (is_dir($directory) && !array_diff(scandir($directory), ['.', '..', '.htaccess', 'index.htm']))
    {
        @unlink($directory . '/.htaccess');
        @unlink($directory . '/index.htm');
        @rmdir($directory);
        @rmdir(dirname($directory));
    }
}
