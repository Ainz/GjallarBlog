GjallarBlog **0.99beta** is a journal for Piwigo galleries: news and stories with pictures, on a page of its own or beside the albums.

- Write in a visual editor with headings, lists, tables, quotes, code, links, images and text alignment. The HTML source is one click away.
- Paste or upload PNG, JPEG and WebP images. Large photos are shrunk in the browser first.
- Date entries back in time, in the format you choose.
- The journal follows the gallery's theme and language: English, Chinese, Spanish, Arabic, French, Portuguese, Russian, German, Indonesian and Japanese.
- Show full entries, or excerpts with a "Read more" link in your own words.
- New installations show the journal only on its own page. You can add the latest entries above or below the albums.
- The administration pages look like Piwigo's own, light and dark, and can be used with the keyboard.
- Removing the plugin keeps entries, images and settings unless a webmaster chooses to erase them.

**Status:** test version, not published on GitHub or piwigo.org. It runs on the maintainer's gallery with Piwigo 16.5.0 and PHP 8.4.29. [Validation](VALIDATION.md) lists the tests and what was not tested.

**Updating:** from 0.23beta or later, delete the folder `plugins/GjallarBlog/` on the server and upload the new one. Do not use the Removal tab for this. Entries, images and settings stay. From 0.06-beta.22 or earlier, including the published alphas, follow the steps under [Updating](GUIDE.md#updating) in the guide.

**Limits:** one journal without categories, no drafts or future dates, at most 50,000 characters of HTML per entry, no text flow around images, no colours, fonts or video.

The [changelog](../CHANGELOG.md) lists all changes since the last published package, 0.04-alpha.1.
