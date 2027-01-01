<?php

/*
 * This file is part of datlechin/flarum-katex.
 *
 * Copyright (c) 2027 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\KaTeX\Listener;

use Flarum\Formatter\Formatter;
use Flarum\Settings\Event\Saved;

class FlushFormatter
{
    public function __construct(
        protected Formatter $formatter,
    ) {
    }

    public function handle(Saved $event): void
    {
        if (array_key_exists('datlechin-katex.single_dollar', $event->settings)) {
            $this->formatter->flush();
        }
    }
}
