# Upgrading

## From 1.x to 2.0.0

2.0.0 requires **PHP 8.5** and runs on 8.6. Until you move, stay on `^1.1`: 1.1.0 runs on PHP 8.2 to 8.6 and keeps receiving fixes on the `1.1` branch.

### Every string is escaped

1.x inserted every argument as HTML. 2.0.0 inserts every string as text: `p('<b>x</b>')` shows the tags. This goes for the text, the label, the style, the colours, the list items and the lines of a box, in `Monitor` and in `MonitorHtml`.

| 1.x | 2.0.0 |
|---|---|
| `p(htmlspecialchars($message), 'Error')` | `p($message, 'Error')` — keep the call and the text is escaped twice (`&amp;lt;`) |
| `p('<strong>Failed</strong>')` | `p(new RawHtml('<strong>Failed</strong>'))` |
| `list(['<a href="…">x</a>'])` | `list([new RawHtml('<a href="…">x</a>')])` |
| `box($monitor->html->h3('T') . $monitor->html->p('x'))` | `box(new RawHtml($monitor->html->h3('T') . $monitor->html->p('x')))` |
| `p('<br/>')` | `p()` |
| `addHtmlString('<hr/>')` | unchanged: it takes HTML |

To find what to change, look for a `<` or an `htmlspecialchars` in the arguments of `h()`, `h1()` … `h6()`, `p()`, `pre()`, `list()` and `box()`.

### Types

- Every file declares `strict_types=1`, and the fluent methods of `Monitor` return `static`: a subclass that overrides one must declare it too.
- The text parameters are `string|RawHtml`: a subclass that overrides one of these methods must accept both.
- `Monitor::$html` is read-only: reading it is unchanged, assigning it is an `Error`.
- `MonitorHtml` is `final`: a subclass could not be plugged into `Monitor` without assigning `$html`.

### Box lines

The line shapes are the same. A line may also be a `RawHtml`, or an object with `__toString()` (a paragraph; it was skipped).
