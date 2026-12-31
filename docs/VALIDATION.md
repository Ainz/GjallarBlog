# Validation record

## Live gallery

The maintainer uploads builds to a live gallery (Piwigo 16.5.0, PHP 8.4.29, MariaDB 11.4.14, LiteSpeed). Its theme is Bootstrap Darkroom; for part of 30 December 2026 it was Modus. "Files match" compares every file of the package that the web server serves. PHP files cannot be compared this way; from 0.96beta on, their answers are compared with those of the test gallery.

| Version | Date | Result |
|---|---|---|
| 0.06-beta.2 to beta.7 | 27 December | beta.3 to beta.7 had no visible effect, see below |
| 0.06-beta.8 | 28 December | Menu and breadcrumb fixes visible. Test entries showed the faults fixed in beta.9 to beta.11 |
| 0.06-beta.19 | 28 December | Complete erase and clean installation, ten test entries |
| 0.23beta | 28 December | Folder change done; ten entries testing text, scripts, images, tables, code, dates and paging. No open faults |
| 0.24beta | 28 December | Works as before |
| 0.26beta | 29 December | Opening and editing changed no entry. Large headings invisible in the editor, fixed in 0.27beta |
| 0.28beta | 29 December | Files match, no open faults |
| 0.29beta | 29 December | 165 of 165 files match; guests do not see the Add/Edit link on seven kinds of page |
| 0.91beta | 29 December | 165 of 165 files match. Ten entries of 500 to 2,500 characters with many images showed the three editor faults fixed in 0.92beta |
| 0.92beta | 29 December | 165 of 165 files match; the entries open. The new buttons were not tried there. The maintainer confirmed that the plugin works on a phone |
| 0.93beta | 30 December | 161 of 161 files match; all four administration tabs and five journal pages open without errors; settings kept. Excerpts were not turned on there |
| 0.94beta | 30 December | First upload damaged: twelve files that had become shorter kept the end of their 0.93beta version, and the journal stopped with a parse error in `blog.php`. After deleting the plugin folder on the server and uploading again, 175 of 175 files match, no plugin PHP file fails, and the journal, entries and administration work. Entries and settings were not affected |
| 0.95beta | 30 December | 175 of 175 files match; no plugin PHP file fails; settings kept. Later the same day the plugin was removed completely and installed again: no entries, images or settings were left. Ten new entries of 226 to 2,009 words and a test of seven themes led to the changes in 0.96beta. Excerpts are on, at 60 words: 26 entries on six pages, the short ones in full, with their images and tables, the longer ones shortened with "Read more" |
| 0.96beta | 30 December | 175 of 175 files match, and all 263 PHP files answer as on the test gallery. Four journal pages and ten entries open without errors at 1280 and 375 pixels, with side margins, underlined links and better excerpt endings; the Arabic and Hebrew paragraphs of one entry start on the right. The four administration tabs work, and opening saved entries changes nothing. The image fixes were tried in the editor without saving |
| 0.97beta | 30 December | 175 of 175 files match, and all 263 PHP files answer as on the test gallery. Four journal pages and ten entries open without errors at 1280 and 375 pixels. All four administration tabs in the light and dark theme: contrast, tick boxes with the keyboard, the save bar on both settings tabs, the editor and the image dialog. Opening saved entries changes nothing |
| 0.98beta | 30 December | 175 of 175 files match, and all 263 PHP files answer as on the test gallery. 28 views of public pages open without errors. The four administration tabs in the light and dark theme, the author panel open and closed, and the image dialog |
| 0.99beta | 30 December | 175 of 175 files match, and all 263 PHP files answer as on the test gallery. 28 views of public pages open without errors. All four administration tabs, light and dark, at 1280 and 375 pixels: closed, the author information is one line without the logo; open, the logo stands beside the text, and the title does not move. One of these 16 views, the first of the Options tab in the dark theme, came up once without the new styles. It did not happen again in 24 further views; probably Piwigo was just putting its combined stylesheet together |
| 1.0.0 | 31 December | 175 of 175 files match, and all 263 PHP files answer as on the test gallery. 28 views of public pages open without errors. All four administration tabs, light and dark, at 1280 and 375 pixels, with no centred text left. Opening saved entries changes nothing. Piwigo's plugin list links to page 1149 on piwigo.org |

Still untested in any version since 0.23beta: Safari, screen readers, MySQL, input methods for Chinese and similar, and pasting from a real Word window.

## 31 December 2026: 1.0.0

Tested on the disposable galleries with Piwigo 16.5.0 and 17.0.0RC2, both with PHP 8.3 and MariaDB 11.4. All passed.

- Against 0.99beta, nine plugin and text files differ; the other 429 files are the same.
- On both versions, with a local stand-in for piwigo.org: updating by hand from 0.99beta kept all entries. Piwigo then found a newer revision under number 1149 and installed it, again with all entries. A new installation from the ZIP through Piwigo gave the same files as the package.
- On both versions: settings, excerpts, page widths and ten languages.
- On Piwigo 16.5.0 also: the administration tabs in six languages and both themes, keyboard, the editor in Chromium and Firefox, links, dates and removal.

After publishing, the packages on piwigo.org and GitHub were downloaded; both have the checksum of the tested package. Piwigo.org offers 1.0.0 to galleries with Piwigo 16 and 17.

## 31 December 2026: Piwigo's guide for plugins

The source for 1.0.0 was compared with [Piwigo's guide for plugin developers](https://github.com/Piwigo/Piwigo/wiki/Plugin-developpement). One point differed: the page title and breadcrumb were set too late for other plugins and themes to see. They are now set in `loc_end_section_init`.

- 54 page views as a signed-in user in French are identical to 0.99beta: journal, page 2, entries, an unknown entry, home, albums and one album, each with three placements and two journal names, one containing HTML characters. The same views as a guest are identical too, apart from the album, which that guest could not open.
- A theme can replace the journal template with its own through Piwigo's `set_extent()`. Tested with the list of entries.
- Layout (26), languages (74) and page width (20) checks pass.
- One point waits for the listing on piwigo.org: the Plugin URI with the extension number.

Two faults found while the manual was written are fixed as well:

- A short entry with a caption got a "Read more" link although nothing was hidden. It is now shown as written. Entries with a second image, a table or cut text still get the link.
- The paragraph under "Formatting help" was centred. No text on the four administration tabs is centred now, checked in both administration themes, in English and Arabic.

## 31 December 2026: 0.99beta on Piwigo 17

Tested on Piwigo's development code of 30 December 2026, which calls itself 17.0.0RC2, with PHP 8.3 and MariaDB 11.4. The plugin's code did not have to change.

| Check | Result |
|---|---|
| New installation: security, languages, layout, removal, dates and administration pages | Passed |
| Gallery with entries updated from Piwigo 16.5.0: entries, also with emoji, and settings are the same afterwards | Passed |
| Journal in Modus and Bootstrap Darkroom | Passed |
| Add/Edit link | Passed, except six width checks at 375 pixels. They failed on that test gallery with Piwigo 16.5.0 too, and all 20 checks pass on the usual one |

Piwigo's update deactivates the plugin, so it has to be activated again. Not tested on Piwigo 17: MySQL, Smart Pocket and Elegant. On PHP 8.2 and 8.6 only the syntax was checked.

## 30 December 2026: 0.99beta

Only the author information at the top of the administration tabs changed, with its stylesheet, and two unused texts were removed from the language files. Checked on the same disposable gallery, in ten languages at 1280 and 375 pixels, and in English also in the dark theme and at 650 and 820 pixels: closed it is one line without the logo, the title and the arrow stay in place when it opens, and the logo stands beside the text, on the left in Arabic. It works with the keyboard and stays as it was left after a reload. The four tabs, contrast, keyboard, settings and the editor in Chromium were checked again. All passed. The editor in Firefox, security, removal, dates and links were not repeated.

## 30 December 2026: 0.98beta

Only the administration stylesheet and the size of the logo in one template changed. Checked on the same disposable gallery: the four tabs in ten languages, light and dark, at 1280 and 375 pixels, the author panel open and closed, the Arabic layout, contrast, keyboard, the editor in Chromium and Firefox, and the settings. All passed. The checks of security, removal, dates and links were not repeated.

## 30 December 2026: 0.97beta

Only the administration pages changed. Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6, Chromium and Firefox.

| Check | Result |
|---|---|
| The four tabs in ten languages, light and dark, at 1280 and 375 pixels | Passed |
| Contrast of every text on the four tabs, in messages, tool panels and the image dialog, light and dark: at least 4.5:1, except in disabled buttons | Passed |
| Tick boxes and choices with the keyboard only, with a visible focus ring | Passed |
| The save bar saves, and leaves the last setting visible, and does not disappear in Arabic under Piwigo's menu | Passed |
| The older checks of the editor in both browsers; languages, layout, dates, links, security, removal and the PHP tools | Passed |

At about 700 pixels the page is a little wider than the window, as Piwigo's own configuration page is. Not tested: Safari, real phones and screen readers.

## 30 December 2026: 0.96beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6, Chromium and Firefox.

| Check | Result |
|---|---|
| Entries of 50,000 characters are saved whole, 50,001 are refused; typing in an entry of 49,000 characters stays quick | Passed |
| Images set to "Inline with text" on centred and right-aligned lines, in the middle, at the start and at the end of headings, and back again | Passed |
| Arabic and Hebrew paragraphs, list items, quotations and captions in an English entry, and English ones in an Arabic entry; the editor and the public page agree; nothing is added to the stored entry | Passed |
| Endings of excerpts: punctuation, entities, headings, lists, Chinese and Japanese | Passed |
| Side margins of entry pages and underlined links in Modus, Elegant, Bootstrap Darkroom, Pure_autumn and Luciano at 1280 and 375 pixels, and in Smart Pocket | Passed |
| Copies of the ten long live entries, opened and edited in Firefox: only the typed letter changes | Passed |
| The older checks of the editor in both browsers; languages, layout, dates, links, security, removal and the PHP tools | Passed |

Earlier the same day 0.95beta was tried on the live gallery in Modus 16.5.0, Bootstrap Darkroom 16.f, Elegant 16.5.0, Smart Pocket 16.5.0, OS_glass_dark_2 2.4.0, Pure_autumn 1.5.1 and Wipi 14.a. The journal works in all of them. The missing side margins and the invisible links found there are fixed in this version. Wipi, Elegant, Pure_autumn and OS_glass_dark_2 are wider than a phone on every page of the gallery. Not tested: Safari, real phones and screen readers.

## 30 December 2026: 0.95beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| Up to the limit, an entry with images and a table is the same with and without excerpts, and has no link | Passed |
| Longer entries: first image, opening words and link; a long table alone counts as words | Passed |
| All 247 texts in ten languages; administration pages in six languages, light and dark, 1280 and 375 pixels | Passed |
| Security, placement and the PHP tools | Passed |

Width of entries on a wide window: 621 pixels on the live gallery (Bootstrap Darkroom, Segoe UI), 628 with PT Sans, 641 with Arial (Elegant, Smart Pocket), 659 with Open Sans (Modus). The visual editor has not changed since 0.93beta. Not tested: Safari, real phones and screen readers.

## 30 December 2026: 0.94beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| No link below full entries on the journal, home and album pages; "Read more" only below shortened ones, with excerpts on | Passed |
| All 246 texts in ten languages; the four date formats save and show | Passed |
| Bars between the links on all four tabs, light and dark, 1280 and 375 pixels, also in Arabic | Passed |
| Security, languages, placement, dates, removal, Add/Edit link and the PHP tools | Passed |

The visual editor has not changed since 0.93beta. Not tested: Safari, real phones and screen readers.

## 30 December 2026: 0.93beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6, Chromium and Firefox.

| Check | Result |
|---|---|
| Layout and Options save only their own settings; unsuitable values are refused; the old Settings address opens Layout | Passed |
| Excerpts: image, word limit, short entries in full, translated and own link text, HTML in that text shown as text | Passed |
| Page numbers with gaps; the page keeps its height while images load slowly | Passed |
| Administration pages in English, German, Indonesian, Japanese, Russian and Arabic, light and dark, 1280 and 375 pixels: logo, bar, contrast, section links, no sideways scrolling (464 checks) | Passed |
| All 248 texts translated in ten languages; visitors, regional variants and languages without a translation | Passed |
| Visual editor, 92 checks each in Chromium and Firefox; alignment and inline images; dates | Passed |
| Security (118 checks), placement, removal, Add/Edit link, PHP tools | Passed |
| Modus, Bootstrap Darkroom and Elegant | As 0.92beta. Elegant does not adapt to phones by itself |

Not tested: Safari, real phones and screen readers. The new translations have not been read by native speakers.

## 29 December 2026: 0.92beta

Tested with real key presses on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| Alignment of paragraphs, headings, table cells and Arabic text; undo, HTML view, saving and the public page | Passed |
| Inline images at the start, middle and end of a line, several on one line, and in a list | Passed |
| No empty lines after inserting images; empty lines typed on purpose stay | Passed |
| Note about unsupported HTML appears and disappears; saved entries open unchanged and without a note | Passed |
| Visual editor in Chromium and Firefox; security, language, layout, date and removal checks; PHP tools | Passed |

Not tested: Safari, phones and screen readers.

## 29 December 2026: 0.91beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| All four date formats save and appear on the journal | Passed |
| Short month names in all seven languages; English in a language without a translation | Passed |
| Version order: 0.29beta before 0.91beta before 1.0.0 | Passed |
| Security, language, editor, layout, date and removal checks and the PHP tools | Passed |

The visual editor is unchanged since 0.28beta. Not tested: Safari, phones and screen readers.

## 29 December 2026: 0.29beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| Add/Edit link once, at the top right, on journal, entry, home and album pages, 1280 and 375 pixels wide | Passed |
| Shown to webmasters and administrators; not to guests or other signed-in users | Passed |
| On an entry's page the link opens that entry on the right page of the Entries tab | Passed |
| Modus and Bootstrap Darkroom | Passed |
| Security, language, editor, layout and removal checks and the PHP tools | Passed |

The visual editor is unchanged since 0.28beta. Not tested: Safari, phones and screen readers.

## 29 December 2026: 0.28beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6.

| Check | Result |
|---|---|
| 92 checks of the visual editor, now including selecting, changing and removing linked photos, in Chromium and Firefox 162 | Passed |
| Texts on the journal, entry, home and album pages with changed settings: only settings, entries and translated navigation labels | Passed |
| Security, language, date, editor, inline image, layout and removal checks and the PHP tools, in Chromium | Passed |

Not tested: Safari, phones and screen readers.

## 29 December 2026: 0.27beta

Checking 0.26beta on the live gallery showed that large headings were invisible in the visual editor: Piwigo hides h2 on its administration pages. Only the stylesheet, version number and documentation changed since 0.26beta.

| Check | Result |
|---|---|
| Every kind of supported element is visible in the visual editor, light and dark | Passed |
| 71 checks of the visual editor in Chromium and Firefox 162 | Passed |

The other checks from 0.26beta were not repeated.

## 29 December 2026: 0.26beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6, in Chromium and Firefox 162.

| Check | Result |
|---|---|
| Ten entries from the live gallery opened in the visual editor: no change; one typed letter changes only that letter | Passed in both browsers |
| 70 checks of the visual editor: formatting, lists, tables, code, links, images, pasting, undo, HTML view, limits and saving | Passed in both browsers |
| HTML with scripts does not run in the visual editor | Passed in both browsers |
| Security, language, date, editor, inline image, layout and removal checks from 0.25beta and the PHP tools, in Chromium | Passed |

Not tested: Safari, phones and screen readers.

## 29 December 2026: 0.25beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| Clean install shows the journal only on its own page | Passed |
| Home page and album pages hidden, above and below in different combinations | Passed |
| 1 to 999 entries on the journal page, 1 to 5 on home and album pages, values outside refused | Passed |
| Update over 0.24beta keeps the number of entries and the placement | Passed |
| Security, language, date, editor, inline image and removal checks and the PHP tools | Passed |

Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.24beta

Only the layout of the source code, the license texts and the version number changed since 0.23beta.

| Check | Result |
|---|---|
| Syntax tree of all 11 PHP files and editor.js compared with 0.23beta | Identical, apart from the version number |
| Security, language, date, editor, inline image and removal checks on Piwigo 16.5.0, PHP 8.3.6 and Chromium | Passed |
| Update over the installed 0.23beta: entries and settings kept | Passed |
| 0.23beta installed on the prerelease Piwigo 17.0.0RC2: the same checks | Passed |

Not tested: Firefox, Safari, phones, and a gallery upgraded from Piwigo 16 to 17.

## 28 December 2026: 0.23beta

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| Update from 0.06-beta.22: old folder deleted, new folder uploaded and activated; entries, images, settings and menu position taken over, no missing plugin listed | Passed |
| Old folder still present, active or inactive: activation is refused with an explanation, gallery keeps working | Passed |
| Clean install, and removal with and without erasure | Passed |
| Version order in Piwigo's own comparison, including 0.06-beta.22 before 0.23beta before 1.0.1 | Passed |
| Security, language, date, editor and inline image checks and the PHP tools | Passed |

Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.06-beta.22

Only the author line changed since beta.21. The plugin list, the journal and the three administration pages were opened on the disposable Piwigo 16.5.0 gallery, and the three PHP tools pass.

## 28 December 2026: 0.06-beta.21

Only the plugin details changed since beta.20. On the disposable Piwigo 16.5.0 gallery, the plugin list shows the new description in all seven languages, the GitHub links and the contact address, and the journal and its three administration pages open. The three PHP tools pass.

## 28 December 2026: 0.06-beta.20

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Chromium.

| Check | Result |
|---|---|
| Dates in English [UK] on the journal, entry, home, settings and entries pages are British; other languages keep Piwigo's date text | Passed |
| A 64-pixel inline image keeps its size at 1100 and 375 pixels; a large one is still limited | Passed |
| Security, language, date, editor and inline image checks and the three PHP tools | Passed |

Beta.19 was also installed on the live gallery (Piwigo 16.5.0, PHP 8.4.29) after a complete erase: no entries, images or settings were left behind, and ten new entries displayed correctly at 1280 and 375 pixels.

Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.06-beta.19

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6.

| Check | Result |
|---|---|
| Guest and account in each of the seven languages: journal, settings, editor and removal pages fully translated | Passed |
| Swedish, German, Dutch and Italian galleries: Piwigo's own words stay translated, other journal texts are English | Passed |
| Portuguese (Brazil) and Spanish (Mexico) use the main translation; Piwigo's Brazilian words stay | Passed |
| Security checks and `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

Layout code did not change since beta.18. Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.06-beta.18

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6, in Chromium.

| Check | Result |
|---|---|
| Guest and account in each of the 13 languages: journal, settings, editor and removal pages fully translated | Passed |
| Spanish (Mexico) uses Spanish; Italian, without a translation, keeps Piwigo's words and shows English otherwise | Passed |
| Arabic: journal and administration run right to left at 1100 and 375 pixels, nothing wider than the screen | Passed |
| Editor, inline image, date and security checks from earlier betas | Passed |
| `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

The translations were not reviewed by native speakers. Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.06-beta.17

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6.

| Check | Result |
|---|---|
| Guest and account language checks from beta.14, now with Portuguese | Passed |
| Account in Dutch, without a plugin translation: Piwigo's menu and the shared words stay Dutch, other plugin texts are English | Passed; failed in beta.16 |
| Security checks and `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.06-beta.16

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6.

| Check | Result |
|---|---|
| Erase with cleanup: tables, settings, menu order entry and `_data/gjallarblog` gone; other menu positions unchanged | Passed |
| Erase without cleanup: menu order entry and empty folder stay | Passed |
| Keep data, box ticked: entries, images, settings and menu position stay | Passed |
| Erase with an unknown file in `_data/gjallarblog`: file kept, clear message | Passed |
| Security checks and `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

Public pages were not retested because their code did not change since beta.15. Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.06-beta.15

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6, in Chromium at 1100 and 375 pixels wide, with the themes for Piwigo 16 that were updated in 2026.

| Theme | Result |
|---|---|
| Bootstrap Darkroom, Modus | List, entry and home page fit both widths; menu link present |
| Smart Pocket | Same, plus an iPhone profile that gets it as the separate mobile theme: list, entry, home page and menu link |
| Elegant, Luciano Amodio, Pure autumn, Piwigo's default theme | Desktop passed, journal beside the menu. These themes are not made for phones and are wider than the screen with or without the journal |
| Sauna Cedar | Not tested, source not available |

The security, language, editor, date and package checks from beta.14 were repeated and passed. Not tested: Firefox, Safari, real phones and the live gallery.

## 28 December 2026: 0.06-beta.14

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 and Bootstrap Darkroom 2.4.4.

| Check | Result |
|---|---|
| Guest pages follow the browser language when it is active in Piwigo: English, Swedish, German, Danish, Norwegian, Spanish | Passed |
| Default language Swedish: Swedish journal by default, English journal for English (US) and French visitors | Passed |
| Account in each of the six languages: settings, editor and removal pages fully translated | Passed |
| Date and time checks from beta.13 and the security checks | Passed |
| `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

Not tested: Firefox, Safari, phones and the live gallery.

## 28 December 2026: 0.06-beta.13

Tested on a disposable Piwigo 16.5.0 gallery with PHP 8.3.6 (Europe/Stockholm) and MariaDB 11.4, in Chromium.

| Check | Result |
|---|---|
| Separate date and time: saving unchanged, summer late evening, several typed forms, invalid and future times, preview, 12-hour and 24-hour, Swedish | Passed |
| Editor, large photo, inline image and table checks from earlier betas | Passed |
| Security checks, extended with invalid times | Passed |
| `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

Not tested: Firefox, Safari, phones and the live gallery. `tools/test-usability.py` was updated for the new fields but not run, because it needs the maintainer's local galleries.

## 28 December 2026: 0.06-beta.12

Only `posts.css`, the version number and documentation changed since beta.11, so the editor, upload and security checks were not repeated.

| Check, Chromium with Bootstrap Darkroom 2.4.4 | Result |
|---|---|
| Long code lines and a long unbroken string wrap at 1100 and 375 pixels wide, with no scrollbar and indentation kept | Passed |
| Table checks from beta.11 | Passed |
| `check-package.php` | Passed |

Not tested: Firefox, Safari and phones.

## 28 December 2026: 0.06-beta.11

Tested on the same disposable gallery as beta.10, in Chromium. Both faults were found in test entries on the live gallery, which ran beta.8.

| Check | Result |
|---|---|
| Nine-column table, including a code cell, at 1100 and 375 pixels wide: no broken words, scrolls sideways at 375 | Passed |
| Image uploaded mid-sentence, then set to inline, back to its own row and to inline again; also after a preview | Passed |
| Images between paragraphs, at paragraph edges, in bold text and beside edited or loose text | Passed |
| Large photo checks from beta.10 and editor checks from beta.9 | Passed |
| `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

Not tested: Firefox, Safari, phones and the live gallery.

## 28 December 2026: 0.06-beta.10

Tested on a disposable Piwigo 16.5.0 gallery with Bootstrap Darkroom 2.4.4, PHP 8.3.6 and `post_max_size` 8 MB, in Chromium.

| Check | Result |
|---|---|
| 20-megapixel JPEG, PNG and WebP, a 13,000-pixel panorama and a small file with too many pixels are shrunk to 2560 pixels and inserted | Passed |
| Rotated phone photo ends upright; transparent PNG stays transparent | Passed |
| 16-megapixel JPEG within the limits is sent byte for byte | Passed |
| Pasted 20-megapixel photo | Passed |
| Unreadable or unshrinkable files give a clear message and are not sent | Passed |
| Editor checks from beta.9 | 14 of 14 passed |
| `check-package.php`, `test-helpers.php`, `test-languages.php` | Passed |

Not tested: Firefox, Safari, phones and the live gallery. The beta.9 security checks were not repeated because no server code changed apart from the version number and texts.

## 28 December 2026: 0.06-beta.9

Tested as the built package on disposable Piwigo 16.5.0 galleries with MariaDB 11.4 (UTC) and PHP set to Europe/Stockholm.

| Check | Environment | Result |
|---|---|---|
| Security checks: permissions, CSRF tokens, SQL input, uploads, script injection | PHP 8.3.6 | 115 of 115 passed |
| Same security checks | PHP 8.6.1 | All passed up to the image upload checks, which could not run without GD |
| Same security checks on beta.7 and beta.8 | PHP 8.3.6 | 102 of 115 passed; all 13 failures were the missing-image crash that exposes server paths |
| Editor checks in Chromium | PHP 8.3.6, Bootstrap Darkroom 2.4.4 | 14 of 14 passed |
| Space between breadcrumb bar and journal, 1100 px wide | Bootstrap Darkroom 2.4.4 | 160 px in beta.8, 20 px in beta.9 |
| Upgrade from beta.8 | PHP 8.3.6 | Entries and settings unchanged |
| Removal with erasure, including a leftover temporary file and an unexpected file | PHP 8.3.6 | Passed |
| Gallery with the plugin active but no mbstring | PHP 8.6.1 | Gallery stays available |
| `check-package.php`, `test-helpers.php`, `test-languages.php` | PHP 8.3.6 | Passed |

Not tested: the live gallery, PHP 8.4 and 8.5, Piwigo 15 and 17, and ExtendedDescription. `tools/test-usability.py` was not run because it needs the maintainer's local galleries.

## 27 December 2026: why beta.3 to beta.7 had no visible effect

The live gallery served beta.7's static files (`posts.css`, `template/menubar_gjallarblog_bootstrap.tpl`), but `/blog` still rendered `Home</a>GjallarBlog` and `<dt><a>`. Of the 0.06-beta.2 to beta.7 packages, only the first beta.2 build (`gjallarblog-0.06-beta.2-before-ui-fixes.zip`) produces both. All packages used a fixed 1980-01-01 file time.

Reproduced on PHP 8.3.6 with OPcache on, using the plugin PHP, Bootstrap Darkroom's breadcrumb code and Piwigo's Smarty, with the database stubbed: extracting beta.7 over beta.2 kept the beta.2 output; changing only the file times gave the beta.7 output. OPcache on the live server was not inspected directly. This replaces the explanation in the next section, which assumed that beta.6 was running.

Beta.8, extracted over beta.2 in the same setup, renders `li.nav-item > a.nav-link` and a linked breadcrumb. A full Piwigo installation and the live gallery have not been tested with beta.8.

## 27 December 2026 source review

The checkout reviewed was `f4ed66e06d390ae391e8302e0044a86e6e4fbde5`, matching the current GitHub `main` commit on this date. The working tree was clean at the start of review. Beta.6 was uploaded and confirmed active on the live gallery. The compiled-template purge succeeded, but the public menu remained `<dt><a>` with computed weight 700 and the breadcrumb remained `Home</a>GjallarBlog`. Bootstrap Darkroom calls `str_replace($l_sep, ... , $title)` during breadcrumb cleanup, which strips a configured separator. Piwigo 16.5.0 `get_themeconf()` reads a Smarty variable, which is not reliable during `blockmanager_apply`; beta.7 selects from the active user theme ID instead and uses `&#160;` for the separator. Beta.7 is not tagged or published. Existing release tags and prior ZIPs remain untouched.

The repository contains 499 tracked files. The package builder takes the plugin subtree plus `LICENSE`, `NOTICE.md`, `README.md` and `CHANGELOG.md`; it does not take `tools/`, `docs/`, local evidence or gallery infrastructure. It excludes the unused `rss.png` and rejects symlinks. No dependency manifest or lockfile is present. The sole bundled library is HTMLPurifier **4.19.1**, matching [upstream's latest release](https://github.com/ezyang/htmlpurifier/releases) as of this review.

Fresh local checks:

| Check | Environment | Result |
|---|---|---|
| `php tools/check-package.php` | PHP 8.4.28 CLI | PASS: required files, metadata, storage, template references, CSS and 57 PHP syntax checks |
| `php tools/test-helpers.php` | PHP 8.4.28 CLI; `mbstring` and `gd` unavailable in this CLI installation | BLOCKED before checks: `mb_check_encoding()` is undefined; 0 helper checks ran |
| `php tools/test-release-version.php` | PHP 8.4.28 CLI | PASS: 25 version syntax cases |
| `node --check plugins/gjallarblog/editor.js` | Node.js 24.22.3 | PASS |
| `php tools/test-versioning.php` | PHP 8.4.28 CLI | BLOCKED: this checkout has no Piwigo core (`include/common.inc.php`) or disposable gallery |
| Piwigo integration/usability matrix | — | NOT RUN: no local Piwigo, database or disposable test infrastructure is available |
| `python tools/build-package.py --force` | Python 3.14.11, PHP 8.4.28 CLI | PASS: built 484 files under one `gjallarblog/` root; package validation and ZIP integrity passed; SHA-256 `c30cd7a1c54d7a83b4ff415df3111e0a37e4001679021ef46beec1fdc3aa364b` |

PHP 8.4.28 is behind the official 8.4.29 security patch. The PHP team lists 8.2.37, 8.3.38, 8.4.29, 8.5.14 and 8.6.1 as current security releases. PHP 8.6.1 fixes Apache-module use-after-free and memory-corruption issues plus a core temporary-file exhaustion issue; no corresponding plugin source change was indicated by this review. See the [official release notice](https://www.php.net/news/2026-12-17-1/php-8-2-37-php-8-3-38-php-8-4-29-php-8-5-14-and-php-8-6-1-released) and [8.6 changelog](https://www.php.net/ChangeLog-8.php). Piwigo **16.5.0** is the latest stable release and includes 16 security fixes; the live target runs Piwigo 16.5.0 with PHP 8.4.29. **17.0.0RC2** is the current prerelease and requires PHP 8.2 or newer. See the [16.5.0 release notes](https://piwigo.org/release-16.5.0) and [Piwigo news](https://piwigo.org/news). A Piwigo 17 RC2 forward-compatibility check remains separate from the current stable target. Piwigo 15.7.0/16.4.0 results below are historical and do not establish current security status.

The authenticated administration environment reports Piwigo **16.5.0**, PHP **8.4.29**, MariaDB **11.4.14**, and GD **2.3.3**. Before installation, Piwigo reported 18 installed extensions, 3 activated, and no GjallarBlog. The user completed a backup with the Piwigo Backup plugin and downloaded it to `backups-of-test-site_gallert.conram.com/` inside the project scope. The database gzip archive decompressed successfully and each of the four unique file ZIP parts passed integrity checks. A second copy of file part 3 is byte-identical to the first; both are preserved. No restore was attempted.

After the user placed the unpacked beta.2 folder under Piwigo's `plugins/` directory, Piwigo recognized GjallarBlog **0.06-beta.2** in the deactivated list. It was activated through Administration → Plugins. The current theme is Bootstrap Darkroom; Modus is also active, but was not separately rendered during this check. Five identifiable trial posts, each under 250 words, were published. The public home page displayed journal entries before albums, and the GjallarBlog menu link opened the journal. With the current three-entries-per-page setting, the journal showed three posts on page 1 and two on page 2. A trial entry rendered an existing “Ajas & Truls” photo using its gallery image URL; no image was uploaded, changed or deleted. Rich text, internal navigation, Unicode (including four-byte emoji), dates, page links and the dark theme layout rendered successfully. Album pages were configured Hidden and showed no journal block during browsing. The test did not exercise the editor's Insert image file-upload control or removal/uninstall behavior; existing gallery data was left intact.

The source review covered installation and update hooks, permission and CSRF checks, editor upload/insertion, sanitization and media delivery, navigation, removal, and retention. The beta.3 live pass found a combined-CSS cache issue that was not visible from local syntax checks. The image refinement's uploaded-file insertion control and image-list layout controls still need direct live interaction testing; the existing-image URL embed only validates rendered media in an article.

### Follow-up UI review

The live Bootstrap Darkroom markup showed that the blog-list breadcrumb ended in plain text, unlike the linked GjallarBlog crumb on a single-entry page. The menu link was wrapped in a `<dt>` and computed as bold (700) while neighboring theme menu links used 400. Beta.3 introduced the matching breadcrumb structure and a menu anchor class to restore normal inherited theme typography. The editor date help says that the native date/time control follows the browser locale for 12-hour or 24-hour display; the gallery timezone remains the publication timezone. The Configuration date format controls the date printed on entries and does not change the native picker.

The blog and single-entry pages both have a 120 px-high theme container above `#content`; this gap is part of the rendered theme layout, not the plugin's journal margin. The live markup does not establish whether that region reserves space for a header image. No global theme setting was changed. The menu's horizontal placement is managed under **Configuration → Menus** by ordering the Blog block alongside Albums and Discover. A user who wants it out of the top bar can hide or reposition it there while leaving **GjallarBlog → Settings → Show journal link** enabled.

After beta.3 upload, the plugin list showed version 0.06-beta.3 active. The public menu's `<dt>` was inside the theme's `<ul class="navbar-nav">`; the built-in links use `<li class="nav-item"><a class="nav-link">`. Beta.6 was installed and the Piwigo plugin manager reported version 0.06-beta.6 active. After the compiled-template purge, the public menu still rendered as `<dt><a>` at weight 700, and the breadcrumb DOM still showed no separator. Beta.7 reads Piwigo's active user theme ID for the Bootstrap Darkroom template and uses an encoded nonbreaking breadcrumb separator. Piwigo's [combined CSS guidance](https://github.com/Piwigo/Piwigo/wiki/Technical-changes-in-Piwigo-2.6) explains the retained beta.4 CSS version parameter.

The public journal's page 1 showed three entries and its Page 2 link opened the remaining two. Breadcrumb links and each entry's “Open entry” link lead to readable single-entry pages; the single-entry page provides a return-to-journal link and adjacent-entry navigation where available. The list and single-entry content use the active Bootstrap Darkroom font stack and color palette. A 500-word draft/preview check remains pending. Beta.7 has not yet been uploaded or live-tested.

### Live menu and layout settings observed

- **GjallarBlog → Settings → Show journal link:** enabled. This exposes the journal link in Piwigo's menu; Piwigo menu visibility settings still apply.
- **Configuration → Menus → Blog (`mbGjallarblog`):** visible (not marked Hide). Its order is controlled with the other menu blocks.
- **Gallery home:** `Before content`; entries appear before the home title/albums. `Hidden` or `After content` are alternatives.
- **Album pages:** `Hidden`; set `Before content` or `After content` to show the journal entries on album pages.
- **Entries per page:** `3`; controls full journal pagination and the number of recent entries shown on home/album pages.
- **Journal identity:** name `GjallarBlog`, description `Notes from the gallery`; the active theme supplies typography and colors.
- **Date/time picker (replaced in beta.13):** the browser locale chooses 12-hour or 24-hour picker display. The plugin's **Date format** only affects published entry dates.

## Historical beta.1 validation

Source version: **0.06-beta.1** (validated 22 October 2026 and merged into GitHub `main` on 23 October). It has no release tag or published package. This validation covers the menu, entry-number, Restore, recent-entry and date-format updates. All six Piwigo/PHP matrix combinations passed 51 integration, 30 helper and 84 usability/security checks per combination. Piwigo 15.7.0 and 16.4.0 each passed 57 version comparison/autoupdate checks, including the upgrade from 0.06-beta. A disposable removal lifecycle check confirmed Restore and reinstall preserve posts, settings and images, while explicit erase removes them after the plugin folder is gone. Earlier version results follow below in release order; raw test output and local gallery infrastructure are omitted from GitHub.

| Piwigo | PHP | Database | Result |
|---|---|---|---|
| 15.7.0 | 8.2.35 | MariaDB 11.4.13 | PASS |
| 15.7.0 | 8.3.36 | MariaDB 11.4.13 | PASS |
| 16.4.0 | 8.2.35 | MariaDB 11.4.13 | PASS |
| 16.4.0 | 8.3.36 | MariaDB 11.4.13 | PASS |
| 16.4.0 | 8.4.27 | MariaDB 11.4.13 | PASS |
| 16.4.0 | 8.5.12 | MariaDB 11.4.13 | PASS |

This verifies these exact combinations, not every Piwigo 15/16 patch or arbitrary plugin/theme combination. Piwigo 15 with PHP 8.4/8.5 was not tested or claimed. Use current security-patched core releases; compatibility with an older core does not establish its security support status.

## What was exercised

- Empty/populated home, journal, pagination, single entries, the retired feed redirect and malformed public routes/missing posts.
- Administrator edit/settings screens; missing and incorrect CSRF tokens; malformed IDs, arrays, title limits and zero page size.
- Ordinary users with valid session tokens denied access to both administration tabs. Guest requests cannot create posts.
- Create/edit/delete; apostrophes, escaped title markup, CJK characters and four-byte Unicode; journal settings, placement choices and feed-route retirement.
- Plugin deactivation, activation, uninstall, reinstall and reactivation preserve posts and settings. Removal-screen checks reject missing confirmation and read-only paths.
- On a separate writable Piwigo 16.4 gallery, the removal screen displayed the live entry count, removed the actual plugin directory, preserved and reloaded entries/settings when “keep” was selected, and erased them only after the typed confirmation. A fresh activation after erasure returned an empty journal. The temporary gallery and its database volume were deleted after the check.
- Helper checks for configuration fallback, object deserialization rejection, valid UTF-8 truncation, bounded pagination and invalid UTF-8/array rejection.
- Package metadata, required resources, template references, archive allowlist and 57 runtime PHP syntax checks.

The tests exposed an actual four-byte Unicode insertion failure caused by the core's default utf8 connection. Plugin table queries now scope utf8mb4 to the query and restore the previous connection charset. Alpha.2 stores configuration as ASCII-escaped JSON, with SQL escaping through the core callback, so four-byte characters, quotes and backslashes round-trip safely. The insert ID is captured before charset restoration, which otherwise resets it.

## Reproduction

The six-gallery matrix was run on the maintainer's Windows/WSL2 development environment with Docker Engine in Debian. The Docker setup, orchestration scripts, runtime archives, credentials and raw results stay local, so the exact environment cannot be recreated from this repository alone. Public source checks and focused tests remain in `tools/`. Runtime and credentials are not included in GitHub.

Official core downloads are pinned by SHA-256:

- Piwigo 15.7.0: `41b899cc2d8954bc3024c55b3476ced9104e530d328e6b647f3051f65744d6b6`
- Piwigo 16.4.0: `72c58a337a1a0639b6ad8dc8f5900a2781fc19091b60ae157eb2ee58c5431c17`

## Limits

This beta candidate is not an exhaustive security audit. MySQL, older/newer core patches, other themes, subdirectory/rewrite modes, optional ExtendedDescription integration, complete translations, and legacy migration remain unverified. Entry HTML is now allowlist-filtered on every output path and when saved; this does not establish immunity to every future sanitizer or integration defect. Broader static analysis and accessibility/theming work remain before an RC.

Earlier visual evaluation covered Modus home, album, journal and editor screens on the port-8088 gallery. Its banner is site configuration and demonstration artwork, not a plugin theme requirement. User-added evaluation content was excluded from the disposable matrix. The beta image controls and historical-date field are available in the local editor for hands-on review; the authenticated browser view has not yet been visually reviewed in this beta pass.

## Earlier versions in release order

## 0.1.0-alpha.2 usability and input checks

The additional HTTP usability/security suite checks quoted/Unicode settings, array rejection, malformed title/body/action fields, invalid UTF-8/control characters, title sanitization and character boundaries, 9,998/9,999/10,000/10,001-character body boundaries, retained errors, HTML sanitation, preview without publication, saved-entry pagination, confirmed deletion, RSS, theme-native menu markup, date-format choices, five-entry limits and entry navigation. The matrix summary records 84 checks per tested gallery for beta.1. The local runner, disposable gallery lifecycle and raw logs are kept out of GitHub.

The existing local gallery was backed up before deployment. Its original seven posts and banner fingerprints were unchanged by the code update. Ten additive test entries alternate short and long bodies (501–10,000 source characters), including a 255-character title; test data is not packaged.

Earlier alpha browser checks covered Modus public pages and the plugin editor at 320, 390, 768 and 1280 CSS-pixel viewport widths, plus light and dark administration. Beta automated coverage verifies the editor controls and endpoints; the new editor layout still needs hands-on review after signing in. This is viewport reflow testing, not a claim of separate 400% browser-zoom or screen-reader validation. Full accessibility certification and an additional public theme remain outside this beta's verified coverage.

## 0.03-alpha.1 versioning follow-up

The runtime change from 0.1.0-alpha.2 is its metadata version only. Version ordering and actual core autoupdate were exercised separately on Piwigo 15.7.0 and 16.4.0, including both legacy source versions, repeated checks and preservation of posts/settings. See VERSIONING.md and the versioning evidence files. The six-combination application matrix above is for 0.06-beta.1.

Verification result: **39 core versioning/upgrade checks passed on each of Piwigo 15.7.0 / PHP 8.3.35 and Piwigo 16.4.0 / PHP 8.4.26 (78 total)**. Both historical release transitions preserved a real post fixture and Unicode/quoted settings. The release-format validator separately passed 22 valid/invalid syntax cases.

## 0.04-alpha.1 settings, feed and removal follow-up

The settings, placement and retired-feed changes passed the updated 51 integration, 21 helper and 56 usability/security checks on Piwigo 15.7.0/PHP 8.3.35 and Piwigo 16.4.0/PHP 8.4.26. The writable removal flow passed on Piwigo 16.4.0/PHP 8.4.26, including folder absence, retained reinstall data and separately confirmed erasure. The standard compatibility matrix checks read-only removal refusal.

## 0.05-beta.1 image and date follow-up

All six Piwigo/PHP matrix combinations passed 51 integration, 27 helper and 70 usability/security checks. This includes historical date parsing, invalid/future date rejection, PNG upload validation, active SVG rejection, media delivery, caption and placement sanitization, and CSRF rejection. Piwigo 15.7.0/PHP 8.3.36 and Piwigo 16.4.0/PHP 8.4.27 each passed 43 version comparison/autoupdate checks, including migration from both published 0.1.0 alpha versions and post/settings preservation. The disposable Piwigo 16.4.0 removal test passed with a real uploaded image: keep/reinstall preserved and served it; confirmed erasure removed the plugin folder and media directory and left a fresh journal empty.

## 0.06-beta settings, navigation and title follow-up

The 0.06-beta matrix passed six Piwigo/PHP combinations at 51 integration, 28 helper and 77 usability/security checks each. This historical run covered plain-text titles, one shared journal name, button-style shortcuts, the separate removal tab, and previous/next entry links. The beta.1 results above extend it.

## 0.06-beta.1 follow-up

The replacement candidate was retested for native-theme menu markup, absence of public database IDs, Restore/removal descriptions, a strict five-entry limit, placement guidance against Piwigo's template slots, and three safe date-format choices. Current compatibility and lifecycle evidence is summarized at the top and in the refreshed evidence files.

