<?php

/*
 * This file is part of datlechin/flarum-katex.
 *
 * Copyright (c) 2027 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\KaTeX\Console;

use Datlechin\KaTeX\Formatter\Configurator;
use Flarum\Console\AbstractCommand;
use Flarum\Formatter\Formatter;
use Flarum\Post\CommentPost;
use Illuminate\Database\Eloquent\Builder;

class ReparseCommand extends AbstractCommand
{
    public function __construct(
        protected Formatter $formatter,
    ) {
        parent::__construct();
    }

    protected function configure(): void
    {
        $this
            ->setName('katex:reparse')
            ->setDescription('Render the math in posts written before KaTeX was enabled.');
    }

    protected function fire(): int
    {
        $changed = 0;

        CommentPost::query()
            ->where(function (Builder $query): void {
                foreach (['$', '\\(', '\\[', '[math]', '[imath]'] as $delimiter) {
                    $query->orWhereRaw('content like ? escape ?', ["%$delimiter%", '!']);
                }
            })
            ->with('user')
            ->chunkById(100, function ($posts) use (&$changed): void {
                foreach ($posts as $post) {
                    $changed += (int) $this->reparse($post);
                }
            });

        $this->info("Posts with math found: $changed");

        return self::SUCCESS;
    }

    protected function reparse(CommentPost $post): bool
    {
        $stored = $post->getRawOriginal('content');
        $parsed = $this->formatter->parse($this->formatter->unparse($stored, $post), $post, $post->user);

        if ($parsed === $stored || ! preg_match('/<('.Configurator::DISPLAY.'|'.Configurator::INLINE.')[ >]/', $parsed)) {
            return false;
        }

        // Around the model, so the post isn't marked as edited.
        CommentPost::query()->whereKey($post->id)->toBase()->update(['content' => $parsed]);

        return true;
    }
}
