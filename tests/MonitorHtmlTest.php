<?php

declare(strict_types=1);

namespace JDZ\Monitor\Tests;

use JDZ\Monitor\RawHtml;
use PHPUnit\Framework\TestCase;
use JDZ\Monitor\MonitorHtml;

class MonitorHtmlTest extends TestCase
{
    private MonitorHtml $html;

    protected function setUp(): void
    {
        $this->html = new MonitorHtml();
    }

    // ========================================
    // HEADINGS
    // ========================================

    public function testH(): void
    {
        $this->assertEquals('<h1>Title</h1>', $this->html->h('Title', 1));
        $this->assertEquals('<h3>Sub</h3>', $this->html->h('Sub', 3));
    }

    public function testH1ThroughH6(): void
    {
        $this->assertEquals('<h1>T</h1>', $this->html->h1('T'));
        $this->assertEquals('<h2>T</h2>', $this->html->h2('T'));
        $this->assertEquals('<h3>T</h3>', $this->html->h3('T'));
        $this->assertEquals('<h4>T</h4>', $this->html->h4('T'));
        $this->assertEquals('<h5>T</h5>', $this->html->h5('T'));
        $this->assertEquals('<h6>T</h6>', $this->html->h6('T'));
    }

    // ========================================
    // PARAGRAPH
    // ========================================

    public function testPBasic(): void
    {
        $this->assertEquals('<p>Hello</p>', $this->html->p('Hello'));
    }

    public function testPDefault(): void
    {
        $this->assertEquals('<p><br/></p>', $this->html->p());
    }

    public function testPWithLabel(): void
    {
        $this->assertEquals('<p><strong>Name</strong>: John</p>', $this->html->p('John', 'Name'));
    }

    public function testPWithStyle(): void
    {
        $this->assertEquals('<p style="color:red">Error</p>', $this->html->p('Error', '', 'color:red'));
    }

    public function testPWithLabelAndStyle(): void
    {
        $result = $this->html->p('value', 'key', 'font-weight:bold');
        $this->assertStringContainsString('style="font-weight:bold"', $result);
        $this->assertStringContainsString('<strong>key</strong>: value', $result);
    }

    // ========================================
    // LIST
    // ========================================

    public function testList(): void
    {
        $result = $this->html->list(['one', 'two', 'three']);

        $this->assertEquals('<ul><li>one</li><li>two</li><li>three</li></ul>', $result);
    }

    public function testListEmpty(): void
    {
        $this->assertEquals('', $this->html->list([]));
    }

    // ========================================
    // PRE
    // ========================================

    public function testPreWithString(): void
    {
        $result = $this->html->pre("line1\nline2");

        $this->assertStringContainsString('line1<br />', $result);
        $this->assertStringContainsString('line2<br />', $result);
        $this->assertStringContainsString('background-color:', $result);
    }

    public function testPreWithArray(): void
    {
        $result = $this->html->pre(['foo', 'bar']);

        $this->assertStringContainsString('foo<br />', $result);
        $this->assertStringContainsString('bar<br />', $result);
    }

    public function testPreEmptyReturnsEmpty(): void
    {
        $this->assertEquals('', $this->html->pre([]));
    }

    public function testPreCustomColors(): void
    {
        $result = $this->html->pre('text', '#000', '#FFF');

        $this->assertStringContainsString('background-color:#000', $result);
        $this->assertStringContainsString('color:#FFF', $result);
    }

    // ========================================
    // BOX
    // ========================================

    public function testBoxWithString(): void
    {
        $result = $this->html->box('Content');

        $this->assertStringContainsString('<div style="background-color:#F9F9F9;color:#121212;padding:10px;margin-bottom:10px;">', $result);
        $this->assertStringContainsString('Content', $result);
        $this->assertStringContainsString('</div>', $result);
    }

    public function testBoxWithCustomColors(): void
    {
        $result = $this->html->box('X', '#FF0000', '#FFFFFF');

        $this->assertStringContainsString('background-color:#FF0000', $result);
        $this->assertStringContainsString('color:#FFFFFF', $result);
    }

    public function testBoxWithArrayOfStrings(): void
    {
        $result = $this->html->box(['Line 1', 'Line 2']);

        $this->assertStringContainsString('<p>Line 1</p>', $result);
        $this->assertStringContainsString('<p>Line 2</p>', $result);
    }

    public function testBoxWithObjectContent(): void
    {
        $line = (object) ['content' => 'Value', 'label' => 'Key'];
        $result = $this->html->box([$line]);

        $this->assertStringContainsString('<strong>Key</strong>: Value', $result);
    }

    public function testBoxWithObjectHeading(): void
    {
        $line = (object) ['h' => 'Title', 'level' => 2];
        $result = $this->html->box([$line]);

        $this->assertStringContainsString('<h2>Title</h2>', $result);
    }

    public function testBoxWithObjectHeadingDefaultLevel(): void
    {
        $line = (object) ['h' => 'Title'];
        $result = $this->html->box([$line]);

        $this->assertStringContainsString('<h2>Title</h2>', $result);
    }

    public function testBoxWithObjectPre(): void
    {
        $line = (object) ['pre' => "code\nhere"];
        $result = $this->html->box([$line]);

        $this->assertStringContainsString('code<br />', $result);
    }

    public function testBoxWithObjectList(): void
    {
        $line = (object) ['list' => ['a', 'b']];
        $result = $this->html->box([$line]);

        $this->assertStringContainsString('<ul><li>a</li><li>b</li></ul>', $result);
    }

    // ========================================
    // 1.1.0
    // ========================================

    public function testPreOfAnEmptyStringIsEmpty(): void
    {
        $this->assertSame('', $this->html->pre(''));
    }

    public function testAHeadingLevelOutsideOneToSixIsClamped(): void
    {
        $this->assertSame('<h6>T</h6>', $this->html->h('T', 9));
        $this->assertSame('<h1>T</h1>', $this->html->h('T', 0));
        $this->assertSame('<h1>T</h1>', $this->html->h('T', -3));
    }

    public function testABoxLineWithNothingToShowIsSkipped(): void
    {
        $result = $this->html->box([(object) ['foo' => 'bar'], 'kept']);

        $this->assertSame('<div style="background-color:#F9F9F9;color:#121212;padding:10px;margin-bottom:10px;"><p>kept</p></div>', $result);
    }

    public function testNumbersInABoxLineAreText(): void
    {
        $result = $this->html->box([
            (object) ['content' => 42, 'label' => 'Total'],
            (object) ['h' => 2024, 'level' => 3],
            (object) ['content' => 1.5],
        ]);

        $this->assertStringContainsString('<p><strong>Total</strong>: 42</p>', $result);
        $this->assertStringContainsString('<h3>2024</h3>', $result);
        $this->assertStringContainsString('<p>1.5</p>', $result);
    }

    public function testAnArrayLineInABoxIsAList(): void
    {
        $result = $this->html->box([['a', 'b']]);

        $this->assertStringContainsString('<ul><li>a</li><li>b</li></ul>', $result);
        $this->assertStringNotContainsString('Array', $result);
    }

    public function testAListSkipsTheItemsThatAreNotText(): void
    {
        $stringable = new class {
            public function __toString(): string
            {
                return 'object';
            }
        };

        $this->assertSame(
            '<ul><li>a</li><li>3</li><li>object</li></ul>',
            $this->html->list(['a', ['x'], null, 3, new \stdClass(), $stringable]),
        );
    }

    // ========================================
    // 2.0.0
    // ========================================

    public function testEveryHeadingTakesTextOrMarkup(): void
    {
        foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $tag) {
            $this->assertSame("<$tag>&lt;b&gt;</$tag>", $this->html->{$tag}('<b>'));
            $this->assertSame("<$tag><b>x</b></$tag>", $this->html->{$tag}(new RawHtml('<b>x</b>')));
        }
    }

    public function testAParagraphEscapesItsTextLabelAndStyle(): void
    {
        $this->assertSame(
            '<p style="color:red&quot; onclick=&quot;x"><strong>&lt;i&gt;</strong>: a &amp;amp; b</p>',
            $this->html->p('a &amp; b', '<i>', 'color:red" onclick="x'),
        );
        $this->assertSame('<p>&lt;br/&gt;</p>', $this->html->p('<br/>'));
        $this->assertSame('<p></p>', $this->html->p(''));
        $this->assertSame('<p><strong>0</strong>: 0</p>', $this->html->p('0', '0'));
    }

    public function testAParagraphKeepsRawMarkup(): void
    {
        $this->assertSame(
            '<p><strong><i>L</i></strong>: <a href="/x">x</a></p>',
            $this->html->p(new RawHtml('<a href="/x">x</a>'), new RawHtml('<i>L</i>')),
        );
    }

    public function testInvalidUtf8DoesNotEmptyTheText(): void
    {
        $this->assertSame("<p>caf\u{FFFD}</p>", $this->html->p("caf\xe9"));
    }

    public function testPreEscapesEachLine(): void
    {
        $this->assertStringContainsString('>a &lt; b<br />c<br /></div>', $this->html->pre("a < b\nc"));
        $this->assertStringContainsString('>&lt;a&gt;<br /><b>b</b><br />3<br /><br /></div>', $this->html->pre(['<a>', new RawHtml('<b>b</b>'), 3, []]));
        $this->assertStringContainsString('><b>a</b><br />c<br /></div>', $this->html->pre(new RawHtml("<b>a</b>\nc")));
        $this->assertStringContainsString('><br /></div>', $this->html->pre(['']));
        $this->assertStringContainsString('background-color:&quot;&gt;;color:&lt;', $this->html->pre('a', '">', '<'));
    }

    public function testAListEscapesItsItems(): void
    {
        $this->assertSame(
            '<ul><li>&lt;a&gt;</li><li><b>b</b></li></ul>',
            $this->html->list(['<a>', new RawHtml('<b>b</b>')]),
        );
    }

    public function testABoxEscapesTheTextOfItsLines(): void
    {
        $stringable = new class {
            public function __toString(): string
            {
                return '<obj>';
            }
        };

        $this->assertSame(
            '<div style="background-color:&quot;&gt;;color:&lt;;padding:10px;margin-bottom:10px;">'
            . '<h3>&lt;h&gt;</h3><h2><u>h</u></h2>'
            . '<p><strong>&lt;l&gt;</strong>: &lt;c&gt;</p><p><u>c</u></p>'
            . '<ul><li>&lt;li&gt;</li></ul><ul><li>one</li></ul>'
            . '<ul><li>&lt;a&gt;</li></ul>'
            . '<hr/><p>&lt;s&gt;</p><p>7</p><p>&lt;obj&gt;</p>'
            . '</div>',
            $this->html->box([
                (object) ['h' => '<h>', 'level' => '3'],
                (object) ['h' => new RawHtml('<u>h</u>')],
                (object) ['content' => '<c>', 'label' => '<l>'],
                (object) ['content' => new RawHtml('<u>c</u>')],
                (object) ['list' => ['<li>']],
                (object) ['list' => 'one'],
                ['<a>'],
                new RawHtml('<hr/>'),
                '<s>',
                7,
                $stringable,
                null,
                new \stdClass(),
            ], '">', '<'),
        );
        $this->assertStringContainsString('>&lt;b&gt;</div>', $this->html->box('<b>'));
        $this->assertStringContainsString('><b>x</b></div>', $this->html->box(new RawHtml('<b>x</b>')));
    }

    public function testAPreLineInABox(): void
    {
        $result = $this->html->box([
            (object) ['pre' => ['<a>', 'b']],
            (object) ['pre' => 5],
            (object) ['pre' => new RawHtml('<i>c</i>')],
            (object) ['pre' => ''],
        ]);

        $this->assertStringContainsString('&lt;a&gt;<br />b<br />', $result);
        $this->assertStringContainsString('>5<br />', $result);
        $this->assertStringContainsString('><i>c</i><br />', $result);
        $this->assertSame(4, substr_count($result, '<div'));
    }

    public function testABoxHeadingWithoutAUsableLevelIsAnH2(): void
    {
        foreach ([null, 0, 'x', []] as $level) {
            $this->assertStringContainsString('<h2>T</h2>', $this->html->box([(object) ['h' => 'T', 'level' => $level]]));
        }
    }
}
