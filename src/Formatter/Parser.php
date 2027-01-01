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

use s9e\TextFormatter\Plugins\ParserBase;

// Keep in step with Parser.js, which the composer preview runs.
class Parser extends ParserBase
{
    // Ahead of Markdown's tags at the same position, such as the escaped "(" in "\(".
    protected const PRIORITY = -100;

    protected const DELIMITERS = [
        '$$' => '$$',
        '$' => '$',
        '\\(' => '\\)',
        '\\[' => '\\]',
        '[math]' => '[/math]',
        '[imath]' => '[/imath]',
    ];

    protected const DISPLAY = ['$$', '\\[', '[math]'];

    public function parse($text, array $matches): void
    {
        foreach ($matches as [[$source, $start]]) {
            $end = $start + strlen($source);

            if ($source === '\\$') {
                $this->parser->addTagPair(Configurator::ESCAPE, $start, 1, $end, 0, self::PRIORITY);

                continue;
            }

            foreach (self::DELIMITERS as $open => $close) {
                if (str_starts_with($source, $open)) {
                    break;
                }

                $open = null;
            }

            if ($open === null || trim(substr($source, strlen($open), -strlen($close))) === '') {
                continue;
            }

            // "US$5" is a price.
            if ($open === '$' && $start > 0 && preg_match('/[0-9A-Za-z]/', $text[$start - 1])) {
                continue;
            }

            $this->parser
                ->addTagPair(
                    in_array($open, self::DISPLAY, true) ? Configurator::DISPLAY : Configurator::INLINE,
                    $start,
                    strlen($open),
                    $end - strlen($close),
                    strlen($close),
                    self::PRIORITY
                )
                ->setAttributes(['open' => $open, 'close' => $close]);
        }
    }
}
