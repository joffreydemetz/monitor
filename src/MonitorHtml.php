<?php

declare(strict_types=1);

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Monitor;

/**
 * The HTML fragments of a report, returned as strings: Monitor adds them to
 * its report, and they can be used on their own through Monitor::$html.
 *
 * Every string is text: it is escaped. Trusted markup goes in as a RawHtml.
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
final class MonitorHtml
{
    /**
     * A `<div>` with a background and a text colour, holding the text, or one
     * fragment per line of the array:
     *
     * - `(object)['h' => 'Title', 'level' => 3]` a heading (level 2 by default)
     * - `(object)['pre' => "a\nb"]` a pre box (see pre())
     * - `(object)['list' => ['a', 'b']]` a list (see list())
     * - `(object)['content' => '150ms', 'label' => 'Duration']` a paragraph,
     *   the label optional
     * - `['a', 'b']` a list
     * - a RawHtml: its markup, with nothing around it
     * - a string, a number or an object with __toString(): a paragraph
     *
     * A line with none of these (an object without those keys, null) is skipped.
     *
     * @param string|RawHtml|array<mixed> $content
     */
    public function box(string|RawHtml|array $content, string $bgColor = '#F9F9F9', string $fgColor = '#121212'): string
    {
        $html = \is_array($content)
            ? \implode('', \array_map($this->line(...), $content))
            : $this->escape($content);

        return '<div style="background-color:' . $this->escape($bgColor) . ';color:' . $this->escape($fgColor) . ';padding:10px;margin-bottom:10px;">'
            . $html
            . '</div>';
    }

    /** A heading; a level outside 1–6 is brought back into that range. */
    public function h(string|RawHtml $content, int $level = 1): string
    {
        $level = \max(1, \min(6, $level));

        return '<h' . $level . '>' . $this->escape($content) . '</h' . $level . '>';
    }

    public function h1(string|RawHtml $content): string
    {
        return $this->h($content, 1);
    }

    public function h2(string|RawHtml $content): string
    {
        return $this->h($content, 2);
    }

    public function h3(string|RawHtml $content): string
    {
        return $this->h($content, 3);
    }

    public function h4(string|RawHtml $content): string
    {
        return $this->h($content, 4);
    }

    public function h5(string|RawHtml $content): string
    {
        return $this->h($content, 5);
    }

    public function h6(string|RawHtml $content): string
    {
        return $this->h($content, 6);
    }

    /**
     * A paragraph: `<p>`, with `<strong>$label</strong>: ` in front when a label
     * is given and a style attribute when a style is given. With no argument it
     * is a line break.
     */
    public function p(string|RawHtml $content = new RawHtml('<br/>'), string|RawHtml $label = '', string $style = ''): string
    {
        $label = $this->escape($label);

        return '<p' . ('' !== $style ? ' style="' . $this->escape($style) . '"' : '') . '>'
            . ('' !== $label ? '<strong>' . $label . '</strong>: ' : '')
            . $this->escape($content)
            . '</p>';
    }

    /**
     * Lines in a box (see box()), one per line of the string or per item of the
     * array, each followed by `<br />`: spaces and indentation are not kept, an
     * item that is not text is an empty line. An empty string or array gives ''.
     *
     * @param string|RawHtml|array<mixed> $content
     */
    public function pre(string|RawHtml|array $content, string $bgColor = '#F9F9F9', string $fgColor = '#121212'): string
    {
        if (!\is_array($content)) {
            $html = $this->escape($content);
            $lines = '' === $html ? [] : \explode("\n", $html);
        } else {
            $lines = \array_map(fn(mixed $line): string => $this->text($line) ?? '', $content);
        }

        if ([] === $lines) {
            return '';
        }

        return $this->box(new RawHtml(\implode('<br />', $lines) . '<br />'), $bgColor, $fgColor);
    }

    /**
     * A `<ul>`, one `<li>` per item that is text: a string, a number, a RawHtml
     * or an object with __toString(); the other items are skipped. An empty
     * array gives ''.
     *
     * @param array<mixed> $list
     */
    public function list(array $list): string
    {
        if ([] === $list) {
            return '';
        }

        $html = '';
        foreach ($list as $item) {
            $text = $this->text($item);
            if (null !== $text) {
                $html .= '<li>' . $text . '</li>';
            }
        }

        return '<ul>' . $html . '</ul>';
    }

    /** One line of a box(): '' when there is nothing to show. */
    private function line(mixed $line): string
    {
        if ($line instanceof RawHtml) {
            return $line->html;
        }

        if (\is_array($line)) {
            return $this->list($line);
        }

        $keys = \is_object($line) ? \get_object_vars($line) : [];

        if (isset($keys['h'])) {
            $level = $keys['level'] ?? null;

            return $this->h($this->markup($keys['h']), \is_numeric($level) && 0 !== (int) $level ? (int) $level : 2);
        }

        if (isset($keys['pre'])) {
            return $this->pre(\is_array($keys['pre']) ? $keys['pre'] : $this->markup($keys['pre']));
        }

        if (isset($keys['list'])) {
            return $this->list(\is_array($keys['list']) ? $keys['list'] : [$keys['list']]);
        }

        if (isset($keys['content'])) {
            return $this->p($this->markup($keys['content']), $this->markup($keys['label'] ?? ''));
        }

        return null === $this->text($line) ? '' : $this->p($this->markup($line));
    }

    /** The value as escaped markup; nothing for a value that is not text. */
    private function markup(mixed $value): RawHtml
    {
        return new RawHtml($this->text($value) ?? '');
    }

    /** The value as escaped markup, or null when it is not text. */
    private function text(mixed $value): ?string
    {
        return match (true) {
            $value instanceof RawHtml => $value->html,
            \is_scalar($value), $value instanceof \Stringable => $this->escape((string) $value),
            default => null,
        };
    }

    private function escape(string|RawHtml $text): string
    {
        return $text instanceof RawHtml
            ? $text->html
            : \htmlspecialchars($text, \ENT_QUOTES | \ENT_SUBSTITUTE, 'UTF-8');
    }
}
