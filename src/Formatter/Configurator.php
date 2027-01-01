<?php

/*
 * This file is part of datlechin/flarum-katex.
 *
 * Copyright (c) 2027 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\KaTeX\Formatter;

use s9e\TextFormatter\Plugins\ConfiguratorBase;

class Configurator extends ConfiguratorBase
{
    // The tag names MathRen gave [math] and [imath], so posts written with it still render.
    public const DISPLAY = 'MATH';
    public const INLINE = 'IMATH';
    public const ESCAPE = 'MATHESC';

    protected bool $singleDollar = true;

    protected string $regexp;

    protected function setUp(): void
    {
        $this->regexp = $this->buildRegexp();

        $this->addMathTag(self::DISPLAY, 'math', 'display=""');
        $this->addMathTag(self::INLINE, 'imath');

        $tag = $this->configurator->tags->add(self::ESCAPE);
        $tag->rules->ignoreTags();
        $tag->rules->disableAutoLineBreaks();
        $tag->rules->preventLineBreaks();
        $tag->template = '<xsl:apply-templates/>';
    }

    protected function addMathTag(string $name, string $bbcode, string $attributes = ''): void
    {
        $tag = $this->configurator->tags->add($name);

        foreach (['open', 'close'] as $attribute) {
            $tag->attributes->add($attribute)->required = false;
        }

        $tag->rules->ignoreTags();
        $tag->rules->disableAutoLineBreaks();
        $tag->rules->preventLineBreaks();

        $tag->template = <<<XSL
            <katex-formula $attributes><xsl:choose><xsl:when test="@open"><xsl:value-of select="@open"/></xsl:when><xsl:otherwise>[$bbcode]</xsl:otherwise></xsl:choose><xsl:apply-templates/><xsl:choose><xsl:when test="@close"><xsl:value-of select="@close"/></xsl:when><xsl:otherwise>[/$bbcode]</xsl:otherwise></xsl:choose></katex-formula>
            XSL;
    }

    protected function buildRegexp(): string
    {
        $newline = '\\n(?!\\s*\\n)';

        $alternatives = [
            '\\\\\\('.$this->run('[^\\\\\\n]', '\\\\[^()]|'.$newline).'\\\\\\)',
            '\\\\\\['.$this->run('[^\\\\\\n]', '\\\\[^[\\]]|'.$newline).'\\\\\\]',
            '\\[math\\]'.$this->run('[^[\\n]', '\\[(?!\\/?math\\])|'.$newline).'\\[\\/math\\]',
            '\\[imath\\]'.$this->run('[^[\\n]', '\\[(?!\\/?imath\\])|'.$newline).'\\[\\/imath\\]',
            '\\$\\$'.$this->run('[^\\\\$\\n]', '\\\\.|\\$(?!\\$)|'.$newline).'\\$\\$',
        ];

        if ($this->singleDollar) {
            $alternatives[] = '\\$(?![\\s$])'.$this->run('[^\\\\$`\\s]', '\\\\.|[ \\t]+(?!\\$)|'.$newline.'(?!\\$)').'\\$(?![\\d$])';
        }

        // Escapes and addresses, matched only to be skipped over.
        $alternatives[] = '\\\\[\\s\\S]';
        $alternatives[] = 'https?:\\/\\/[^\\s)\\]]+';

        return '/'.implode('|', $alternatives).'/';
    }

    // Unrolled, because a plain (?:a|b)* runs PCRE out of stack on a very long formula.
    protected function run(string $plain, string $special): string
    {
        return "$plain*(?:(?:$special)$plain*)*";
    }

    public function getJSParser(): string
    {
        return (string) file_get_contents(__DIR__.'/Parser.js');
    }
}
