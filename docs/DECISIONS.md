# Decision log

What was decided about GjallarBlog, when and why. "Owner" is the maintainer. The [changelog](../CHANGELOG.md) lists the resulting changes, [validation](https://github.com/Ainz/GjallarBlog/blob/v1.0.0/docs/VALIDATION.md) the tests and [build history](https://github.com/Ainz/GjallarBlog/blob/v1.0.0/docs/BUILDS.md) every package, both up to 1.0.0. The newest decision comes first in each section.

**Sections**

- [Administration pages](#administration-pages)
- [Development and publishing](#development-and-publishing)
- [Editor and images](#editor-and-images)
- [Identity, license and versions](#identity-license-and-versions)
- [Journal and placement](#journal-and-placement)
- [Languages, dates and times](#languages-dates-and-times)
- [Open](#open)

## Administration pages

| Date | Decision | Reason |
|---|---|---|
| 2027-01-01 | The title of the page is the plugin's name, with nothing above it. Logo, version, author and links move to a last tab, About. Replaces the section that opens and closes of 2026-12-30, and the tabs of that day. | Piwigo's guide for plugins asks for it since this review ([issue #8](https://github.com/Ainz/GjallarBlog/issues/8)). All plugins should look alike there. |
| 2027-01-01 | Remove the Removal tab. Say what erases the journal in the About tab and in the plugin's description, which Piwigo shows in the menu with Delete and Restore. | Piwigo's own buttons now do its job. They ask for confirmation, but do not say that the journal goes too. An inactive plugin cannot add a warning of its own; its description is always shown. |
| 2026-12-30 | Show the logo only while that section is open, close beside the text. The title and the arrow never move, and nothing is animated. | Chosen by the owner from a clickable mock-up with two versions. In the other one the title slid aside for the logo. In 0.93beta to 0.98beta the logo was always visible, first at 60 and then at 82 pixels, and took up space on every tab. |
| 2026-12-30 | Author, version and logo stand above the page title, in a section that opens and closes and starts closed. | The same idea as on conram.it. |
| 2026-12-30 | Set off the introduction on each tab with a thin line, not a shaded background, and show the links to places on the page in bold. | The first lines ran together with the content. Piwigo's own pages have no introduction to copy. In the light theme a shaded box has the grey of the input fields and is mistaken for one. |
| 2026-12-30 | Differ from that style in three things: darker text, underlined links in running text, and real tick boxes drawn with Piwigo's icons. | Piwigo's palest text has a contrast of 2.2:1, where 4.5:1 is the usual minimum. Piwigo hides its tick boxes, so the keyboard cannot reach them. |
| 2026-12-30 | Use Piwigo's own style, with its classes and icons where they exist. Texts and order stay as they were. | The pages had boxes, blue buttons and dark panels of their own and looked foreign in Piwigo. The owner found the structure fine, but not the style. |
| 2026-12-30 | Tabs Entries, Layout, Options and Removal, each with an introduction and a row of links. | One Settings tab had become too long. |
| 2026-12-28 | Use the approved logo unchanged in the administration. | Owner's decision. |

## Development and publishing

| Date | Decision | Reason |
|---|---|---|
| 2027-01-01 | One place for development: `plugins/GjallarBlog/` in the maintainer's work folder, next to the folders of the galleries. In it, `github` is the only source and is pushed from there; `releases`, `test`, `backups` and `logo` lie beside it. Galleries get the package from `releases`, never the checkout. | Owner's decision. The plugin will run on several galleries, and a development copy for each would drift apart. Backups and test logins now lie outside the Git folder. The names follow Piwigo's own `plugins/GjallarBlog/`. |
| 2027-01-01 | Before every release, empty `_data` on a test gallery and check that entries, images and settings are intact. Also test every way to update, deactivate and remove the plugin. | The Piwigo team, not our tests, found that the images were in a cache folder. |
| 2027-01-01 | Compare the whole plugin with Piwigo's guide for plugins. Fixed in 1.0.1: a hard-coded path to Piwigo's resized pictures, and missing redirect files in folders. Left for later: links that follow Piwigo's settings for addresses, and templates that a theme can replace. | Owner's question: how was the cache folder missed? The place came from the first image uploads in October 2026, and no reason was recorded, so nobody questioned it. The two left for later are not faults and would change more than a correction should. |
| 2027-01-01 | Give this log an index, sort its sections alphabetically and show the newest decision first. | Owner's decision. The latest decisions should be easy to find. |
| 2027-01-01 | Put this decision log back on GitHub, with a link in the README. | Owner's decision. Every step should be documented and traceable, like tickets in a support organisation. |
| 2027-01-01 | Say "among the albums" instead of "beside the albums" in all texts. | Owner's decision. "Beside" promises a position in the layout that the plugin does not have. |
| 2027-01-01 | Link to support on the Piwigo forum and in GitHub Discussions in the author panel (now the About tab), and remove the email address there. It stays on Piwigo's plugin card and, for security problems, in the README and the manual. | Owner's decision: questions belong where others can read the answers. |
| 2026-12-31 | Keep only the plugin, the manual, the guide, the limitations and the license files on GitHub. Tools, records, the archive and the full-size logo are in `maintainer/`, which Git ignores. | Owner's decision: remove what is not strictly needed. Visitors do not use these files. They remain in the Git history up to 1.0.0. This log came back on 2027-01-01. |
| 2026-12-31 | Delete a single entry with one confirmation, the browser's question that names it. Erasing all data on the Removal tab keeps its name field and tick box. | Owner's decision. Two confirmations for one entry were too many; erasing the whole journal should stay hard. |
| 2026-12-31 | Show an entry over the word limit in full, without a link, when the excerpt would leave nothing out. Words in captions and tables still count. | A link to more text must lead to more text. |
| 2026-12-31 | Keep the README short. Limitations, the guide and development notes have files of their own in `docs/`. | Owner's decision. People prefer short texts, and can open the details they need. |
| 2026-12-31 | Give the plugin a repository of its own name, Ainz/GjallarBlog, with the plugin's files at the top level. Before, it was Ainz/piwigo with the plugin in `plugins/gjallarblog`. | The repository looked like a copy of Piwigo, and the plugin had no front page of its own. Other Piwigo plugins are laid out this way too. |
| 2026-12-31 | The version for piwigo.org and GitHub is 1.0.0. Build it once piwigo.org has given the plugin its number. | The number must be in the Plugin URI for galleries to see updates, and the same package can then be published in both places. |
| 2026-12-31 | Name human direction and extensive testing first, and with emphasis, wherever AI is credited. | Owner's decision. The owner set the goals, decided the design and tested the plugin on a live gallery, and readers should know it. |
| 2026-12-30 | 0.99beta is approved. Next: update GitHub, write a manual as a PDF, submit to piwigo.org and, once it is accepted, write in the Piwigo forum. | The owner's plan. |
| 2026-12-30 | Commit a build only after the live check and the owner's approval of the look. | Git should hold versions that are known to work. |
| 2026-12-30 | Leave out themes that do not match the gallery's Piwigo version when testing. | Their faults would say nothing about the journal. |
| 2026-12-30 | Delete the plugin folder on the server before every upload. | The upload of 0.94beta did not shorten files that had become smaller. The ends of the old files stayed behind, and the journal stopped with a parse error. |
| 2026-12-29 | Do not keep every old package. This log, the build history and Git replace them. | Too many files. The latest builds stay until the owner has approved a successor. |
| 2026-12-28 | Publish on piwigo.org/ext as a ZIP, not from Git. | The site expects the plugin in the root of a repository; ours was in a subfolder until 2026-12-31. The ZIP also leaves out documentation and tools. |
| 2026-12-28 | Lay out the source by Piwigo's coding guidelines, in a build without other changes. | Readable source for the Piwigo team's review, and a comparison that proves nothing else changed. |
| 2026-12-27 | Packages carry their build time. | A fixed file time of 1980 made the server's PHP cache keep running beta.2, so beta.3 to beta.7 had no visible effect. |
| 2026-12-27 | Work with local files. The owner uploads and checks each build on the live gallery. | GitHub follows later, on the owner's word. |

## Editor and images

| Date | Decision | Reason |
|---|---|---|
| 2027-01-01 | Keep uploaded images in `local/GjallarBlog/` and move existing ones during the update. Copy, compare, then delete the old file; what cannot be moved stays in use, and administrators are told. | `_data` is Piwigo's cache: it may be emptied at any time and is often left out of backups, so images would be lost one day ([issue #9](https://github.com/Ainz/GjallarBlog/issues/9)). |
| 2027-01-01 | Hand entries to the Extended Description plugin when it is active, and add no rules of our own for its codes. That plugin decides what they show, including photos from private albums. Meant for a version after 1.0.1. Replaces the decision of the same day to let only chosen codes through. | Advice from the Piwigo team, accepted by the owner in the [forum thread](https://piwigo.org/forum/d/35036-gjallarblog-a-journal-for-your-gallery-support-and-feedback): only administrators write entries, so a photo is shown because one of them chose to show it. Also corrects "Nothing is built yet" below: 1.0.1 already passes entries to that plugin, but the journal's HTML filter runs afterwards and removes scripts, styles and most layout from the result. |
| 2027-01-01 | Consider support in 1.1.0 for the codes of the Extended Description plugin, such as `[photo id=46]`, when that plugin is installed. No list of codes in the editor, only a remark in its introduction that they work. Nothing is built yet. | Owner's wish: some people look for such codes, others never will. Security comes first, so the questions under [Open](#open) must be answered before it is built. |
| 2026-12-30 | Mark the direction of each block when a page is shown, not in the stored entry, and leave tables and code as they are. | Entries stay as written, and the columns of a table must not change places because of one word. |
| 2026-12-30 | Always underline links inside entries, against the theme if needed. | In Modus and OS_glass_dark_2 they look like ordinary text. This is an exception to following the theme. |
| 2026-12-30 | Allow 50,000 characters per entry instead of 10,000. | Ordinary entries stopped at about 1,600 words. The database column holds far more. |
| 2026-12-30 | Add image sizes when a page is shown, not to the stored entry. | Old entries benefit too, and nothing that the author wrote changes. |
| 2026-12-29 | Editing on a phone is not a goal. | It works on the owner's phone, but journals are written at a desk. |
| 2026-12-29 | Add alignment, but no text flow around images, colours or fonts. | Wrapped text breaks easily on narrow screens; colours and fonts belong to the theme. |
| 2026-12-29 | A click in the editor selects an image and never follows a link. | Authors expect to edit what they click. |
| 2026-12-29 | Write an own visual editor, without third-party code, and say above it why it exists. | Piwigo has no editor of its own. Standard Piwigo tools are preferred where they exist, so this can change when EditorPlus fits. |
| 2026-12-29 | Postpone support for EditorPlus, Piwigo's current editor plugin. | It removes CSS classes, which the journal needs for images and alignment, and does not load on plugin pages. |
| 2026-12-29 | Do not use the FCK Editor plugin. | It bundles CKEditor 3.5.2 from 2011, which is older than known security fixes. |
| 2026-12-28 | Wrap long lines in code blocks. | The owner does not want scrollbars. |
| 2026-12-28 | Shrink large photos in the browser before upload, to at most 2560 pixels. | Phone photos exceed common upload limits. The other option was to refuse them with a message. |
| 2026-10-21 | Filter all entries through an HTML allowlist with the bundled HTML Purifier. | Entries are HTML, and scripts or foreign styles must not reach visitors. |

## Identity, license and versions

| Date | Decision | Reason |
|---|---|---|
| 2027-01-01 | Keep only the unchanged license text in LICENSE. The sentence "version 2 or (at your option) any later version" stays in README.md and NOTICE.md. The license itself does not change. | With a paragraph of ours on top, GitHub did not recognise the license. |
| 2026-12-30 | Name Rikard Malmborg (Ainz) as author, "developed and maintained", not "written by". | The plugin derives from Evil_Blog. |
| 2026-12-30 | A credit block in `main.inc.php` in every build, a short notice in our other files, none in files from Piwigo or HTML Purifier. | The owner wants author, helpers, license and origins visible in the code. The build check refuses a package without it. |
| 2026-12-30 | Keep GPL version 2 or later. | Confirmed by the owner. Same license as Piwigo, and recipients may choose version 3. |
| 2026-12-29 | Skip 0.30 to 0.90. The first full release is 1.0.0; everything before it is a beta or release candidate. | The number should show that the release is near. This replaces the plan to start at 1.0.1. |
| 2026-12-28 | The plugin card names only the current author, with links to GitHub and a contact address. EvilKant is credited in NOTICE.md and README.md. | Questions should reach the person who maintains the plugin. |
| 2026-12-28 | GPL version 2 or later instead of version 3. | Same license as Piwigo. The owner confirmed being the author of the earlier contributions, including those under the name SecCon, so no other consent was needed. |
| 2026-12-28 | Short versions: 0.06-beta.22 is followed by 0.23beta. | The old numbers were hard to read. |
| 2026-12-28 | Write the name as GjallarBlog everywhere, including the plugin folder. Database tables, configuration key, CSS classes and PHP names stay lowercase. | One spelling for users, without converting any data. Costs older installations a one-time folder change. |
| 2026-10-21 | Two-part version numbers, starting at 0.03-alpha.1. | Owner's preference. 0.01 would have sorted before the published 0.1.0 alphas. Replaced on 2026-12-28. |
| 2026-10-20 | No automatic migration from Evil_Blog. | No real legacy database was available for testing. See [migration assessment](https://github.com/Ainz/GjallarBlog/blob/v1.0.0/docs/LEGACY-MIGRATION.md). |
| 2026-10-20 | Continue Evil_Blog by EvilKant as a separate plugin with its own name, folder, settings and tables. Keep the original Git history and credits. | The original is not maintained. Separate storage means that neither plugin can damage the other's entries. |

## Journal and placement

| Date | Decision | Reason |
|---|---|---|
| 2027-01-01 | Uninstalling, deleting and restoring the plugin erase entries, images and settings. Deactivating and updating keep them. Replaces the decision of 2026-10-21. | Owner's decision after the review ([issue #10](https://github.com/Ainz/GjallarBlog/issues/10)). Piwigo expects a plugin to leave nothing behind, and deactivating already covers those who only want a pause. |
| 2026-12-30 | No "Open entry" link. A link below an entry appears only when text was cut. | It led to the same text again, and stood beside "Read more" with no clear difference. |
| 2026-12-30 | The number of words alone decides whether an entry is shortened. Words in tables and captions count. | Short entries lost tables and images for no visible reason. |
| 2026-12-30 | No hyphenation. | It belongs in Piwigo's core. Browsers hyphenate by the language of the page, which is the visitor's and not the entry's. |
| 2026-12-30 | The "Read more" text is translated, and can be replaced in an input box. An empty box means the translation. | The text is too important to be fixed. |
| 2026-12-30 | Excerpts are an option, off by default. The administrator chooses the number of words. | Full entries remain the normal view. |
| 2026-12-29 | One Add/Edit link per page, for administrators only. | One per entry would clutter the page. On phones it sits at the left; not worth changing. |
| 2026-12-29 | No fixed visitor texts that belong in the settings, such as "Gallery journal". Translated navigation labels stay. | The gallery owner decides what the journal is called. |
| 2026-12-29 | 1 to 999 entries on the journal page, 1 to 5 on home and album pages, as separate settings. | The earlier limit of five made sense only beside albums. |
| 2026-12-29 | New installations show the journal only on its own page. | Out of the box, the plugin must not disturb the site's album hierarchy. Users try other placements themselves. |
| 2026-12-28 | Offer removal of the menu entry and the data folder on the Removal tab. | An uninstall should be able to leave nothing behind. |
| 2026-12-28 | One journal per gallery. Categories may come in a later version; several separate blogs will not. | Categories cover the need with much less complexity. |
| 2026-12-27 | The menu entry and journal follow the active Piwigo theme, without styling of their own. | The journal should look like part of the gallery. |
| 2026-10-21 | Uninstalling keeps entries, images and settings. Erasing needs a webmaster and a typed confirmation. | Nobody should lose a journal by accident. Replaced on 2027-01-01. |
| 2026-10-21 | No RSS feed of its own; the old address redirects to Piwigo's feed. | RSS belongs to Piwigo. |

## Languages, dates and times

| Date | Decision | Reason |
|---|---|---|
| 2026-12-30 | Ten languages after all: add Indonesian, German and Japanese. | The next most spoken languages that Piwigo supports. Hindi, Bengali and Urdu cannot be used in Piwigo. |
| 2026-12-29 | Date and time settings only choose how dates are written. No timezone setting and no free format field. | The language follows Piwigo and the time follows the server. A second timezone could disagree with the gallery. |
| 2026-12-28 | Separate fields for date and time. The time is typed, in 24-hour or 12-hour format. | The browser's combined picker was awkward and followed the browser, not the gallery. |
| 2026-12-28 | Support only the most spoken languages: English, Chinese, Spanish, Arabic, French, Portuguese and Russian. | The owner asked for the ten most spoken; Piwigo supports seven of them. Swedish, German, Danish, Norwegian, Dutch and a separate Brazilian Portuguese existed only in 0.06-beta.18 and are kept in [archive](https://github.com/Ainz/GjallarBlog/tree/v1.0.0/docs/archive/languages-0.06-beta.18). |
| 2026-12-28 | Remove the unfinished languages inherited from Evil_Blog. | They were incomplete and not used. |
| 2026-12-28 | Where a translation is missing, load nothing instead of the English file. | Plugin texts override Piwigo's own words in the whole gallery. |
| 2026-12-28 | Use the language selected in Piwigo; no language setting of its own. | Piwigo already has one. |

## Open

- Do not create another repository named Ainz/piwigo. That would end the redirects from the old addresses.
- Showing the time on public pages.
- A review of the translations by fluent readers.
- A shorter top level for the plugin, considered for 1.1.0: PHP files that Piwigo does not need there go to `include/`, CSS, scripts and the logo to a folder of their own.
- Support for EditorPlus, once it keeps CSS classes and loads on plugin pages.
- Codes of Extended Description in entries, for a version after 1.0.1:
  - The journal's HTML filter must run before that plugin instead of after it, so that entries are still filtered and the plugin's output is shown unchanged.
  - To be tested with the plugin installed: galleries and sliders, `[redirect]` in an entry that is listed with others, excerpts, and entries with codes when the plugin is missing.
