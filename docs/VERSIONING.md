# GjallarBlog versioning

Adopted 28 December 2026 by the owner's decision, revised 29 December 2026. Versions are strings, never decimal numbers.

## Convention

- Before 1.0.0: `0.NN`, with `beta` attached for test versions. Examples: `0.23beta`, `0.24beta`, `0.99beta`. The number has at least two digits and goes up with every build; after `0.99`, `0.100` is valid. `0.29beta` is followed by `0.91beta`; the numbers between them were skipped because 1.0.0 is near.
- 1.0.0 is the first full release. From then on: `release.major.minor`, for example `1.0.0`, `1.0.1`, `1.1.0`. A test version may end in `beta`.
- `0.23beta` sorts before `0.23`, and `0.99beta` before `1.0.0`.
- Git tag: `v0.23beta`; release title: `GjallarBlog 0.23beta`; package: `GjallarBlog-0.23beta.zip`; plugin header: `Version: 0.23beta`. Never overwrite a published tag or asset.
- GitHub `prerelease=true` for versions ending in `beta`, `false` for the others.

Earlier versions, from `0.1.0-alpha.1` to `0.06-beta.22`, keep their names. `0.06-beta.22` is followed by `0.23beta`; Piwigo and PHP sort it after all of them.

**0.95beta** is the current version. It is not published. [Build history](BUILDS.md) lists every package with its checksum. The builder stamps files with the build time (UTC), so two builds of the same source have different checksums.

## History of the convention

- 20 and 21 October 2026: `0.1.0-alpha.1` and `0.1.0-alpha.2`, with three numbers.
- 21 October 2026: two numbers, starting at `0.03-alpha.1`. Piwigo sorts `0.01-alpha.1` before `0.1.0-alpha.1`, so the numbering could not restart at 0.01.
- 28 December 2026: `0.06-beta.22` is followed by `0.23beta`.
- 29 December 2026: `0.29beta` is followed by `0.91beta`, and 1.0.0 becomes the first full release.

Published tags, release texts, packages and checksums stay unchanged. Do not create aliases for them.

## Piwigo handling

Inspected the actual pinned Piwigo 15.7.0 and 16.4.0 core sources used by the compatibility galleries:

- `include/functions.inc.php`: `safe_version_compare` ultimately calls PHP's `version_compare`, with handling for single-letter Piwigo revision names. Numeric padding and full-word prerelease identifiers work with it. Avoid shorthand `a`/`b`, which the wrapper transforms differently.
- `include/functions_plugins.inc.php`: `autoupdate_plugin` parses the header with `[\w.-]+`, compares installed versus filesystem version using `safe_version_compare(..., '<')`, calls the maintenance update hook and records the new version. It preserves the padded string. The header remains on line 3, inside the core's first-lines scan.
- `admin/include/updates.class.php`: available extension revisions are compared with the same comparator; an installed version greater than or equal to the advertised revision clears its pending update.
- `admin/include/plugins.class.php`: PEM compatibility uses exact revision-name strings. Therefore a future PEM revision must use the exact metadata spelling, including padding and prerelease suffix. Revision-date sorting is separate from numeric upgrade comparison.

GitHub releases are not automatically discovered by these core mechanisms. GjallarBlog has no PEM identity yet; manual package replacement is the supported path. GitHub's prerelease flag does not prevent PEM from advertising a revision. Any future PEM channel must intentionally select published compatible revisions and receive its own extension identity.

Piwigo's [publishing guidance](https://github.com/Piwigo/Piwigo/wiki/Publishing-an-extension) recommends core-major/letter names for most extensions. This project keeps its own numbers, which the tested core accepts. The guide allows exceptions to its recommendation. Changing to core-major names later would be one-way: `16.a` cannot be followed by `1.0.1`.

Official source references: [Piwigo 16 core updater](https://github.com/Piwigo/Piwigo/blob/16.4.0/include/functions_plugins.inc.php), [Piwigo 16 extension checks](https://github.com/Piwigo/Piwigo/blob/16.4.0/admin/include/updates.class.php), [Piwigo 15 comparator](https://github.com/Piwigo/Piwigo/blob/15.7.0/include/functions.inc.php).

## Release process

A commit is not a release. Every published version needs a new, unused number with matching tag, package name and release metadata.

1. Update `plugins/GjallarBlog/main.inc.php`, current README/release notes and the changelog, and add the new package to `docs/BUILDS.md` and any decision to `docs/DECISIONS.md`; preserve historical version references.
   The credit block near the top of `main.inc.php` names the version too. Its text is in `tools/credits.txt`, with `{version}` in place of the number; copy it from there, one line per comment line. Every other PHP, template, CSS and JavaScript file of our own starts with the two-line copyright notice. Leave files from Piwigo and HTML Purifier alone. `tools/check-package.php` stops the build if the block, its version number or a notice is missing. When the year changes, update the years there as well.
2. Run `php tools/check-package.php` and `python tools/build-package.py`. The package builder reads the version from `plugins/GjallarBlog/main.inc.php`, writes a ZIP with the required `GjallarBlog/` install folder, and creates its SHA-256 file. It excludes local test evidence and the unused RSS image.
3. Test version ordering and core upgrade behavior on disposable Piwigo 15/16 galleries with `tools/test-versioning.php --upgrade` and `GJALLARBLOG_DISPOSABLE=1`. Keep raw results in the ignored local `docs/test-evidence/` folder; summarize outcomes in `docs/VALIDATION.md`.
4. Commit, push and create a new `v<version>` tag at the exact tested commit. `python tools/publish-release.py publish` verifies this tag, metadata, archive contents, checksum and clean working tree before creating the GitHub release. It derives prerelease status from the suffix.
5. For piwigo.org, build with the Plugin URI `https://piwigo.org/ext/extension_view.php?eid=NNN` and upload the ZIP. Without that address, galleries are not told about updates. There is no beta channel: a revision is offered to every gallery with the chosen Piwigo versions.
6. When updating a gallery by hand, delete `plugins/GjallarBlog/` on the server before uploading, but do not use the Removal tab. The upload of 0.94beta over the old folder left the ends of longer old files in place. Entries, images and settings are stored elsewhere and stay.
7. Run `python tools/publish-release.py verify` to download published assets again and verify their hashes and metadata. Preserve older releases.

The Piwigo updater can compare the installed version with revisions advertised by PEM. The normal update-notification screen cannot discover this source version until GjallarBlog has a PEM extension identity and published revision. GitHub prerelease status alone is not queried by Piwigo. See the official [extension publishing guide](https://github.com/Piwigo/Piwigo/wiki/Publishing-an-extension).

Version-order and autoupdate results are summarized by release in [validation](VALIDATION.md). Raw gallery logs are local maintainer files and are not part of the GitHub repository.

