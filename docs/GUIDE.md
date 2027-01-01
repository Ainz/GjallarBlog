# Guide

How to use GjallarBlog, in short. The [user manual](GjallarBlog-manual.pdf) shows every step with pictures. Installation is described in the [README](../README.md#installation), limits in [Limitations](LIMITATIONS.md).

**Contents:** [Where the journal appears](#where-the-journal-appears) · [Writing entries](#writing-entries) · [How entries are shown](#how-entries-are-shown) · [Updating](#updating) · [Security and data](#security-and-data) · [Removing the plugin](#removing-the-plugin) · [Translating](#translating)

## Where the journal appears

Set the name and description of the journal on the Options tab, and what is shown where on the Layout tab. A new installation shows the journal only on its own page. You can also show the latest one to five entries above or below the albums, separately for the home page and for album pages.

The journal has its own block in Piwigo's menu. Show or hide it under Options → Menu link, and move it in Configuration → Menus.

## Writing entries

A title has up to **255 characters** and an entry up to **50,000 characters of HTML**, tags included. The editor counts them as you type, and the server checks both. If something is wrong, your text is kept.

**The editor.** The text looks as it does in the journal. The toolbar has undo and redo, paragraph and heading styles, code blocks, bold, italic, underline, strikethrough, inline code, links, images, tables, quotes, alignment, lists and lines. When the caret is in a table, buttons appear for adding and deleting rows and columns. **Edit HTML** shows the source, and the browser remembers which view you used last. Without JavaScript, the plain HTML field remains.

Piwigo comes without a text editor, so the plugin has its own, written for GjallarBlog without third-party code. It offers only what the journal keeps when saving: no fonts or colours, and no text flowing around images. Unsupported HTML is listed below the editor before you save. Opening an entry never changes it, and pasted text is reduced to the supported formatting.

**Images.** Paste them from the clipboard or select a PNG, JPEG or WebP file. An image is inserted at once, centred and at medium width. Click it to select it, then choose **Image layout** to change its placement, size, alternative text, caption or link, or to remove it. "Inline with text" puts it on the line, also several on the same line.

Photos above the server's file limit, 16 megapixels or 12,000 pixels on a side are first reduced to at most 2560 pixels on the longest side. The journal does not keep the original. The server checks every image and stores it again without its embedded data, such as the place where a photo was taken.

**Date and time.** An entry can have any date in the past, but not in the future. The date and the time have separate fields; the time is typed, in the 24-hour or 12-hour format chosen on the Layout tab. The time is that of the gallery server. Public pages show the date only, in one of four formats.

**Publishing.** **Preview** shows the filtered entry without saving it. **Publish entry** and **Save changes** make it public at once; there are no drafts. The browser warns before you leave a page with unsaved text. Before an entry is deleted, the browser asks once and names it. Deleted entries cannot be brought back.

**Add/Edit.** Administrators see this link at the top right of the journal. It opens the Entries tab or, on the page of a single entry, that entry.

## How entries are shown

**Excerpts.** Entries are listed in full. On the Layout tab you can choose excerpts instead: the first image and the first 10 to 500 words, with a link to the entry. The number of words decides. An entry with no more words than the limit is shown exactly as written, without a link. So is a longer one when the excerpt would leave nothing out, for example when only the caption takes it over the limit. Words in tables and captions count too. Longer entries are shown without their tables and further images. In Chinese and Japanese, two characters count as one word. The link says "Read more" in the visitor's language, unless you enter a text of your own.

**Width.** Entries are at most 72 characters of the theme's font wide, about 620 to 660 pixels in the themes measured. Full-width images fill the same column, and everything shrinks on smaller screens. To change it, set `max-width` for `.gjallarblog-post .post_description` in your theme's own CSS.

**Themes.** The journal takes its colours and fonts from the theme. One exception: links inside entries are always underlined, because in some themes they look like ordinary text.

**Languages.** The journal follows the language that the visitor has in Piwigo. Ten are included: English, Chinese (simplified), Spanish, Arabic, French, Portuguese, Russian, German, Indonesian and Japanese. In a language without a translation it appears in English, except for words that Piwigo itself translates. Text in Arabic, Hebrew and other right-to-left languages starts from the right, also inside an entry in English.

## Updating

**From 1.0.0 or later**

Piwigo tells you about new versions. Install them under Plugins → Check for updates. You can also update by hand, as below.

**By hand, from 0.23beta or later**

1. Delete the folder `plugins/GjallarBlog/` on the server.
2. Upload the new folder `GjallarBlog/`.

A gallery with 0.99beta or older has to be updated by hand once, because only 1.0.0 and later know the plugin's page on piwigo.org.

Do not use Delete or Restore on Piwigo's Plugins page for this, because they [erase the journal](#removing-the-plugin). Entries, images and settings are not in the plugin's folder, so they stay.

Delete the folder first because some upload programs do not shorten a file when the new one is smaller. The end of the old file then stays behind. This happened with 0.94beta, and the journal stopped with a parse error until the folder was deleted and uploaded again.

**Images move in 1.0.1**

Up to 1.0.0, uploaded images were in `_data/GjallarBlog/`. Piwigo uses `_data/` as a cache that may be emptied at any time, and backups often leave it out. 1.0.1 moves the images to `local/GjallarBlog/`, where Piwigo keeps files that cannot be made again. This happens by itself during the update. Each image is copied and compared before the old one is deleted, and its address in your entries stays the same. Do not empty `_data/` before you have updated.

If something stops the move, the journal still shows every image, and the plugin's administration pages say how many are waiting. Reload the page, or give Piwigo write access to `local/`. To go back to 1.0.0 afterwards, move the folder `GjallarBlog` from `local/` to `_data/` yourself.

**From 0.06-beta.22 or earlier, including the published alphas**

The plugin folder was called `gjallarblog` then, so Piwigo sees a new plugin. Do this once:

1. Back up the database.
2. Delete the folder `plugins/gjallarblog/` on the server.
3. Upload the folder `GjallarBlog/` to `plugins/`.
4. Activate GjallarBlog under Plugins, on the Deactivated tab.

Entries, images, settings and the position in the menu are taken over. The images move as described above; the database tables keep their names.

Entries from the first alpha may contain scripts, embedded content or inline styles. The journal no longer shows these. After settings have been saved in a newer version, going back to 0.1.0-alpha.1 requires the backup.

**When you update Piwigo itself**

Updating Piwigo from 16 to 17 deactivates GjallarBlog, as it does other plugins that do not come with Piwigo. Activate it again under Plugins afterwards. Until then, the address of the journal shows the gallery's home page. Entries and settings are kept.

## Security and data

Only gallery administrators can write entries and change settings. Every change needs Piwigo's security token. Titles and form values are escaped, and all input is checked.

Entries are filtered through a list of allowed HTML when they are saved, previewed and shown, using HTML Purifier. It removes scripts, event attributes, inline styles, embedded content and unsafe addresses. Even so, make only people you trust administrators.

**Entries are as public as the gallery.** Restrictions on albums do not hide journal entries. Hiding the menu link does not make the journal private.

To back up the journal, save the tables `<prefix>gjallarblog` and `<prefix>gjallarblog_media`, the entry `gjallarblog` in Piwigo's configuration table, and the folder `local/GjallarBlog/media/`. Up to 1.0.0 the images were in `_data/GjallarBlog/media/`.

## Removing the plugin

GjallarBlog follows Piwigo's own rules, on Piwigo's Plugins page:

| What you do | Entries, images and settings |
|---|---|
| Deactivate the plugin, for a pause | stay |
| Update it, or replace its folder by hand | stay |
| Update Piwigo itself | stay |
| **Delete** or **Restore** (or Uninstall) | **are erased for good** |

Piwigo asks for confirmation, but its question does not mention the journal. Back up first if you may want the journal back. Files in the image folder that are not the journal's own stay where they are.

Up to 1.0.0, uninstalling kept the journal and a Removal tab could erase it. That tab is gone.

## Translating

Corrections are welcome under [GitHub issues](https://github.com/Ainz/GjallarBlog/issues). To add a language:

1. Copy `language/en_UK/` and name the copy after Piwigo's language code, such as `it_IT`.
2. Translate `description.txt` and the right-hand texts in `plugin.lang.php`.
3. Add the code to `gjallarblog_languages()` in `include/functions.inc.php`.
