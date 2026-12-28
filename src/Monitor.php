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
 * A report built as HTML, to show on a page or to send by mail.
 *
 * Every content method appends one HTML fragment to the report and returns
 * the monitor; casting it to a string joins the fragments with a space.
 * Every string is text: it is escaped. Trusted markup goes in as a RawHtml, or
 * as a whole fragment through addHtmlString().
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
class Monitor
{
    /** The fragment builder: its methods return the HTML without adding it to the report. */
    public readonly MonitorHtml $html;

    /** @var string[] the report's fragments, in the order they were added */
    protected array $data = [];

    public function __construct()
    {
        $this->html = new MonitorHtml();
    }

    /** The report: its fragments joined with a space ('' when empty). */
    public function __toString(): string
    {
        return \implode(' ', $this->data);
    }

    /** Whether a fragment was added since the monitor was built or cleared. */
    public function hasContent(): bool
    {
        return [] !== $this->data;
    }

    /**
     * Forget every fragment: the monitor starts a new report (a long-running
     * worker reuses one monitor per run).
     */
    public function clear(): static
    {
        $this->data = [];
        return $this;
    }

    /**
     * Add a fragment of HTML as given. An empty string adds nothing ('0' is
     * content).
     */
    public function addHtmlString(string $html): static
    {
        if ('' !== $html) {
            $this->data[] = $html;
        }
        return $this;
    }

    /**
     * Add a heading; a level outside 1–6 is brought back into that range.
     */
    public function h(string|RawHtml $content, int $level = 1): static
    {
        $this->data[] = $this->html->h($content, $level);
        return $this;
    }

    public function h1(string|RawHtml $content): static
    {
        return $this->h($content, 1);
    }

    public function h2(string|RawHtml $content): static
    {
        return $this->h($content, 2);
    }

    public function h3(string|RawHtml $content): static
    {
        return $this->h($content, 3);
    }

    public function h4(string|RawHtml $content): static
    {
        return $this->h($content, 4);
    }

    public function h5(string|RawHtml $content): static
    {
        return $this->h($content, 5);
    }

    public function h6(string|RawHtml $content): static
    {
        return $this->h($content, 6);
    }

    /**
     * Add a paragraph: `<p>`, with `<strong>$label</strong>: ` in front when a
     * label is given and a style attribute when a style is given. With no
     * argument it is a line break.
     */
    public function p(string|RawHtml $content = new RawHtml('<br/>'), string|RawHtml $label = '', string $style = ''): static
    {
        $this->data[] = $this->html->p($content, $label, $style);
        return $this;
    }

    /**
     * Add lines in a grey box, one per line of the string (or per item of the
     * array), each followed by `<br />`. An empty string or array adds nothing.
     *
     * @param string|RawHtml|array<mixed> $content
     */
    public function pre(string|RawHtml|array $content): static
    {
        return $this->addHtmlString($this->html->pre($content));
    }

    /**
     * Add a box: a `<div>` with a background and a text colour, holding the
     * text or the lines of the array (see MonitorHtml::box()).
     *
     * @param string|RawHtml|array<mixed> $content
     */
    public function box(string|RawHtml|array $content, string $bgColor = '#F9F9F9', string $fgColor = '#121212'): static
    {
        $this->data[] = $this->html->box($content, $bgColor, $fgColor);

        return $this;
    }

    /**
     * Add a `<ul>`, one `<li>` per item. An empty array adds nothing.
     *
     * @param array<mixed> $list
     */
    public function list(array $list): static
    {
        return $this->addHtmlString($this->html->list($list));
    }
}
