# Limitations and compatibility

## Known limitations

- One journal per gallery, without categories.
- No drafts, no future dates, and no separate role for authors.
- No text flow around images, and no colours, fonts or video.
- Excerpts leave out tables, so the text can refer to a table that is only on the entry's own page.
- All translations except English are awaiting review by fluent readers.
- No RSS feed of its own. The old address `index.php?/blog/feed` leads to Piwigo's feed, which does not contain journal entries.
- No automatic import from Evil_Blog; its data is neither changed nor removed.
- Working together with ExtendedDescription is prepared but not tested.
- There has been no independent security review.

## Tested with

| Tested | Result |
|---|---|
| Piwigo 16.5.0, PHP 8.4.29, MariaDB 11.4.14 | The maintainer's own gallery, where finished builds are checked |
| Piwigo 16.5.0, PHP 8.3.6, MariaDB 11.4 | Test gallery for the builds since December 2026 |
| Piwigo 16.5.0, PHP 8.2.37, MariaDB 11.4 | Pages, settings and the editor of 1.0.0 passed. Uploading images was not tested, because that PHP had no GD |
| Piwigo 17.0.0RC2, a prerelease, code of 30 December 2026, PHP 8.3, MariaDB 11.4 | A new installation, and a gallery updated from Piwigo 16.5.0. Entries and settings were kept |
| Piwigo 15.7.0 with PHP 8.2 and 8.3; Piwigo 16.4.0 with PHP 8.2 to 8.5 | Passed with 0.06-beta.1 in October 2026, not repeated since |

Themes tried with 0.95beta or 0.96beta: Modus, Bootstrap Darkroom, Elegant, Smart Pocket, OS_glass_dark_2, Pure_autumn, Wipi and Luciano. The journal works in all of them. Elegant, Pure_autumn, OS_glass_dark_2 and Wipi are wider than a phone screen on every page of the gallery, with or without the journal.

Not tested: Safari, screen readers and MySQL.
