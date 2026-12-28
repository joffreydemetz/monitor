<?php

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
 * The arguments (text, label, style, colours, list items) are inserted as
 * HTML, unescaped: pass run-time text through htmlspecialchars() first
 * (2.0.0 escapes by default).
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
class MonitorHtml
{
    /**
     * A `<div>` with a background and a text colour, holding the string as
     * given, or one fragment per line of the array:
     *
     * - `(object)['h' => 'Title', 'level' => 3]` a heading (level 2 by default)
     * - `(object)['pre' => "a\nb"]` a pre box (see pre())
     * - `(object)['list' => ['a', 'b']]` a list (see list())
     * - `(object)['content' => '150ms', 'label' => 'Duration']` a paragraph,
     *   the label optional
     * - `['a', 'b']` a list
     * - a string or a number: a paragraph
     *
     * A line with none of these (an object without those keys, null) is skipped.
     *
     * @param string|array<mixed> $content
     */
    public function box(string|array $content, string $bgColor = '#F9F9F9', string $fgColor = '#121212'): string
    {
        $html = '';

        $html .= '<div style="background-color:' . $bgColor . ';color:' . $fgColor . ';padding:10px;margin-bottom:10px;">';

        if (\is_array($content)) {
            foreach ($content as $line) {
                if (\is_object($line)) {
                    if (isset($line->h)) {
                        $html .= $this->h((string) $line->h, !empty($line->level) ? (int) $line->level : 2);
                        continue;
                    }

                    if (isset($line->pre)) {
                        $html .= $this->pre($line->pre);
                        continue;
                    }

                    if (isset($line->list)) {
                        $html .= $this->list($line->list);
                        continue;
                    }

                    if (isset($line->content)) {
                        $html .= $this->p((string) $line->content, (string) ($line->label ?? ''));
                    }
                    continue;
                }

                if (\is_array($line)) {
                    $html .= $this->list($line);
                    continue;
                }

                if (\is_scalar($line)) {
                    $html .= $this->p((string) $line);
                }
            }
        } else {
            $html .= $content;
        }

        $html .= '</div>';
        return $html;
    }

    /** A heading; a level outside 1–6 is brought back into that range. */
    public function h(string $content, int $level = 1): string
    {
        $level = \max(1, \min(6, $level));
        return '<h' . $level . '>' . $content . '</h' . $level . '>';
    }

    public function h1(string $content): string
    {
        return $this->h($content, 1);
    }

    public function h2(string $content): string
    {
        return $this->h($content, 2);
    }

    public function h3(string $content): string
    {
        return $this->h($content, 3);
    }

    public function h4(string $content): string
    {
        return $this->h($content, 4);
    }

    public function h5(string $content): string
    {
        return $this->h($content, 5);
    }

    public function h6(string $content): string
    {
        return $this->h($content, 6);
    }

    /**
     * A paragraph: `<p>`, with `<strong>$label</strong>: ` in front when a label
     * is given and a style attribute when a style is given. With no argument it
     * is a line break.
     */
    public function p(string $content = '<br/>', string $label = '', string $style = ''): string
    {
        if ('' !== $label) {
            return '<p' . ($style ? ' style="' . $style . '"' : '') . '><strong>' . $label . '</strong>: ' . $content . '</p>';
        }
        return '<p' . ($style ? ' style="' . $style . '"' : '') . '>' . $content . '</p>';
    }

    /**
     * Lines in a box (see box()), one per line of the string or per item of the
     * array, each followed by `<br />`: spaces and indentation are not kept.
     * An empty string or array gives ''.
     *
     * @param string|string[] $content
     */
    public function pre(string|array $content, string $bgColor = '#F9F9F9', string $fgColor = '#121212'): string
    {
        if ('' === $content) {
            return '';
        }

        if (!\is_array($content)) {
            $content = explode("\n", $content);
        }

        if (!empty($content)) {
            $pre = '';
            foreach ($content as $line) {
                $pre .= $line . "<br />";
            }
            return $this->box($pre, $bgColor, $fgColor);
        }

        return '';
    }

    /**
     * A `<ul>`, one `<li>` per item that is text: a string, a number or an
     * object with __toString(); the other items are skipped. An empty array
     * gives ''.
     *
     * @param array<mixed> $list
     */
    public function list(array $list): string
    {
        $html = '';
        if (!empty($list)) {
            $html .= '<ul>';
            foreach ($list as $line) {
                if (\is_scalar($line) || $line instanceof \Stringable) {
                    $html .= '<li>' . $line . '</li>';
                }
            }
            $html .= '</ul>';
        }
        return $html;
    }
}
