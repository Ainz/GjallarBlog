# Development

The repository is laid out like the plugin folder in Piwigo: `main.inc.php` and the other PHP files at the top, with `include/`, `language/` and `template/`. Tests and build tools are in `tools/`, documentation is in `docs/`; neither is part of the package.

`python tools/build-package.py` checks the source and creates `dist/GjallarBlog-<version>.zip`. It needs Python 3 and PHP. The [release process](VERSIONING.md#release-process) describes every step.

To add a language:

1. Copy `language/en_UK/` and name the copy after Piwigo's language code, such as `it_IT`.
2. Translate `description.txt` and the right-hand texts in `plugin.lang.php`.
3. Add the code to `gjallarblog_languages()` in `include/functions.inc.php`, and to `tools/test-languages.php`, which reports missing texts.

## Project records

- [Decision log](DECISIONS.md): what was decided, and why
- [Build history](BUILDS.md): every package with its checksum
- [Validation](VALIDATION.md): what was tested, and what was not
- [Versioning](VERSIONING.md): version numbers and the release process
- [Attribution and licensing](../NOTICE.md), [origin of the code](UPSTREAM.md) and [migration from Evil_Blog](LEGACY-MIGRATION.md)
