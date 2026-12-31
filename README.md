<p align="center">
  <img src="gjallarblog-logo.png" width="350" alt="The GjallarBlog logo">
</p>

<h1 align="center">GjallarBlog</h1>

<p align="center">
  <b>A journal for your <a href="https://piwigo.org">Piwigo</a> photo gallery.</b><br>
  News and stories with pictures, on a page of their own or beside your albums.
</p>

<p align="center">
  <a href="https://www.gallery.conram.com/index.php?/blog">See it live</a> ·
  <a href="#installation">Installation</a> ·
  <a href="docs/GUIDE.md">Guide</a> ·
  <a href="docs/LIMITATIONS.md">Limitations</a> ·
  <a href="https://github.com/Ainz/GjallarBlog/issues">Report a fault</a>
</p>

![A journal page in the theme Bootstrap Darkroom: an entry with a title, a date and a large picture](docs/screenshots/journal.jpg)

**Version 1.0.0**, the first full release, for Piwigo 16 and 17. Get it from [piwigo.org](https://piwigo.org/ext/extension_view.php?eid=1149) or from [Releases](https://github.com/Ainz/GjallarBlog/releases).

## What it does

- A visual editor for text, tables, links and images, with the HTML one click away
- Paste or upload pictures; large photos are made smaller first
- Full entries, or excerpts with a "Read more" link
- Follows your gallery's theme and language, with ten languages included
- Your entries stay when the plugin is removed, unless you choose to erase them

| Write | Set up | Light or dark, as in Piwigo |
|---|---|---|
| ![The visual editor with its toolbar, an entry and pictures on a line](docs/screenshots/editor.png) | ![The Layout tab in Piwigo's light administration theme](docs/screenshots/layout.png) | ![The Layout tab in Piwigo's dark administration theme](docs/screenshots/layout-dark.png) |

## Installation

You need Piwigo 16 or 17, and PHP with `mysqli`, `mbstring` and, for uploading images, GD with WebP support.

**In Piwigo:** open Plugins → Add New Plugin, find GjallarBlog, install and activate it. Then write on the Entries tab. The journal is at `index.php?/blog`.

**By hand:**

1. Unpack `GjallarBlog-<version>.zip` and upload the folder `GjallarBlog/` to `plugins/` on your server. GitHub's green "Code" button gives you the source instead, not this package.
2. In Piwigo, open Plugins and activate **GjallarBlog**.

**Updating:** use Plugins → Check for updates in Piwigo. By hand, delete the folder `plugins/GjallarBlog/` on the server, then upload the new one. Entries, images and settings stay. Do not uninstall the plugin or use its Removal tab for this. Versions up to 0.06-beta.22 need [a few more steps](https://github.com/Ainz/GjallarBlog/blob/main/docs/GUIDE.md#updating).

## Good to know

- Journal entries are visible to everyone who can open the gallery, whatever the restrictions on albums.
- There is one journal per gallery, without drafts or categories. See all [limitations](docs/LIMITATIONS.md).

## More

- [Guide](docs/GUIDE.md): writing, settings, updating, backup and removal
- [Limitations and compatibility](docs/LIMITATIONS.md)
- [Changelog](CHANGELOG.md) and [release notes](docs/RELEASE-NOTES.md)
- [Development](docs/DEVELOPMENT.md): building, translating and project records

Report faults under [GitHub issues](https://github.com/Ainz/GjallarBlog/issues). Please send security problems privately to dev@conram.it first.

## Credits and license

GjallarBlog is developed and maintained by Rikard Malmborg (Ainz), [conram.it](https://www.conram.it). It derives from **Evil_Blog by EvilKant** and keeps its Git history. Piwigo's translators contributed to it.

**Human direction and extensive testing:** Rikard Malmborg set the goals, made the design decisions and tested the plugin on a live Piwigo gallery. Claude (Anthropic) wrote most of the current code under that direction, with additional review and input by ChatGPT (OpenAI).

GNU General Public License, version 2 or (at your option) any later version. See [LICENSE](LICENSE) and [NOTICE.md](NOTICE.md).
