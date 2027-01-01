<?php

/*
 * This file is part of datlechin/flarum-katex.
 *
 * Copyright (c) 2027 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\KaTeX\Tests\unit;

use Datlechin\KaTeX\Formatter\Configurator as MathConfigurator;
use Flarum\Testing\unit\TestCase;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use s9e\TextFormatter\Configurator;
use s9e\TextFormatter\Unparser;

class FormatterTest extends TestCase
{
    protected function html(string $text, bool $singleDollar = true): string
    {
        $config = new Configurator();
        $config->rootRules->enableAutoLineBreaks();
        $config->Litedown;
        $config->Autolink;
        $config->BBCodes->addFromRepository('CODE');
        $config->BBCodes->addFromRepository('B');
        $config->plugins->set('Math', new MathConfigurator($config, ['singleDollar' => $singleDollar]));

        extract($config->finalize());

        $xml = $parser->parse($text);

        $this->assertSame($text, Unparser::unparse($xml));

        return html_entity_decode($renderer->render($xml));
    }

    public static function formulas(): array
    {
        return [
            'inline' => ['$x^2$', false],
            'inline next to CJK text' => ['$x$', false, '设', '为'],
            'ordinal' => ['$n$', false, 'the ', 'th term'],
            'parentheses' => ['\(a_1 + a_2\)', false],
            'brackets' => ['\[a_1\]', true],
            'display' => ['$$\int_0^1 x\,dx$$', true],
            'display with lines' => ["$$\na \\\\\n- b \\\\\n+ c\n$$", true],
            'escaped dollar inside' => ['$\$5 + x$', false],
            'dollar text inside display' => ['$$\text{cost $5}$$', true],
            'BBCode display' => ['[math]m[/math]', true],
            'BBCode inline' => ['[imath]i[/imath]', false],
            'matrix' => ['$$\begin{pmatrix} a & b \\\\[2pt] c & d \end{pmatrix}$$', true],
            'markdown inside' => ['$a_b*c*d_e \{x\} [y](z) `', false, '', '', false],
        ];
    }

    #[Test]
    #[DataProvider('formulas')]
    public function keeps_the_formula_as_written(string $formula, bool $display, string $before = 'Let ', string $after = ' be', bool $closed = true): void
    {
        if (! $closed) {
            $formula = '$a_b*c*d_e \{x\} [y](z)$';
        }

        $tag = $display ? '<katex-formula display="">' : '<katex-formula>';

        $this->assertStringContainsString($before.$tag.$formula.'</katex-formula>'.$after, $this->html($before.$formula.$after));
    }

    public static function plainText(): array
    {
        return [
            'prices' => ['It costs $5 and $10'],
            'range' => ['$5-$10'],
            'currency code' => ['US$5 or CA$7'],
            'space after' => ['$ x$'],
            'space before' => ['$x $'],
            'inline code' => ['`$x$`'],
            'fenced code' => ["```\n$$\nx\n$$\n```"],
            'BBCode code' => ['[code]$x$[/code]'],
            'shell' => ['Set $HOME and `echo $PATH`'],
            'address' => ['https://example.com/$a/$b/$c$'],
            'blank line' => ["$$ a\n\nb $$"],
            'empty' => ['$$$$ \(  \)'],
            'escaped' => ['\$x$'],
        ];
    }

    #[Test]
    #[DataProvider('plainText')]
    public function leaves_other_text_alone(string $text): void
    {
        $this->assertStringNotContainsString('katex-formula', $this->html($text));
    }

    #[Test]
    public function hides_the_backslash_of_an_escaped_dollar(): void
    {
        $this->assertStringContainsString('<p>$x$</p>', $this->html('\$x\$'));
        $this->assertStringContainsString('<code>\$x</code>', $this->html('`\$x`'));
    }

    #[Test]
    public function leaves_out_the_quote_marks_of_a_quoted_formula(): void
    {
        $this->assertStringContainsString("<katex-formula display=\"\">$$\na\n$$</katex-formula>", $this->html("> $$\n> a\n> $$"));
    }

    #[Test]
    public function single_dollars_can_be_turned_off(): void
    {
        $this->assertStringNotContainsString('katex-formula', $this->html('$x$', false));
        $this->assertStringContainsString('katex-formula', $this->html('$$x$$ \(y\)', false));
    }

    #[Test]
    public function renders_posts_written_with_mathren(): void
    {
        $config = new Configurator();
        $config->plugins->set('Math', new MathConfigurator($config));
        extract($config->finalize());

        $this->assertSame(
            '<katex-formula display="">[math]x[/math]</katex-formula><katex-formula>[imath]y[/imath]</katex-formula>',
            $renderer->render('<r><MATH><s>[math]</s>x<e>[/math]</e></MATH><IMATH><s>[imath]</s>y<e>[/imath]</e></IMATH></r>')
        );
    }

    #[Test]
    public function handles_long_and_hostile_input(): void
    {
        $start = microtime(true);

        foreach (['\(', '\[', '$', '$$ ', '$a ', '[math]', '\$', '$$a$'] as $piece) {
            $this->html(substr(str_repeat($piece, 20000), 0, 40000));
        }

        foreach (['a+' => 10000, 'a b ' => 10000, '\\,' => 2000] as $piece => $times) {
            $formula = '$$'.str_repeat($piece, $times).'$$';

            $this->assertTrue(str_contains($this->html($formula), 'katex-formula'), "a long run of \"$piece\"");
        }

        $this->assertLessThan(20, microtime(true) - $start);
    }
}
