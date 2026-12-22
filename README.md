# JDZ Monitor

Formatted HTML monitoring output for PHP processes. Build structured HTML reports (headings, paragraphs, lists, boxes, preformatted blocks) to display in a browser or send by email via `jdz/mailer`.

## Installation

```bash
composer require jdz/monitor
```

## Requirements

- PHP >= 8.2, tested on 8.2 to 8.6
- `jdz/mailer` ^2.0 to send the report by mail (suggested, not required)

## The arguments are HTML

Every argument (text, label, style, colours, list items) goes into the markup
as given, unescaped: `p('<b>done</b>')` prints in bold. Text that comes from
the run (an exception message, an imported row, a user's input) goes through
`htmlspecialchars()` first, or a `<` in it breaks the report:

```php
$monitor->p(htmlspecialchars($e->getMessage()), 'Error');
```

2.0.0 escapes by default and keeps a way in for trusted HTML (see
[UPGRADE.md](UPGRADE.md)).

## Usage

### Basic Example

```php
use JDZ\Monitor\Monitor;

$monitor = new Monitor();

$monitor->h1('Process Report');
$monitor->p('Process completed successfully.');
$monitor->p('42 items processed', 'Total');

echo (string)$monitor;
```

### Headings

```php
$monitor->h1('Title');      // <h1>
$monitor->h2('Subtitle');   // <h2>
// ... up to h6()

$monitor->h('Section', 3);  // <h3>: a level outside 1–6 is brought back into that range
```

### Paragraphs

```php
// Simple paragraph
$monitor->p('Some text');

// With a bold label prefix
$monitor->p('150ms', 'Duration');
// Output: <p><strong>Duration</strong>: 150ms</p>

// With inline style
$monitor->p('All good', 'Status', 'color:green;');
```

### Lists

```php
$monitor->list([
    'Step 1: Data fetched',
    'Step 2: Data validated',
    'Step 3: Data imported',
]);
```

### Preformatted Content

```php
// String (newlines are converted to <br />)
$monitor->pre("line 1\nline 2");

// Or an array of lines
$monitor->pre(['line 1', 'line 2']);
```

The lines go in a grey box, each followed by `<br />`: spaces and indentation
are not kept. An empty string or array adds nothing.

### Colored Boxes

```php
// Simple string box
$monitor->box('Some content', '#E8F5E9', '#1B5E20');

// Mixed content box with structured objects
$monitor->box([
    (object)['h' => 'Details', 'level' => 3],
    (object)['content' => '150ms', 'label' => 'Duration'],
    (object)['pre' => "SELECT * FROM users"],
    (object)['list' => ['cache: HIT', 'db: 2 queries']],
    ['an array line', 'is a list'],
    'Plain string line',
]);
```

A heading's level defaults to 2. A number is text (`(object)['content' => 42,
'label' => 'Total']`); a line with nothing to show (an object with none of
`h`, `pre`, `list`, `content`, or null) is skipped, and so is a list item that
is not text (an array, an object without `__toString()`).

### Raw HTML

```php
$monitor->addHtmlString('<hr/>');
```

### Checking for Content

```php
if ($monitor->hasContent()) {
    $html = (string)$monitor;
}
```

`'0'` is content: `addHtmlString('0')` and `pre('0')` add it (1.1.0).

### Starting Over

A worker that sends one report per run reuses its monitor:

```php
$monitor->clear();   // hasContent() is false again
```

### The Fragments Alone

`$monitor->html` builds the same fragments without adding them to the report,
for a page or a mail laid out elsewhere. Its `pre()` and `box()` take the
background and text colours:

```php
$status = $monitor->html->p('OK', 'Status');   // '<p><strong>Status</strong>: OK</p>'
$code = $monitor->html->pre("a\nb", '#FFF3E0', '#E65100');
```

### Sending by Email

Pair with `jdz/mailer` (^2.0) to email the report — a sender and a domain are required:

```php
use JDZ\Monitor\Monitor;
use JDZ\Mailer\Mailer;

$monitor = new Monitor();
$monitor->h1('Cron Report');
$monitor->p('Everything OK');

$mail = new Mailer();
$mail->domain = 'example.com';
$mail->dsn = $_ENV['MAILER_DSN'];   // jdz/mailer 2.x: any symfony/mailer DSN (or setSMTP([...]))
$mail->setFrom('cron@example.com', 'Cron');
$mail->setContent([
    'isHtml' => true,
    'content' => (string)$monitor,
]);
$mail->addRecipient('admin@example.com');
$mail->set('subject', 'Cron Report');
$mail->send();
```

## Fluent Interface

All content methods return `$this`, so calls can be chained:

```php
$monitor
    ->h1('Report')
    ->p('All systems operational')
    ->list(['API: OK', 'DB: OK', 'Cache: OK'])
    ->box('No errors', '#E8F5E9', '#1B5E20');
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md); what 2.0.0 changes is in [UPGRADE.md](UPGRADE.md).

## Testing

```bash
composer test
# or
vendor/bin/phpunit
```

## License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.
