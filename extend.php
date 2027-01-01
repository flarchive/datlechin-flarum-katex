<?php

/*
 * This file is part of datlechin/flarum-katex.
 *
 * Copyright (c) 2027 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\KaTeX;

use Flarum\Extend;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->jsDirectory(__DIR__.'/js/dist/forum')
        ->css(__DIR__.'/less/fonts.less')
        ->css(__DIR__.'/less/forum.less'),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\Settings())
        ->default('datlechin-katex.single_dollar', true)
        ->serializeToForum('katexSingleDollar', 'datlechin-katex.single_dollar', 'boolval')
        // The composer preview's parser is compiled into forum.js.
        ->resetJsCacheFor('datlechin-katex.single_dollar'),

    (new Extend\Formatter())
        ->configure(ConfigureFormatter::class),

    (new Extend\Event())
        ->listen(\Flarum\Settings\Event\Saved::class, Listener\FlushFormatter::class),

    (new Extend\Console())
        ->command(Console\ReparseCommand::class),
];
