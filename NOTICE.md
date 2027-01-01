# Attribution and licensing

GjallarBlog is developed and maintained by Rikard Malmborg (Ainz) and derives from **Evil_Blog by EvilKant**, via Ainz/evileblogupdate. Piwigo translation contributors retain their notices. The original plugin is at https://piwigo.org/ext/index.php?eid=611 , and this repository keeps the Git history of the work that began with it.

GjallarBlog is distributed under the **GNU General Public License, version 2 or (at your option) any later version**. The full text is in LICENSE. This is the license of Piwigo itself. No claim is made to exclusive authorship of other contributors' work.

Up to 0.23beta, GjallarBlog was distributed under GPL version 3. The maintainer changed this with 0.24beta.

Some translation files come from Piwigo and refer to COPYING.txt. Piwigo's notice, also GPL version 2 or later, and the license text are supplied as COPYING.txt and LICENSE.txt for those files.

EvilKant's Evil_Blog carries no license file or license header of its own. The GPL version 3 file came from the GitHub repository Ainz/evileblogupdate, not from EvilKant. Piwigo regards every plugin as derived from Piwigo, which implies a GPL version 2 compatible license. GjallarBlog is not published under the old extension identity 611.

A comparison of 0.92beta with the original code (30 December 2026) found no unchanged code file except `index.php`, a redirect that Piwigo plugins share. The other lines in common are calls to Piwigo, its usual comments and similar short lines.

**Human direction and extensive testing:** Rikard Malmborg set the goals, made the design decisions and tested the plugin on a live Piwigo gallery. Claude (Anthropic) wrote most of the current code under that direction, with additional review and input by ChatGPT (OpenAI). ChatGPT also wrote parts of the earlier versions.

Copyright (C) 2024-2027 Rikard Malmborg / CONRAM.IT and contributors. The main file, `main.inc.php`, names the author, helpers, license and origin; our other files carry a short notice. Files from Piwigo and HTML Purifier keep their own notices and nothing else.

The icons on the administration pages come from the icon font that Piwigo loads there. No font is part of the package. The icons in the editor's toolbar were drawn for GjallarBlog.

The unused inherited RSS bitmap is not part of the plugin package; its historical copy remains in Git history.

## Bundled HTML Purifier

HTML Purifier **4.19.1**, copyright Edward Z. Yang and contributors, is bundled under LGPL version 2.1 or later. Its unmodified library source, LICENSE and CREDITS are in `include/vendor/htmlpurifier/`. The plugin's configuration wrapper is separate. See https://github.com/ezyang/htmlpurifier/tree/v4.19.1 .

Pinned upstream commit: `5e0539132d934f936fbae2c88b55d58f9438623f`.
Fetched source archive SHA-256: `098323d473a534bf5429ff3ddb32667808306f83436c4f62adf8295baad0135f`.
