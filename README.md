# GjallarBlog

A journal plugin for Piwigo, developed and maintained by Rikard Malmborg (Ainz) and derived from **Evil_Blog by EvilKant**, with contributions from Piwigo translators. The original Git history is preserved.

**Release status:** 0.95beta is the current local test version. It has excerpts, ten languages and settings on two tabs. The latest published package is 0.04-alpha.1. The [changelog](CHANGELOG.md) describes every version.

## Installation

1. For normal installation, download the latest published package from [Releases](https://github.com/Ainz/piwigo/releases). Version 0.95beta is a local test version and is not published.
2. Extract its single `GjallarBlog/` directory into your gallery's `plugins/` directory. Use this release ZIP rather than GitHub's source archive.
3. In Piwigo Administration → Plugins, install and activate **GjallarBlog**.
4. Set the journal name and description on the Options tab, and what is shown where on the Layout tab. The journal always has its own page. You can also show the latest one to five entries above or below the albums, separately for the home page and for album pages.
5. Create entries using the plugin's Entries tab. The journal is available at `?/blog`. RSS belongs to Piwigo; the plugin has no separate feed link.

The Blog menu block uses Piwigo's menu manager. Reorder or hide it in Administration → Configuration → Menus. One plain-text Journal name controls the menu item, journal heading and entry return links; the active theme styles those labels. Use Options → Menu link to show or hide the link, and the menu manager to position it. Removal options have a separate tab.

## Repository layout

The installable plugin source is in [`plugins/GjallarBlog/`](plugins/GjallarBlog/), matching the directory a gallery owner installs under Piwigo's `plugins/` folder. It contains `main.inc.php`, plugin PHP files, and `include/`, `language/` and `template/` directories. This follows Piwigo's [plugin development guide](https://github.com/Piwigo/Piwigo/wiki/Plugin-developpement) and [Skeleton plugin structure](https://github.com/Piwigo/Piwigo-Skeleton), which describe the plugin root and its common subfolders. Piwigo's [plugin documentation](https://doc.piwigo.org/piwigo-plugins/) explains installation, activation and configuration for gallery owners. Repository documentation and portable development checks stay outside `plugins/GjallarBlog/`. GitHub's source archive is not an installable plugin package; a release package places this folder under one `GjallarBlog/` directory.

## Versioning

Versions before 1.0.0 are `0.NN`, with `beta` attached for test versions, for example `0.91beta`. Every build gets a higher number; 0.30 to 0.90 were skipped. **1.0.0** is the first full release. From then on, versions are `release.major.minor`. The metadata version, tag (`v` prefix), package filename and release title share the same version string.

Earlier versions keep their names: `0.1.0-alpha.1` to `0.04-alpha.1` on GitHub and the unpublished betas up to `0.06-beta.22`, which is followed by `0.23beta`. See [versioning and upgrade verification](docs/VERSIONING.md) and the [changelog](CHANGELOG.md).

## Compatibility

Historical validation: **Piwigo 15.7.0 with PHP 8.2.35/8.3.36**, and **Piwigo 16.4.0 with PHP 8.2.35/8.3.36/8.4.27/8.5.12**. Beta.1 passed 51 integration, 30 helper and 84 usability/security checks in each combination; version comparison and upgrade checks passed on Piwigo 15 and 16. The maintainer's own gallery runs Piwigo 16.5.0, PHP 8.4.29, MariaDB 11.4.14 and GD 2.3.3. PHP requires `mysqli` and `mbstring`, in addition to the requirements of the selected Piwigo version. See [validation](docs/VALIDATION.md) for per-combination results and limits.

The historical beta matrix targets Piwigo 15 and 16; only exact combinations with passing results in [validation](docs/VALIDATION.md) are claimed as tested. Piwigo 16.5.0 is the current stable test target. A clean installation of 0.23beta also passed the main tests on the prerelease Piwigo 17.0.0RC2; upgrading a gallery from Piwigo 16 to 17 is untested. Other combinations remain unverified. MariaDB 11.4 is the test database; MySQL and other database versions are unverified.

PHP 8.2–8.5 compatibility is a development target where the underlying Piwigo release supports it, not a blanket support claim. Use currently maintained PHP and Piwigo releases. See [PHP support](https://www.php.net/supported-versions.php).

## Security and data behavior

Only gallery administrators can manage entries and settings. Changes require Piwigo CSRF tokens. Titles and form values are escaped; identifiers, pagination, UTF-8 and input sizes are validated.

**Post bodies are filtered through an HTML allowlist on save, preview and public display.** HTML Purifier removes scripts, event attributes, inline styles, active embeds and unsupported URL schemes. Existing stored bodies are not rewritten on upgrade; their displayed output is filtered. Editing and saving an older entry persists the filtered content. Do not grant administrator access to untrusted authors. There is no public submission, dedicated author role, private-post permission model, or draft workflow. Published journal posts are public when the gallery permits public access; album restrictions do not make journal entries private.

Disabling or uninstalling the plugin preserves its posts, settings and image files. Reinstalling reconnects to the post and media records. Back up the `<prefix>gjallarblog` and `<prefix>gjallarblog_media` tables, `gjallarblog` configuration entry and `_data/GjallarBlog/media/` directory. The Removal tab shows the current entry count and offers verified folder removal. Keeping data is the default. Only a webmaster can remove the plugin through this screen. Erasure additionally requires typing `GjallarBlog` and checking confirmation; data is erased only after successful folder removal. Piwigo’s plugin-manager delete action preserves journal data for reinstalling. Use the Removal tab for the counted choice between keeping it or erasing it. Read-only installations must be removed by the server administrator.

## Writing entries

Titles accept **255 characters** and content accepts **10,000 characters of HTML source**, including tags. The editor shows live counters and the server enforces both limits. Characters mean Unicode code points; a combined emoji or accented character can contain more than one. Line endings are normalized. Text is retained when ordinary validation fails.

Entries are written in a visual editor that shows the text as the journal does. Its toolbar has undo and redo, paragraph and heading styles, code blocks, bold, italic, underline, strikethrough, inline code, links, images, tables, quotes, alignment, lists and lines. While the caret is in a table, buttons appear to add and delete rows and columns. Click an image to select it, then choose **Image layout** to change its placement, size, alternative text, caption or link, or remove it. **Edit HTML** shows the source of the entry; the browser remembers which view you used last.

Piwigo itself comes without a text editor, so the plugin has its own, written for GjallarBlog without third-party code. It offers only formatting that the journal keeps when saving: there are no fonts or colours, and text does not flow around images. HTML that the journal does not support is listed below the editor before you save. Opening an entry never changes it, and pasted text is reduced to the supported formatting. Without JavaScript the plain HTML field remains.

Where entries are listed, the journal shows them in full. On the Layout tab you can choose excerpts instead: the first image and the first 10 to 500 words, with a link to the entry. The number of words alone decides: an entry with no more words than the limit is shown exactly as written, with all its images and tables and without a link. Words in tables and captions count too. In longer entries, tables and further images are left out. The title always leads to the entry's own page. In Chinese and Japanese, two characters count as one word. The link says "Read more" in the visitor's language unless you enter a text of your own.

Administrators see an **Add/Edit** link at the top right of the journal, which opens the Entries tab. On the page of a single entry it opens that entry.

Entries are at most 72 characters of the theme's font wide. That is about 620 to 660 pixels in the themes measured; full-width images fill the same column, and everything shrinks on smaller screens. To change it, set `max-width` for `.gjallarblog-post .post_description` in your theme's own CSS.

**Preview** shows filtered content without saving it; **Publish entry** and **Save changes** make entries public immediately. Drafts are not available. A browser warning helps prevent accidental navigation away from changed forms.

Successful saves return to the saved entry on its actual list page. Deletion has a separate confirmation checkbox and names the entry in the browser confirmation.

Entries support a gallery-timezone publication date for historical republishing; future dates are rejected. The date and the time have separate fields; the time is typed in the 24-hour or 12-hour format chosen on the Layout tab. Images can be pasted from the clipboard or selected as files. Supported PNG, JPEG and WebP uploads are bounded, decoded and re-encoded to remove embedded metadata, then stored separately from post markup. The editor first shrinks images above the server's file limit, 16 megapixels or 12,000 pixels on a side to at most 2560 pixels on the longest side; the original is not kept in the journal. The beta.19 candidate retains beta.2's immediate image insertion with a centred block by default; use its image-list control to open layout options only when you want to change placement, size, alternative text or caption. Images do not wrap text unless inline placement is selected. Media is served through a Piwigo route. Uploads require GD with WebP support.

## Upgrading from 0.06-beta.22 or earlier

The plugin folder has a new name, so Piwigo sees a new plugin. Do this once:

1. Delete the folder `plugins/gjallarblog/` from the server. Do not use the Removal tab with permanent erasure. Entries and settings are in the database, images in `_data/`.
2. Upload the folder `GjallarBlog/` to `plugins/`.
3. Activate GjallarBlog in Administration → Plugins, on the Deactivated tab.

Entries, images, settings and the position in the menu are taken over. The image folder is renamed to `_data/GjallarBlog/`. The database tables keep their names. Later versions can be uploaded over the existing folder. After an update from 0.92beta or earlier, the file `template/config.tpl` stays behind; it is not used and may be deleted.

## Upgrading from alpha.1

Back up the database and existing plugin folder, replace `plugins/GjallarBlog/` with the release package, and reload the administration page. Posts and site branding are preserved. Review older content that uses scripts, embeds or inline styles because those elements are now removed from displayed output. Existing entries above the new 10,000-character limit remain readable, but must be shortened before they can be saved again. Settings change to JSON on their next save or plugin reinstall.

## Known limitations

- No automatic Evil_Blog migration. Old storage is neither changed nor removed. See [migration assessment](docs/LEGACY-MIGRATION.md).
- Existing development tables are not automatically converted between character sets; install into a fresh GjallarBlog table for beta evaluation.
- English, Chinese (simplified), Spanish, Arabic, French, Portuguese, Russian, German, Indonesian and Japanese are complete; all except English are awaiting review by fluent readers. The journal follows the visitor's active Piwigo language and shows English when there is no translation, except for words that Piwigo itself translates. To add a language, add it to `gjallarblog_languages()` in `include/functions.inc.php`, copy `language/en_UK/`, name the copy after the Piwigo language code, such as `it_IT`, and translate the right-hand texts in `plugin.lang.php`. Add the code to `tools/test-languages.php` so that missing texts are reported.
- Themes evaluated: Modus and Bootstrap Darkroom. Journal styles inherit theme colors and use scoped layout rules; custom themes may need local CSS adjustments and have not all been tested.
- The date selector offers four formats: 22 October 2026, 22-Oct-2026, 2026-10-22 and 22/10/2026. Month names follow Piwigo's language, and the time is that of the gallery server.
- The former `?/blog/feed` redirects to Piwigo’s core `feed.php`. Journal entries are not added to the core photo feed. Piwigo’s standard feed navigation and access rules apply; hiding its menu link alone does not disable its feed endpoint.
- ExtendedDescription integration is optional and guarded, but has not been tested as part of the beta matrix. The old FCKEditor dependency is not required.
- Settings are stored as ASCII-escaped JSON to preserve emoji in the core configuration table. Legacy serialized settings remain readable. Downgrading to alpha.1 after saving alpha.2 settings requires restoring the backed-up configuration entry.
- No independent penetration test, full static-analysis certification, or guarantee covering all third-party plugins.

## Development and packaging

The public `tools/` folder contains source checks, focused tests, and the package/release utilities. Run `python tools/build-package.py` to create `dist/GjallarBlog-<version>.zip`; the archive contains the plugin under `GjallarBlog/`. The Docker/WSL gallery setup, fixture seeding, local credentials and raw test logs stay in the maintainer's checkout and are ignored by Git. The compatibility matrix and its limits are summarized in [validation](docs/VALIDATION.md).

See [changelog](CHANGELOG.md), [attribution/licensing](NOTICE.md), and [source provenance](docs/UPSTREAM.md). Report defects through [GitHub issues](https://github.com/Ainz/piwigo/issues); report sensitive security details privately to the maintainer before posting publicly.

## License

GNU General Public License, version 2 or (at your option) any later version. See [LICENSE](LICENSE) and [NOTICE.md](NOTICE.md).

## Documentation guide

- Gallery owners: this README covers installation, use, compatibility and limitations.
- Test results: [validation](docs/VALIDATION.md) summarizes the current version first, followed by earlier versions in release order.
- Maintainers: [decisions](docs/DECISIONS.md) records what was decided and why; [build history](docs/BUILDS.md) lists every package; [versioning](docs/VERSIONING.md) covers tags and Piwigo updates; [legacy migration](docs/LEGACY-MIGRATION.md) records the Evil_Blog assessment; [upstream provenance](docs/UPSTREAM.md) records attribution and lineage.
- Release preparation: [release notes](docs/RELEASE-NOTES.md) and [changelog](CHANGELOG.md) describe candidate changes and version history. Development automation stays on the maintainer's machine.

