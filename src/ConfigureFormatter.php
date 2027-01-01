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

use Datlechin\KaTeX\Formatter\Configurator as MathConfigurator;
use Flarum\Settings\SettingsRepositoryInterface;
use s9e\TextFormatter\Configurator;

class ConfigureFormatter
{
    public function __construct(
        protected SettingsRepositoryInterface $settings,
    ) {
    }

    public function __invoke(Configurator $config): void
    {
        $config->plugins->set('Math', new MathConfigurator($config, [
            'singleDollar' => (bool) $this->settings->get('datlechin-katex.single_dollar'),
        ]));
    }
}
