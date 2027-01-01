<?php

/*
 * This file is part of datlechin/flarum-katex.
 *
 * Copyright (c) 2027 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\KaTeX\Tests\integration;

use Carbon\Carbon;
use Flarum\Discussion\Discussion;
use Flarum\Formatter\Formatter;
use Flarum\Post\Post;
use Flarum\Testing\integration\ConsoleTestCase;
use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\User\User;
use PHPUnit\Framework\Attributes\Test;

class MathTest extends ConsoleTestCase
{
    use RetrievesAuthorizedUsers;

    protected const OLD = [
        1 => '<t><p>Old $x$ post</p></t>',
        2 => '<t><p>It costs $5 and $10</p></t>',
        3 => '<r><p>A <C><s>`</s>$x$<e>`</e></C></p></r>',
        4 => '<t><p>Nothing here</p></t>',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('flarum-markdown', 'datlechin-katex');

        $now = Carbon::parse('2026-01-01');

        $this->prepareDatabase([
            User::class => [$this->normalUser()],
            Discussion::class => [
                ['id' => 1, 'title' => 'Math', 'created_at' => $now, 'last_posted_at' => $now, 'user_id' => 2, 'first_post_id' => 1, 'comment_count' => 4],
            ],
            Post::class => array_map(fn (int $id, string $content): array => [
                'id' => $id, 'number' => $id, 'discussion_id' => 1, 'created_at' => $now, 'user_id' => 2, 'type' => 'comment', 'content' => $content,
            ], array_keys(self::OLD), self::OLD),
        ]);
    }

    protected function reply(string $content): array
    {
        $response = $this->send($this->request('POST', '/api/posts', [
            'authenticatedAs' => 1,
            'json' => ['data' => [
                'type' => 'posts',
                'attributes' => ['content' => $content],
                'relationships' => ['discussion' => ['data' => ['type' => 'discussions', 'id' => '1']]],
            ]],
        ]));

        $body = json_decode($response->getBody()->getContents(), true);

        $this->assertEquals(201, $response->getStatusCode(), json_encode($body));

        return $body['data']['attributes'];
    }

    #[Test]
    public function a_post_keeps_its_formula(): void
    {
        $post = $this->reply('So $a_1$ and \(b_1\)');

        $this->assertStringContainsString('<katex-formula>$a_1$</katex-formula> and <katex-formula>\(b_1\)</katex-formula>', $post['contentHtml']);
        $this->assertSame('So $a_1$ and \(b_1\)', $post['content']);
    }

    #[Test]
    public function a_formula_cannot_carry_markup(): void
    {
        $post = $this->reply('$<img src=x onerror=alert(1)>$');

        $this->assertStringNotContainsString('<img', $post['contentHtml']);
    }

    #[Test]
    public function turning_single_dollars_off_applies_right_away(): void
    {
        $formatter = $this->app()->getContainer()->make(Formatter::class);

        $this->assertStringContainsString('IMATH', $formatter->parse('$x$'));

        $response = $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => 1,
            'json' => ['datlechin-katex.single_dollar' => false],
        ]));

        $this->assertEquals(204, $response->getStatusCode());
        $this->assertStringNotContainsString('IMATH', $formatter->parse('$x$'));
        $this->assertStringContainsString('IMATH', $formatter->parse('\(x\)'));
    }

    #[Test]
    public function reparse_finds_math_in_old_posts_only(): void
    {
        $this->app();

        $output = $this->runCommand(['command' => 'katex:reparse']);

        $this->assertStringContainsString('Posts with math found: 1', $output);

        $posts = $this->database()->table('posts')->orderBy('id')->get()->keyBy('id');

        $this->assertStringContainsString('<IMATH', $posts[1]->content);
        $this->assertNull($posts[1]->edited_at);

        foreach ([2, 3, 4] as $id) {
            $this->assertSame(self::OLD[$id], $posts[$id]->content);
        }

        $this->assertStringContainsString('Posts with math found: 0', $this->runCommand(['command' => 'katex:reparse']));
    }
}
