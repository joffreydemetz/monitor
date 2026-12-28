# Changelog

## 2.0.0 — 2026-12-28

PHP 8.5 and later. [UPGRADE.md](UPGRADE.md) says what to change.

- **Security, breaking** — every string is escaped: text, label, style, colours, list items, box lines. An exception message or an imported row can no longer break the report or put markup in it.
- **Added** — `RawHtml`: trusted markup, accepted wherever a text is.
- **Added** — a line of a `box()` may be a `RawHtml` or an object with `__toString()`.
- **Breaking** — `strict_types` in every file; the fluent methods return `static`; `Monitor::$html` is read-only; `MonitorHtml` is final.
- An item of a `pre()` array that is not text is an empty line (it was `Array` with a warning, or an `Error`).
- PHPUnit 13.

## 1.1.0 — 2026-12-22

PHP 8.2 to 8.6 compatibility; still `php >=8.2`. Read [UPGRADE.md](UPGRADE.md) for what 2.0.0 changes.

- **Added** — `Monitor::clear()` forgets the report, for a monitor reused across runs.
- **Fixed** — `'0'` is content: `addHtmlString('0')` and `pre('0')` dropped it.
- **Fixed** — `MonitorHtml::pre('')` gives `''`, like an empty array; it gave a box holding one `<br />`.
- **Fixed** — A heading level outside 1–6 is brought back into that range: `h('T', 9)` gave `<h9>`.
- **Fixed** — A `box()` line with nothing to show (an object without `h`, `pre`, `list` or `content`, or null) is skipped: an object was a warning then a `TypeError`. An array line is a list: it was `Array` with a warning. A number in a line is text, also once 2.0.0 declares strict types.
- **Fixed** — `list()` skips an item that is not text (an array, an object without `__toString()`): it was `Array` with a warning, or an `Error`.
- Docs: the arguments are HTML, unescaped (2.0.0 escapes by default); `h()`, the colours of `pre()` / `box()`, the box line shapes and `$monitor->html` documented; docblocks on the classes and the methods.
- `jdz/mailer` is suggested only (it was installed for development and used by no test). Description and keywords say what the package does. PHPUnit fails on a deprecation.

Also in this release, untagged since 1.0.3: the README mail example has a sender and a domain (jdz/mailer 2.x).

## 1.0.3 — 2026-04-09

Unit tests, an example (`example/example.php`), the README rewritten; requires `php >=8.2`.

## 1.0.2 — 2025-03-06

Requires `php >=8.1`; licence updated.

## 1.0.1 — 2024-12-13

README updated.

## 1.0.0 — 2024-11-29

First release.
