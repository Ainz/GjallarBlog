# Changelog

How to update is in `README.md`, with more detail in `docs/GUIDE.md`; since 0.94beta the advice is to delete the plugin folder on the server before uploading a new version.

## 1.0.1 — 2027-01-01

- Delete an entry with one confirmation instead of two. The tick box is gone; the browser still asks, and names the entry. Without JavaScript the tick box remains.
- Keep uploaded images in `local/GjallarBlog/` instead of `_data/GjallarBlog/`, which is Piwigo's cache and may be emptied at any time. Existing images move by themselves during the update, and each copy is checked before the old file is deleted. Addresses in entries stay the same. ([#9](https://github.com/Ainz/GjallarBlog/issues/9))
- **Erase the journal when the plugin is deleted, uninstalled or restored on Piwigo's Plugins page**, as Piwigo expects of plugins. Deactivating, updating and replacing the plugin folder by hand keep it. The Removal tab is gone, and the plugin's description in Piwigo's list tells the difference. ([#10](https://github.com/Ainz/GjallarBlog/issues/10))
- Show the plugin's name as the title of its administration page, with nothing above it. Logo, version, author and links are in a new last tab, About. ([#8](https://github.com/Ainz/GjallarBlog/issues/8))
- Link to support on the Piwigo forum and on GitHub, in the About tab. The email address is no longer there.
- Add Piwigo's redirect file to the folders that lacked it, so that a server cannot list their contents.

The first three follow the review by Pierrick Le Gall of the Piwigo team. The public journal pages look the same as in 1.0.0.

## 1.0.0 — 2026-12-31

The first full release, on piwigo.org and GitHub.

- Tell Piwigo the number of the plugin's page on piwigo.org, so that galleries are told about new versions.
- Link to the project's new address, https://github.com/Ainz/GjallarBlog. The old addresses of the project lead there.
- Show no "Read more" link when the excerpt leaves nothing out. A caption alone could take a short entry over the limit.
- Align the text under "Formatting help" with the rest of the page.
- Shorten the README. The details are now in `docs/GUIDE.md`, `docs/LIMITATIONS.md` and `docs/DEVELOPMENT.md`.
- Name human direction and extensive testing first among the credits for the code.
- Set the page title and breadcrumb of the journal early, as Piwigo's guide for plugins asks, so that other plugins and themes find them there. Pages look the same.

## 0.99beta — 2026-12-30

- Show the logo only when the author information at the top of the administration tabs is open, close beside its text. Closed, that section takes a single line. The title and the arrow stay where they are when it opens and closes.
- Remove the words "Show details" and "Hide details" beside the arrow.

The public journal pages are the same as in 0.96beta.

## 0.98beta — 2026-12-30

- Separate the introduction at the top of each administration tab from the content with a thin line, and show the links on that page in bold.
- Make the logo as high as the three lines about the author beside it, and draw a line below that section.
- Align the status line in the image dialog with the rest of the dialog. It was centred.

The public journal pages are the same as in 0.96beta.

## 0.97beta — 2026-12-30

- Give the administration pages the look of Piwigo's own, in the light and the dark theme: headings with icons instead of boxes, grey fields, orange buttons, and icons on the tabs. Texts, settings and order are unchanged.
- Keep the button "Save settings" in view at the bottom of the window on the Layout and Options tabs, as Piwigo's configuration does.
- Differ from Piwigo in three things that make the pages easier to read and use: darker text, underlined links in running text, and tick boxes that work with the keyboard.
- Show "Settings saved" and error messages on a green or red background.

The public journal pages are the same as in 0.96beta.

## 0.96beta — 2026-12-30

- Raise the length of an entry from 10,000 to 50,000 characters of HTML.
- Underline links inside entries in every theme. In some themes they looked exactly like the text around them.
- Start paragraphs, headings, list items, quotations and captions in Arabic, Hebrew and other right-to-left languages from the right, even in an English entry, and English ones from the left in an Arabic entry. Most of the letters in each decide.
- Keep the alignment of a centred or right-aligned line when the image on it is set to "Inline with text", and of the text after an image that splits a paragraph.
- Put an image back at its place in a heading when it is set to "Inline with text".
- End excerpts better: no full stop, comma or colon before the ellipsis, and no heading without its text.
- Give an entry's own page the same side margins as the journal page. In several themes the text touched the edge.
- Show text alignment and right-to-left text correctly in the preview too.

## 0.95beta — 2026-12-30

- Let the number of words alone decide whether an entry is shortened to an excerpt. An entry up to the limit is shown exactly as written, with all its images and tables. Before, a short entry could lose a table and get a "Read more" link.
- Count words in tables and captions too, and say so on the Layout tab.
- Say on the Layout tab how wide entries are.

## 0.94beta — 2026-12-30

- Remove the link "Open entry" below entries that are shown in full. A link appears there only when an entry was shortened to an excerpt. The title still leads to the entry's own page.
- Call the first date format "Long month", to match "Short month".
- Separate the links at the top of each tab with vertical bars.

## 0.93beta — 2026-12-30

- Show excerpts instead of full entries where entries are listed, if you turn this on under Layout. An excerpt has the first image and the first words of the entry; you choose how many, from 10 to 500. The link below it says "Read more" in the visitor's language, or a text of your own.
- Divide the settings between two tabs, Layout and Options. The tabs are now Entries, Layout, Options and Removal. Each has a short introduction and links to its sections, and saving one leaves the settings of the other alone.
- Move the logo above the page title, at half its size. Beside it, a bar that opens and closes shows the version, the author and links.
- Add German, Indonesian and Japanese, which makes ten languages.
- Reserve the space of images while they load, so that the page no longer jumps, and load images further down only when they are needed.
- Mark gaps in the page numbers: 1 2 3 4 … 8. A gap of one page shows that page.
- Keep Piwigo's menu from covering the top of the plugin's pages on a phone.
- Name the author, helpers, license and credits at the top of the main file, and the copyright and license in the plugin's other files.

## 0.92beta — 2026-12-29

- Align text to the left, centre or right with three new buttons, in paragraphs, headings and table cells.
- Put several small images on one line. An image set to "Inline with text" now goes back into the line where it was inserted, also at the beginning or end of the line.
- Stop leaving empty lines around inserted images.
- Say below the editor which elements and attributes the journal does not support and will remove when the entry is saved.

## 0.91beta — 2026-12-29

- Add a date format with a short month name, such as 29-Dec-2026, in the visitor's language.
- Say in the settings that the date and time formats only choose how dates and times are written. Remove the link to PHP's format codes, which could not be used anywhere, and the example that showed a time public pages do not show.
- Skip the version numbers 0.30 to 0.90. The first full release will be 1.0.0.

## 0.29beta — 2026-12-29

- Show administrators an "Add/Edit" link at the top right of the journal, once per page. It opens the Entries tab; on the page of a single entry it opens that entry for editing. Other visitors do not see it.

## 0.28beta — 2026-12-29

- Select an image in the visual editor with a click, wherever the image comes from. Buttons above the text then open its properties or remove it; a double click opens the properties too. Clicking a linked image or a link no longer leaves the editor.
- Edit the link of an image together with its other properties.
- Remove the fixed text "Gallery journal" above the journal name. The heading now shows only the name and description from the settings, and no empty line when the description is empty.
- List the journal under its own name in Configuration → Menus, instead of the fixed word "Blog".
- Remove the empty space at the top of the Entries tab, which came with the visual editor.

## 0.27beta — 2026-12-29

- Show large headings in the visual editor. Piwigo hides them on its administration pages, so they were missing from the text there. The entries themselves were not affected.
- Fit the toolbar on one line in a narrower window.

## 0.26beta — 2026-12-29

- Write entries in a visual editor that shows the text as the journal does, with a toolbar for undo, headings, bold, italic, underline, strikethrough, code, links, images, tables, quotes, lists and lines. "Edit HTML" still shows the source.
- Keep existing entries as they are: opening one changes nothing, and an edit leaves the rest of its HTML alone.
- Click an uploaded image in the text to change its size, position or caption, or to remove it.
- Reduce pasted text from web pages and word processors to the formatting that the journal keeps.
- Explain above the editor why the plugin has its own.

## 0.25beta — 2026-12-29

- Allow any number of entries on each journal page, up to 999. The limit of five now applies only to the latest entries on home and album pages, which have their own setting. An update keeps the number you had for both.
- Explain in the settings that the journal always has its own page, and that the home page and album pages are independent choices. "Before content" and "After content" are now "Above the albums" and "Below the albums".
- Show the journal only on its own page in new installations. Saved settings do not change.
- Replace the page numbers under the entries on home and album pages with a link to all entries.
- Show at most 20 entries per page on the Entries tab, where each entry has its own editor.

## 0.24beta — 2026-12-28

- Lay out the PHP and JavaScript source by Piwigo's coding guidelines: one statement per line, braces on every condition, and lines of at most 120 characters except for some long texts. The plugin works as before.
- Change the license from GPL version 3 to GPL version 2 or later, the license of Piwigo.

## 0.23beta — 2026-12-28

- Write the name as GjallarBlog everywhere, including the plugin folder `plugins/GjallarBlog`, the image folder `_data/GjallarBlog` and the package name.
- Because Piwigo recognises a plugin by its folder, updating from an earlier version takes three steps this once: delete the folder `plugins/gjallarblog`, upload `GjallarBlog`, activate it. Entries, images, settings and the menu position are taken over. While the old folder is still there, the plugin refuses to activate and says why.
- Shorten the version numbers: 0.06-beta.22 is followed by 0.23beta. From 1.0.1 on they are release.major.minor.
- Show small inline images at their own size in the preview too, as on the public pages since 0.06-beta.20.

## 0.06-beta.22 — 2026-12-28

- Name only the current author in Piwigo's plugin list. The original author stays credited in NOTICE.md and on GitHub.

## 0.06-beta.21 — 2026-12-28

- Describe the plugin better in Piwigo's plugin list, in all seven languages, link its version and author to the project on GitHub and show a contact address.

## 0.06-beta.20 — 2026-12-28

- Write journal dates the British way in English [UK], for example 22 October 2026, as the Settings page says. Piwigo itself shows American dates there because it asks PHP for a language code that does not exist; its own pages are not changed.
- Show small inline images at their own size. They were enlarged to the maximum inline width and became blurry.

## 0.06-beta.19 — 2026-12-28

- Limit the translations to the most spoken languages that Piwigo supports: English, Chinese (simplified), Spanish, Arabic, French, Portuguese and Russian. Swedish, German, Danish, Norwegian, Dutch and the separate Brazilian Portuguese file are removed; galleries in those languages show the journal in English, except that Brazilian galleries use the Portuguese texts.
- Keep Piwigo's own wording in regional variants that use the main translation.
- Name the variant of each language on the Settings page, as Piwigo's Languages page does, for example English [UK]. Use British spelling throughout the English texts.

## 0.06-beta.18 — 2026-12-28

- Add French, Dutch, Russian, Chinese (simplified), Arabic and Portuguese (Brazil), all complete drafts that native speakers have not reviewed yet. Of the world's ten most spoken languages, only Hindi, Bengali and Urdu are missing, because Piwigo itself has no usable translation for them.
- Use the main translation for regional variants without their own, for example Spanish for Spanish (Mexico).
- List the supported languages and explain how the language is chosen on the Settings page.
- Support right-to-left languages in the journal and its administration. Entries keep the direction of their own text.
- Stop the Settings and Removal pages from being a few pixels wider than a phone screen.

## 0.06-beta.17 — 2026-12-28

- Stop replacing Piwigo's own words with English in languages the plugin has no translation for. Words such as "Settings", "Cancel" and "Plugins" turned English in the whole gallery; now the plugin uses Piwigo's translation of them too.
- Add a complete Portuguese (Portugal) translation, a draft that a native speaker has not reviewed yet.

## 0.06-beta.16 — 2026-12-28

- When permanently erasing the journal from the Removal tab, also remove its entry in Piwigo's saved menu order and the empty folder `_data/gjallarblog`. Both used to stay behind. A checkbox, ticked by default, controls this.

## 0.06-beta.15 — 2026-12-28

- Show the journal in Smart Pocket, Piwigo's mobile theme, where it was missing entirely, and give it a working menu entry there. In that theme the journal always sits below the albums.
- Choose the menu markup from the theme that is actually shown, also when phones get a separate mobile theme.
- Keep the journal beside the side menu when it is shown before the content in themes with a floating menu, such as Elegant and the default theme. Text used to wrap around the menu.
- Stop the journal on the home page from being wider than a phone screen in Modus, and keep it clear of that theme's menu button.
- Align headings and paragraphs, and show list bullets and numbers, in themes that indent or remove them inside their content box. Give code blocks and tables their own spacing.
- Let inline code use the theme's text color.
- Add the GjallarBlog logo to the package and show it at the top of the Settings page.

## 0.06-beta.14 — 2026-12-28

- Add complete German, Danish, Norwegian (bokmål) and Spanish translations next to English and Swedish. They are drafts that native speakers have not reviewed yet.
- Remove the 26 inherited language folders whose texts the plugin no longer used, and the unused entry-number setting.
- Show the journal in English when the visitor's Piwigo language has no translation. It used to take the gallery's default language, so an English (US) visitor to a Swedish gallery got a Swedish journal.

## 0.06-beta.13 — 2026-12-28

- Split the publication date and time into two fields. The time is typed, for example 14:30, 1430 or 2:30 PM, so there is no time picker.
- Add a 24-hour or 12-hour time format, and rename the settings group from "Entry details" to "Date and time setting". It applies when writing and managing entries; public pages still show the date only. Existing galleries start with 24-hour.
- Show dates in the entry list in the chosen date format.
- Wrap code and keep table words whole in Preview too, and let code blocks use the theme's text color.

## 0.06-beta.12 — 2026-12-28

- Wrap long lines in code blocks instead of showing a scrollbar. Indentation and line breaks are kept.
- Give the sideways scrollbar of wide tables a thin, neutral look that suits dark and light themes.

## 0.06-beta.11 — 2026-12-28

- Keep whole words in table cells. Wide tables now scroll sideways on narrow screens instead of squeezing the text to a letter or two per line.
- Rejoin the sentence when an image uploaded in the middle of it is set to "Inline with text". This works in the browser tab where the image was uploaded, as long as the text around it is unchanged.
- Keep bold, links and other formatting intact when an image is inserted inside them.

## 0.06-beta.10 — 2026-12-28

- Shrink large photos in the browser before upload. Images above the server's file limit, 16 megapixels or 12,000 pixels on a side are redrawn with a longest side of at most 2560 pixels, and the editor reports the new size. All other images are uploaded untouched.
- Large PNG images that still exceed the file limit are sent as WebP, which keeps transparency.

## 0.06-beta.9 — 2026-12-28

- Security: a missing or mistyped journal image address returns 404. It used to stop with a PHP fatal error that, with Piwigo's default settings, showed the server's file paths to any visitor. This was also present in earlier betas.
- Show the publication date in the gallery timezone. Late-evening entries could appear one day off when the database used another timezone.
- Remove the empty space above the journal in Bootstrap Darkroom by using the theme's slot above its content box.
- Give the journal and every entry its own canonical address instead of the gallery home page.
- Explain failed uploads: files above the server limit are refused before uploading, and a signed-out session gives a readable message.
- Refuse installation without the PHP extension mbstring, and keep the gallery running if the extension disappears later.
- Keep warning about unsaved text after a preview or a validation error.
- Split the paragraph when an image is inserted in the middle of it, and keep the image list current while typing.
- Check the image folder before erasing, so an unexpected file stops removal before anything is deleted.
- Accept `?/blog/`, show the Removal tab to webmasters only, and resolve ExtendedDescription language tags in the menu.
- Complete the English texts, add a full Swedish translation, and remove 38 unused texts and three unused functions.
- Version the administration CSS and JavaScript addresses as well as the public CSS.

## 0.06-beta.8 — 2026-12-27

- Give packaged files the build time instead of a fixed 1980 date. Every earlier ZIP carried identical file times, so OPcache kept running the first uploaded beta.2 PHP after later versions replaced the files. This is why the menu and breadcrumb fixes in beta.3 to beta.7 never appeared on the live gallery.
- Build the journal breadcrumb like an album page: a second link joined with Piwigo's configured `level_separator`, so the theme supplies the spacing. Use the same separator on single entries.

## 0.06-beta.7 — 2026-12-27

- Use Piwigo's active `$user['theme']` ID during the menu block hook so Bootstrap Darkroom actually receives its `li.nav-item > a.nav-link` template.
- Put an encoded nonbreaking space after Home so Bootstrap Darkroom's breadcrumb cleanup cannot remove the separator.
- Advance after beta.6 remained unchanged in live markup following a successful compiled-template purge.

## 0.06-beta.6 — 2026-12-27

- Add literal spacing after the Home breadcrumb link.
- Select Bootstrap Darkroom's native `li.nav-item > a.nav-link` menu template using active theme configuration as a fallback; keep generic Piwigo block markup for other themes.
- Remove the GjallarBlog-specific menu class and typography overrides; advance after beta.5's live markup did not adopt the theme template.

## 0.06-beta.5 — 2026-12-27

- Render the Bootstrap Darkroom menu block with the theme's `li.nav-item > a.nav-link` structure; keep the generic definition-list template for other themes.
- Remove custom menu font-weight and focus rules and add explicit nonbreaking space after Home in the blog-list breadcrumb.
- Advance the local prerelease counter after beta.3 was uploaded; retain the combined-CSS version key and earlier image insertion changes.

## 0.06-beta.4 — 2026-12-27

- Version the public combined CSS inclusion so replacing plugin files changes Piwigo's combined stylesheet URL and serves the current menu typography rules.
- Advance the local prerelease counter after beta.3 was uploaded; retain its breadcrumb, typography, picker help and beta.2 image insertion changes.

## 0.06-beta.3 — 2026-12-27

- Match the blog-list breadcrumb structure to the single-entry page so Bootstrap Darkroom spaces the journal link consistently.
- Let the theme set the GjallarBlog menu font weight and explain browser-locale 12-hour/24-hour formatting for the native publication date/time picker.
- Keep beta.2's image insertion refinement and advance the local prerelease counter for the next clearly identified gallery upload.

## 0.06-beta.2 — 2026-12-27

- Insert pasted or selected images into the entry immediately with a safe default layout; open image layout controls only when requested from the image list, with both close and cancel controls.
- Advance the beta prerelease counter for the replacement candidate, preserving the existing version ordering and published releases.
- A second build under the same number linked the journal name in the breadcrumb and gave the menu link normal weight.

## 0.06-beta.1 — 2026-10-22

- Use the theme's standard menu markup without a custom class, active-state styling, title tooltip or plugin menu stylesheet.
- Hide database entry IDs from public pages; permanent entry URLs remain available by opening an entry.
- Explain Piwigo Restore separately from plugin-folder removal and optional permanent data erasure.
- Clarify where full recent entries appear and cap the shared home/album/journal count at five.
- Replace free-form date format input with three common choices, show the current formatted date and timezone, and link to the PHP format reference.
- Keep the beta channel and increment its prerelease counter for this replacement candidate.

## 0.06-beta — 2026-10-22

- Use one plain-text journal name for the menu item, journal headings and return link; strip attempted HTML formatting from journal and entry titles.
- Add previous/next entry navigation, use button-style admin shortcuts, and move removal controls into a dedicated tab with clear Piwigo Restore behavior.
- Prevent hover bolding from shifting the GjallarBlog menu item. Remove the obsolete draft-status sentence from formatting help.
- Advance the local beta version without a prerelease counter, preserving the two-component version scheme and forward upgrade ordering.

## 0.05-beta.1 — 2026-10-22

- Add gallery-timezone date/time selection for historical entries; reject invalid and future dates.
- Add clipboard paste and file upload for PNG, JPEG and WebP images, with server validation, metadata-stripping re-encoding, captions, alternative text, size and placement controls.
- Serve media through Piwigo routes; preserve it on deactivation/reinstall and include it in explicit verified erasure.
- Expand theme-aware image layout styling and safe formatting help for headings, rules, quotations and code.

## 0.05-alpha.1 — 2026-10-22

- Expand formatting help with safe examples for headings, horizontal rules, quotations, inline code and preformatted code.
- Clarify that preview does not save content and publishing or saving edits makes entries public immediately.
- Style quotations, inline code, code blocks and horizontal rules for readable output.

## 0.04-alpha.1 — 2026-10-21

- Group settings with consistent controls and help; add before/after home and album placement and journal link visibility.
- Remove journal RSS links and redirect the legacy feed address to Piwigo’s core feed.
- Add webmaster-only removal review with entry count, explicit confirmation, optional permanent data erasure and actual folder-removal verification.
- Preserve posts/settings for native deactivation, uninstall and delete; reject read-only removal before changing plugin state.

## 0.03-alpha.1 — 2026-10-21

- Adopt Major.Minor version strings with at least two minor digits, plus explicit alpha/beta/rc identifiers.
- Preserve both published 0.1.0 alpha releases, tags and assets. New version sorts above both under Piwigo's own comparator.
- Derive package and publishing identifiers from main.inc.php; reject three-component numeric versions and inconsistent release metadata.
- Document Piwigo update behavior and test real core upgrade handling with preserved data. Journal/editor behavior remains as tested in 0.1.0-alpha.2.

## 0.1.0-alpha.2 — 2026-10-21

- Correct all sixteen findings from the first interface review: journal-only navigation, pagination targets, administration contrast, post-save redirects, inline errors, menu guidance, localized default dates, preview/help, action hierarchy, entry-list access, uncropped images, breadcrumbs, accessible link/state names, consistent translated labels, placement guidance and reading/sample-copy polish.
- Add title (255) and HTML-source body (10,000) character limits with Unicode counters and matching server validation; retain submitted text on validation errors.
- Add compact HTML formatting buttons and a sandboxed, unpublished preview.
- Filter HTML on save, preview, public display and RSS using bundled HTML Purifier 4.19.1 (LGPL-2.1-or-later); reject invalid UTF-8, malformed field shapes and unsupported control characters.
- Preserve Unicode and quoted settings through escaped JSON storage, while reading legacy settings. Capture inserted IDs before restoring the database connection charset.
- Improve narrow-screen editor layout and respect light/dark Piwigo administration colors.
- Rename the existing GitHub repository to lowercase `gjallarblog`; retain its history and alpha.1 release.
- Validate six Piwigo 15/16 and PHP 8.2–8.5 combinations: 44 integration, 21 helper and 56 usability/security checks per combination.

## 0.1.0-alpha.1 — 2026-10-20

First GjallarBlog alpha, derived from Evil_Blog by EvilKant through Ainz/evileblogupdate; inherited history and attribution retained.

- Restore missing administration template and clean damaged CSS.
- Separate plugin identity, settings and storage from Evil_Blog.
- Validate identifiers, pagination, UTF-8 and field limits; require administrator access and CSRF tokens for changes.
- Escape titles and editor fields; retain HTML bodies for trusted administrators.
- Replace legacy RSS dependency with bounded XML output, removing forbidden XML control characters.
- Preserve posts and settings across plugin disable, uninstall and reinstall.
- Add independent Blog menu block, configurable menu label and Piwigo menu positioning.
- Bound pagination navigation size; guard optional ExtendedDescription integration.
- Add reproducible local packaging and isolated compatibility tests.

Alpha limitations and tested combinations are documented in README.md and docs/VALIDATION.md. No automatic Evil_Blog migration is included.

## 0.1.0-dev — 2026-10-20

Unpublished build before the first alpha: Evil_Blog under its new name, without the documentation.
