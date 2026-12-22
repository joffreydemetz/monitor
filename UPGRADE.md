# Upgrading

## To 2.0.0

2.0.0 requires PHP 8.5 and runs on 8.6. What changes:

- **Escaping by default.** Every argument of `Monitor` and `MonitorHtml` (text, label, style, colours, list items) is escaped with `htmlspecialchars()`. Trusted HTML goes in through `addHtmlString()` and a raw way in still to be named (a flag or `*Html()` methods). Today, pass run-time text through `htmlspecialchars()` yourself; HTML you pass on purpose (callisto/jizy-framework's `Monitor` middleware forwards its arguments to `$monitor->html`) moves to the raw way in.
- **Return types.** The fluent methods of `Monitor` declare `: static`. A subclass that overrides one without a return type no longer compiles.
- **`$html` is read-only.** `Monitor::$html` becomes `public readonly`: reading it is unchanged, assigning it is an `Error`.
- **`declare(strict_types=1)`** in every file: pass strings where a string is declared (`h()`, `p()`, `addHtmlString()`).
- **Under consideration:** a small value object for the `box()` lines in place of the `(object)['h' => …]` shapes; the classes `final`.
- PHPUnit 13 for the package's own tests.
