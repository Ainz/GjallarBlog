<p align="center">
  <img src="gjallarblog-logo.png" width="180" alt="The GjallarBlog logo">
</p>

<h1 align="center">GjallarBlog</h1>

<p align="center">
  <b>A journal for your <a href="https://piwigo.org">Piwigo</a> photo gallery.</b><br>
  News and stories with pictures, on a page of their own or beside your albums.
</p>

<p align="center">
  <a href="https://www.gallery.conram.com/index.php?/blog">See it live</a> ·
  <a href="#installation">Installation</a> ·
  <a href="#writing-entries">Writing entries</a> ·
  <a href="CHANGELOG.md">Changelog</a> ·
  <a href="https://github.com/Ainz/GjallarBlog/issues">Report a fault</a>
</p>

![A journal page in the theme Bootstrap Darkroom: an entry with a title, a date and a large picture](docs/screenshots/journal.jpg)

**Status:** 0.99beta is the current version, a test version that runs on the maintainer's gallery. It is not released as a package yet. The [latest released package](https://github.com/Ainz/GjallarBlog/releases), 0.04-alpha.1, is much older. The [changelog](CHANGELOG.md) describes every version.

## What it does

- Write entries in a visual editor, with headings, lists, tables, quotes, code, links, images and text alignment. The HTML source is one click away.
- Paste or upload PNG, JPEG and WebP images. Large photos are made smaller in the browser first.
- Date entries back in time, in one of four date formats.
- Show full entries, or excerpts with a "Read more" link in your own words.
- Follow the gallery's theme and language. There are ten languages: English, Chinese (simplified), Spanish, Arabic, French, Portuguese, Russian, German, Indonesian and Japanese.
- Keep entries, images and settings when the plugin is removed, unless a webmaster chooses to erase them.

| Write | Set up | Light or dark, as in Piwigo |
|---|---|---|
| ![The visual editor with its toolbar, an entry and pictures on a line](docs/screenshots/editor.png) | ![The Layout tab in Piwigo's light administration theme](docs/screenshots/layout.png) | ![The Layout tab in Piwigo's dark administration theme](docs/screenshots/layout-dark.png) |

## Requirements

- Piwigo 16 or 17. The current version was tested on Piwigo 16.5.0 and on a prerelease of Piwigo 17. Older versions passed tests on Piwigo 15 and 16; see [Compatibility](#compatibility).
- A PHP version that your Piwigo supports, with the extensions `mysqli` and `mbstring`. Image uploads also need GD with WebP support.

## Installation

1. Get the package `GjallarBlog-<version>.zip`. Published packages are under [Releases](https://github.com/Ainz/GjallarBlog/releases). GitHub's green "Code" button gives you the source instead, with documentation and tools that a gallery does not need, in a folder with another name.
2. Unpack it and upload the folder `GjallarBlog/` to `plugins/` on your server.
3. In Piwigo, open Plugins and activate **GjallarBlog**.
4. On the Options tab, set the name and description of the journal. On the Layout tab, choose what is shown where.
5. Write entries on the Entries tab. The journal is at `index.php?/blog`.

A new installation shows the journal only on its own page. You can also show the latest one to five entries above or below the albums, separately for the home page and for album pages.

The journal has its own block in Piwigo's menu. Show or hide it under Options → Menu link, and move it in Configuration → Menus.

## Updating

**From 0.23beta or later**

1. Delete the folder `plugins/GjallarBlog/` on the server.
2. Upload the new folder `GjallarBlog/`.

Do not use the Removal tab for this, and do not uninstall the plugin. Entries, images and settings are stored elsewhere and stay.

Delete the folder first because some upload programs do not shorten a file when the new one is smaller. The end of the old file then stays behind. This happened with 0.94beta, and the journal stopped with a parse error until the folder was deleted and uploaded again.

**From 0.06-beta.22 or earlier, including the published alphas**

The plugin folder was called `gjallarblog` then, so Piwigo sees a new plugin. Do this once:

1. Back up the database.
2. Delete the folder `plugins/gjallarblog/` on the server. Do not use the Removal tab with permanent erasure.
3. Upload the folder `GjallarBlog/` to `plugins/`.
4. Activate GjallarBlog under Plugins, on the Deactivated tab.

Entries, images, settings and the position in the menu are taken over. The image folder is renamed to `_data/GjallarBlog/`; the database tables keep their names.

Entries from the first alpha may contain scripts, embedded content or inline styles. The journal no longer shows these. After settings have been saved in a newer version, going back to 0.1.0-alpha.1 requires the backup.

**When you update Piwigo itself**

Updating Piwigo from 16 to 17 deactivates GjallarBlog, as it does other plugins that do not come with Piwigo. Activate it again under Plugins afterwards. Until then, the address of the journal shows the gallery's home page. Entries and settings are kept.

## Writing entries

A title has up to **255 characters** and an entry up to **50,000 characters of HTML**, tags included. The editor counts them as you type, and the server checks both. If something is wrong, your text is kept.

**The editor.** The text looks as it does in the journal. The toolbar has undo and redo, paragraph and heading styles, code blocks, bold, italic, underline, strikethrough, inline code, links, images, tables, quotes, alignment, lists and lines. When the caret is in a table, buttons appear for adding and deleting rows and columns. **Edit HTML** shows the source, and the browser remembers which view you used last. Without JavaScript, the plain HTML field remains.

Piwigo comes without a text editor, so the plugin has its own, written for GjallarBlog without third-party code. It offers only what the journal keeps when saving: no fonts or colours, and no text flowing around images. Unsupported HTML is listed below the editor before you save. Opening an entry never changes it, and pasted text is reduced to the supported formatting.

**Images.** Paste them from the clipboard or select a file. An image is inserted at once, centred and at medium width. Click it to select it, then choose **Image layout** to change its placement, size, alternative text, caption or link, or to remove it. "Inline with text" puts it on the line, also several on the same line.

Photos above the server's file limit, 16 megapixels or 12,000 pixels on a side are first reduced to at most 2560 pixels on the longest side. The journal does not keep the original. The server checks every image and stores it again without its embedded data, such as the place where a photo was taken.

**Date and time.** An entry can have any date in the past, but not in the future. The date and the time have separate fields; the time is typed, in the 24-hour or 12-hour format chosen on the Layout tab. The time is that of the gallery server. Public pages show the date only.

**Publishing.** **Preview** shows the filtered entry without saving it. **Publish entry** and **Save changes** make it public at once; there are no drafts. The browser warns before you leave a page with unsaved text. Deleting an entry needs a ticked box and a confirmation.

**Add/Edit.** Administrators see this link at the top right of the journal. It opens the Entries tab or, on the page of a single entry, that entry.

## How entries are shown

**Excerpts.** Entries are listed in full. On the Layout tab you can choose excerpts instead: the first image and the first 10 to 500 words, with a link to the entry. The number of words alone decides. An entry with no more words than the limit is shown exactly as written, without a link. Words in tables and captions count too. Longer entries are shown without their tables and further images. In Chinese and Japanese, two characters count as one word. The link says "Read more" in the visitor's language, unless you enter a text of your own.

**Width.** Entries are at most 72 characters of the theme's font wide, about 620 to 660 pixels in the themes measured. Full-width images fill the same column, and everything shrinks on smaller screens. To change it, set `max-width` for `.gjallarblog-post .post_description` in your theme's own CSS.

**Themes.** The journal takes its colours and fonts from the theme. One exception: links inside entries are always underlined, because in some themes they look like ordinary text.

**Languages.** The journal follows the language that the visitor has in Piwigo. In a language without a translation it appears in English, except for words that Piwigo itself translates. Text in Arabic, Hebrew and other right-to-left languages starts from the right, also inside an entry in English.

## Compatibility

| Tested | Result |
|---|---|
| Piwigo 16.5.0, PHP 8.4.29, MariaDB 11.4.14 | The maintainer's own gallery, where finished builds are checked |
| Piwigo 16.5.0, PHP 8.3.6, MariaDB 11.4 | Test gallery for the builds since December 2026 |
| Piwigo 17.0.0RC2, a prerelease, code of 30 December 2026, PHP 8.3, MariaDB 11.4 | A new installation, and a gallery updated from Piwigo 16.5.0. Entries and settings were kept |
| Piwigo 15.7.0 with PHP 8.2 and 8.3; Piwigo 16.4.0 with PHP 8.2 to 8.5 | Passed with 0.06-beta.1 in October 2026, not repeated since |

Themes tried with 0.95beta or 0.96beta: Modus, Bootstrap Darkroom, Elegant, Smart Pocket, OS_glass_dark_2, Pure_autumn, Wipi and Luciano. The journal works in all of them. Elegant, Pure_autumn, OS_glass_dark_2 and Wipi are wider than a phone screen on every page of the gallery, with or without the journal.

Not tested: Safari, screen readers and MySQL. [Validation](docs/VALIDATION.md) has the results for each version.

## Security and data

Only gallery administrators can write entries and change settings. Every change needs Piwigo's security token. Titles and form values are escaped, and all input is checked.

Entries are filtered through a list of allowed HTML when they are saved, previewed and shown, using HTML Purifier. It removes scripts, event attributes, inline styles, embedded content and unsafe addresses. Even so, make only people you trust administrators.

**Entries are as public as the gallery.** Restrictions on albums do not hide journal entries. Hiding the menu link does not make the journal private.

To back up the journal, save the tables `<prefix>gjallarblog` and `<prefix>gjallarblog_media`, the entry `gjallarblog` in Piwigo's configuration table, and the folder `_data/GjallarBlog/media/`.

## Removing the plugin

Deactivating or uninstalling the plugin in Piwigo keeps entries, images and settings. If you install it again, they are back.

The Removal tab, for webmasters only, deletes the plugin folder. It shows how many entries and images there are and lets you choose:

- **Keep** entries, images and settings. This is the default.
- **Erase** them permanently. You must type `GjallarBlog` and tick a box. The data is erased only after the plugin folder has been deleted.

If the server does not allow Piwigo to delete the folder, the server's administrator has to do it.

## Known limitations

- One journal per gallery, without categories.
- No drafts, no future dates, and no separate role for authors.
- No text flow around images, and no colours, fonts or video.
- Excerpts leave out tables, so the text can refer to a table that is only on the entry's own page.
- All translations except English are awaiting review by fluent readers.
- No RSS feed of its own. The old address `index.php?/blog/feed` leads to Piwigo's feed, which does not contain journal entries.
- No automatic import from Evil_Blog; its data is neither changed nor removed. See the [migration assessment](docs/LEGACY-MIGRATION.md).
- Working together with ExtendedDescription is prepared but not tested.
- There has been no independent security review.

## Development

The repository is laid out like the plugin folder in Piwigo: `main.inc.php` and the other PHP files at the top, with `include/`, `language/` and `template/`. Tests and build tools are in `tools/`, documentation is in `docs/`; neither is part of the package.

`python tools/build-package.py` checks the source and creates `dist/GjallarBlog-<version>.zip`. It needs Python 3 and PHP. The [release process](docs/VERSIONING.md#release-process) describes every step.

To add a language:

1. Copy `language/en_UK/` and name the copy after Piwigo's language code, such as `it_IT`.
2. Translate `description.txt` and the right-hand texts in `plugin.lang.php`.
3. Add the code to `gjallarblog_languages()` in `include/functions.inc.php`, and to `tools/test-languages.php`, which reports missing texts.

Report faults under [GitHub issues](https://github.com/Ainz/GjallarBlog/issues). Please report security problems privately to the maintainer, dev@conram.it, before writing about them in public.

## Documentation

- [Changelog](CHANGELOG.md): what changed in each version
- [Release notes](docs/RELEASE-NOTES.md): the current version in short
- [Decision log](docs/DECISIONS.md): what was decided, and why
- [Build history](docs/BUILDS.md): every package with its checksum
- [Validation](docs/VALIDATION.md): what was tested, and what was not
- [Versioning](docs/VERSIONING.md): version numbers and the release process
- [Attribution and licensing](NOTICE.md), [origin of the code](docs/UPSTREAM.md) and [migration from Evil_Blog](docs/LEGACY-MIGRATION.md)

## Credits and license

GjallarBlog is developed and maintained by Rikard Malmborg (Ainz), [conram.it](https://www.conram.it). It derives from **Evil_Blog by EvilKant** and keeps its Git history. Piwigo's translators contributed to it.

**Human direction and extensive testing:** Rikard Malmborg set the goals, made the design decisions and tested the plugin on a live Piwigo gallery. Claude (Anthropic) wrote most of the current code under that direction, with additional review and input by ChatGPT (OpenAI).


GNU General Public License, version 2 or (at your option) any later version. See [LICENSE](LICENSE) and [NOTICE.md](NOTICE.md).
