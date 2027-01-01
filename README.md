# GjallarBlog

<img src="gjallarblog-logo.png" alt="GjallarBlog logo" width="300" align="right">

**A&nbsp;journal for your Piwigo photo gallery.**

GjallarBlog is for galleries with a story to tell: news and notes with pictures, on a page of their own or among your albums. You write in a visual editor, and the journal follows your gallery's theme and language.

Version 1.0.1 is for Piwigo 16 and 17. Get it in Piwigo's own plugin list, from [piwigo.org](https://piwigo.org/ext/extension_view.php?eid=1149) or under Releases.

[See it live](https://www.gallery.conram.com/index.php?/blog) · [User manual](docs/GjallarBlog-manual.pdf) · [Limitations](docs/LIMITATIONS.md) · [Releases](https://github.com/Ainz/GjallarBlog/releases) · [Issues](https://github.com/Ainz/GjallarBlog/issues)

![License](https://img.shields.io/badge/License-GPL%20v2%2B-blue)
![Version](https://img.shields.io/badge/Version-1.0.1-brightgreen)
![Piwigo](https://img.shields.io/badge/Piwigo-16%20%7C%2017-ff7700)
![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)

## What it does

- A visual editor for text, tables, links and images, with the HTML one click away
- Paste or upload pictures; large photos are made smaller first
- Full entries, or excerpts with a "Read more" link
- Follows your gallery's theme and language, with ten languages included
- Your journal stays when you update or deactivate the plugin; deleting the plugin in Piwigo removes it

![A journal page in the theme Bootstrap Darkroom: an entry with a title, a date and a large picture](docs/screenshots/journal.jpg)

| Write | Set up | Light or dark, as in Piwigo |
|---|---|---|
| ![The visual editor with its toolbar, an entry and pictures on a line](docs/screenshots/editor.png) | ![The Layout tab in Piwigo's light administration theme](docs/screenshots/layout.png) | ![The Layout tab in Piwigo's dark administration theme](docs/screenshots/layout-dark.png) |

## Installation

You need Piwigo 16 or 17, and PHP 8.2 or newer with `mysqli`, `mbstring` and, for uploading images, GD with WebP support.

**In Piwigo:** open Plugins → Add New Plugin, find GjallarBlog, install and activate it. Then write on the Entries tab. The journal is at `index.php?/blog`.

**By hand:**

1. Unpack `GjallarBlog-<version>.zip` and upload the folder `GjallarBlog/` to `plugins/` on your server. GitHub's green "Code" button gives you the source instead, not this package.
2. In Piwigo, open Plugins and activate **GjallarBlog**.

**Updating:** use Plugins → Check for updates in Piwigo. By hand, delete the folder `plugins/GjallarBlog/` on the server, then upload the new one. Entries, images and settings stay. Do not use Delete or Restore on Piwigo's Plugins page for this: they erase the journal. Versions up to 0.06-beta.22 need [a few more steps](https://github.com/Ainz/GjallarBlog/blob/main/docs/GUIDE.md#updating).

## Good to know

- Journal entries are visible to everyone who can open the gallery, whatever the restrictions on albums.
- There is one journal per gallery, without drafts or categories. See all [limitations](docs/LIMITATIONS.md).

## More

- [User manual](docs/GjallarBlog-manual.pdf) (PDF, 26 pages): every step with pictures
- [Guide](docs/GUIDE.md): the same in short, with backup, updating and translating
- [Limitations and compatibility](docs/LIMITATIONS.md)
- [Changelog](CHANGELOG.md): what changed in each version
- [Decision log](docs/DECISIONS.md): what was decided, when and why

Ask for help on the [Piwigo forum](https://piwigo.org/forum/d/35036-gjallarblog-a-journal-for-your-gallery-support-and-feedback) or in [GitHub Discussions](https://github.com/Ainz/GjallarBlog/discussions). Report faults under [GitHub issues](https://github.com/Ainz/GjallarBlog/issues). Please send security problems privately to dev@conram.it first.

## Credits and license

GjallarBlog is developed and maintained by Rikard Malmborg (Ainz), [conram.it](https://www.conram.it). It derives from **Evil_Blog by EvilKant** and keeps its Git history. Piwigo's translators contributed to it.

**Human direction and extensive testing:** Rikard Malmborg set the goals, made the design decisions and tested the plugin on a live Piwigo gallery. Claude (Anthropic) wrote most of the current code under that direction, with additional review and input by ChatGPT (OpenAI).

GNU General Public License, version 2 or (at your option) any later version. See [LICENSE](LICENSE) and [NOTICE.md](NOTICE.md).
