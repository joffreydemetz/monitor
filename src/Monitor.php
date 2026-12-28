<?php

/**
 * (c) Joffrey Demetz <joffrey.demetz@gmail.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace JDZ\Monitor;

use JDZ\Monitor\MonitorHtml;

/**
 * Monitor
 * used to export infos into HTML content
 * for debug or info printing to screen or sending it by mail
 *
 * Every content method appends one HTML fragment to the report and returns
 * the monitor; casting it to a string joins the fragments with a space.
 * The arguments are inserted as HTML, unescaped: pass run-time text through
 * htmlspecialchars() first (2.0.0 escapes by default).
 *
 * @author Joffrey Demetz <joffrey.demetz@gmail.com>
 */
class Monitor
{
    /** The fragment builder: its methods return the HTML without adding it to the report. */
    public MonitorHtml $html;

    /** @var string[] the report's fragments, in the order they were added */
    protected array $data = [];

    public function __construct()
    {
        $this->html = new MonitorHtml();
    }

    /** The report: its fragments joined with a space ('' when empty). */
    public function __toString(): string
    {
        return implode(" ", $this->data);
    }

    /** Whether a fragment was added since the monitor was built or cleared. */
    public function hasContent(): bool
    {
        return !empty($this->data);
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
     *
     * @return $this
     */
    public function addHtmlString(string $html)
    {
        if ('' !== $html) {
            $this->data[] = $html;
        }
        return $this;
    }

    /**
     * Add a heading; a level outside 1–6 is brought back into that range.
     *
     * @return $this
     */
    public function h(string $content, int $level = 1)
    {
        $this->data[] = $this->html->h($content, $level);
        return $this;
    }

    /** @return $this */
    public function h1(string $content)
    {
        return $this->h($content, 1);
    }

    /** @return $this */
    public function h2(string $content)
    {
        return $this->h($content, 2);
    }

    /** @return $this */
    public function h3(string $content)
    {
        return $this->h($content, 3);
    }

    /** @return $this */
    public function h4(string $content)
    {
        return $this->h($content, 4);
    }

    /** @return $this */
    public function h5(string $content)
    {
        return $this->h($content, 5);
    }

    /** @return $this */
    public function h6(string $content)
    {
        return $this->h($content, 6);
    }

    /**
     * Add a paragraph: `<p>`, with `<strong>$label</strong>: ` in front when a
     * label is given and a style attribute when a style is given. With no
     * argument it is a line break.
     *
     * @return $this
     */
    public function p(string $content = '<br/>', string $label = '', string $style = '')
    {
        $this->data[] = $this->html->p($content, $label, $style);
        return $this;
    }

    /**
     * Add lines in a grey box, one per line of the string (or per item of the
     * array), each followed by `<br />`. An empty string or array adds nothing.
     *
     * @param string|string[] $content
     * @return $this
     */
    public function pre(string|array $content)
    {
        if ('' !== $content && [] !== $content) {
            $this->data[] = $this->html->pre($content);
        }
        return $this;
    }

    /**
     * Add a box: a `<div>` with a background and a text colour, holding the
     * string as given or the lines of the array (see MonitorHtml::box()).
     *
     * @param string|array<mixed> $content
     * @return $this
     */
    public function box(string|array $content, string $bgColor = '#F9F9F9', string $fgColor = '#121212')
    {
        $this->data[] = $this->html->box($content, $bgColor, $fgColor);

        return $this;
    }

    /**
     * Add a `<ul>`, one `<li>` per item. An empty array adds nothing.
     *
     * @param array<mixed> $list
     * @return $this
     */
    public function list(array $list)
    {
        if (!empty($list)) {
            $this->data[] = $this->html->list($list);
        }
        return $this;
    }
}
