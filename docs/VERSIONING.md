# GjallarBlog versioning

Adopted 28 December 2026 by the owner's decision, revised 29 December 2026. Versions are strings, never decimal numbers.

## Convention

- Before 1.0.0: `0.NN`, with `beta` attached for test versions. Examples: `0.23beta`, `0.24beta`, `0.99beta`. The number has at least two digits and goes up with every build; after `0.99`, `0.100` is valid. `0.29beta` is followed by `0.91beta`; the numbers between them were skipped because 1.0.0 is near.
- 1.0.0 is the first full release. From then on: `release.major.minor`, for example `1.0.0`, `1.0.1`, `1.1.0`. A test version may end in `beta`.
- `0.23beta` sorts before `0.23`, and `0.99beta` before `1.0.0`.
- Git tag: `v0.23beta`; release title: `GjallarBlog 0.23beta`; package: `GjallarBlog-0.23beta.zip`; plugin header: `Version: 0.23beta`. Never overwrite a published tag or asset.
- GitHub `prerelease=true` for versions ending in `beta`, `false` for the others.

Earlier versions, from `0.1.0-alpha.1` to `0.06-beta.22`, keep their names. `0.06-beta.22` is followed by `0.23beta`; Piwigo and PHP sort it after all of them.

**1.0.0** is the current version, the first full release, published on 31 December 2026. The plugin's page on piwigo.org is [number 1149](https://piwigo.org/ext/extension_view.php?eid=1149). [Build history](BUILDS.md) lists every package with its checksum. The builder stamps files with the build time (UTC), so two builds of the same source have different checksums.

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

GitHub releases are not automatically discovered by these core mechanisms. Since 1.0.0 the Plugin URI names GjallarBlog's page on piwigo.org (`eid=1149`), so galleries find its revisions there. Older versions are replaced by hand. GitHub's prerelease flag does not prevent PEM from advertising a revision.

Piwigo's [publishing guidance](https://github.com/Piwigo/Piwigo/wiki/Publishing-an-extension) recommends core-major/letter names for most extensions. This project keeps its own numbers, which the tested core accepts. The guide allows exceptions to its recommendation. Changing to core-major names later would be one-way: `16.a` cannot be followed by `1.0.1`.

Official source references: [Piwigo 16 core updater](https://github.com/Piwigo/Piwigo/blob/16.4.0/include/functions_plugins.inc.php), [Piwigo 16 extension checks](https://github.com/Piwigo/Piwigo/blob/16.4.0/admin/include/updates.class.php), [Piwigo 15 comparator](https://github.com/Piwigo/Piwigo/blob/15.7.0/include/functions.inc.php).

## Release process

A commit is not a release. Every build gets a new, unused number, and the plugin header, tag, package name and release title all use it.

**Prepare**

1. Set the version in `main.inc.php`, in three places: the plugin header, the credit block and `GJALLARBLOG_VERSION`.
2. Name the version in `README.md`, `docs/RELEASE-NOTES.md` and above, and describe the changes in `CHANGELOG.md`. Do not change what is written about older versions.
3. Write decisions and their reasons in `docs/DECISIONS.md`.

**Credits**

The text of the credit block is in `tools/credits.txt`, with `{version}` in place of the number. Copy it into `main.inc.php`, one line per comment line. Every other PHP, template, CSS and JavaScript file of our own starts with a short copyright notice. Files from Piwigo and HTML Purifier stay as they are. Update the years when the year changes.

**Build**

4. Run `python tools/build-package.py`. It first runs `php tools/check-package.php`, which stops the build if the version differs between files or a credit block or notice is missing. The package and its checksum are written to `dist/`. It contains only what the script lists: the plugin's files and folders, `LICENSE`, `NOTICE.md`, `README.md` and `CHANGELOG.md`. A new kind of file at the top level must be added to that list. Files carry the build time, never a fixed time, because the server's PHP cache otherwise keeps running the old code.
5. Add the package and its checksum to `docs/BUILDS.md`.

**Test**

6. Run `php tools/test-helpers.php` and `php tools/test-languages.php`.
7. Install the package on a disposable gallery and test what changed. `tools/test-versioning.php --upgrade`, with `GJALLARBLOG_DISPOSABLE=1`, tests the version order and Piwigo's own update there. Summarize the results in `docs/VALIDATION.md`.
8. On a real gallery, delete `plugins/GjallarBlog/` on the server, then upload the new folder. Do not use the Removal tab. Entries, images and settings are stored elsewhere and stay. Compare the uploaded files with the package, and open the PHP files, the journal and the four tabs.

**Publish**

9. Commit, push, and create the tag `v<version>` at exactly the tested commit.
10. Run `python tools/publish-release.py publish`. It checks the tag, the metadata, the package, its checksum and the working tree, and then creates the GitHub release. Versions ending in `beta` become prereleases.
11. Run `python tools/publish-release.py verify`, which downloads the published files and checks them again. Leave older releases as they are.
12. For piwigo.org, add a revision to the [extension page](https://piwigo.org/ext/extension_view.php?eid=1149) and upload the same ZIP. The version there must be spelled as in `main.inc.php`. The Plugin URI must keep that address; without it, galleries are not told about updates. There is no beta channel: a revision is offered to every gallery with the chosen Piwigo versions. Mark the revision as compatible with both 16 and 17. The Piwigo team marked extensions for 17 in bulk, but only those already listed.

Piwigo finds updates only on piwigo.org, not on GitHub. See Piwigo's [guide to publishing an extension](https://github.com/Piwigo/Piwigo/wiki/Publishing-an-extension).

Raw test results stay on the maintainer's machine; [validation](VALIDATION.md) has the summaries.
