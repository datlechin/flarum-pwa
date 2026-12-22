<?php

/*
 * This file is part of datlechin/flarum-pwa.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\Pwa\Tests\integration;

use Flarum\Testing\integration\RetrievesAuthorizedUsers;
use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\ResponseInterface;

class UsesTheAppNameAndThemeColorTest extends TestCase
{
    use RetrievesAuthorizedUsers;

    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-pwa');

        $this->setting('forum_title', 'The Cast Iron Club');
        $this->setting('theme_primary_color', '#4d698e');

        $this->prepareDatabase([
            'users' => [$this->normalUser()],
        ]);
    }

    #[Test]
    public function the_manifest_uses_what_an_admin_saved(): void
    {
        $response = $this->save(1, [
            'datlechin-pwa.name' => 'Cast Iron',
            'datlechin-pwa.theme_color' => '#b84a1c',
        ]);

        $this->assertSame(204, $response->getStatusCode(), (string) $response->getBody());

        $manifest = $this->manifest();

        $this->assertSame('Cast Iron', $manifest['name']);
        $this->assertSame('#b84a1c', $manifest['theme_color']);
    }

    #[Test]
    public function without_them_the_manifest_keeps_the_forum_title_and_primary_color(): void
    {
        $manifest = $this->manifest();

        $this->assertSame('The Cast Iron Club', $manifest['name']);
        $this->assertSame('#4d698e', $manifest['theme_color']);
    }

    #[Test]
    public function blank_values_are_ignored(): void
    {
        $this->save(1, [
            'datlechin-pwa.name' => '  ',
            'datlechin-pwa.theme_color' => '',
        ]);

        $manifest = $this->manifest();

        $this->assertSame('The Cast Iron Club', $manifest['name']);
        $this->assertSame('#4d698e', $manifest['theme_color']);
    }

    #[Test]
    public function the_forum_page_has_one_theme_color_tag_with_the_saved_color(): void
    {
        $this->save(1, ['datlechin-pwa.theme_color' => '#b84a1c']);

        $html = (string) $this->send($this->request('GET', '/'))->getBody();

        $this->assertSame(1, substr_count($html, 'name="theme-color"'));
        $this->assertStringContainsString('<meta name="theme-color" content="#b84a1c">', $html);
    }

    #[Test]
    public function the_forum_page_keeps_the_primary_color_without_one(): void
    {
        $html = (string) $this->send($this->request('GET', '/'))->getBody();

        $this->assertStringContainsString('<meta name="theme-color" content="#4d698e">', $html);
    }

    #[Test]
    public function the_saved_values_are_escaped(): void
    {
        $this->save(1, [
            'datlechin-pwa.name' => '</script><b>Cast Iron</b>',
            'datlechin-pwa.theme_color' => '"><script>alert(1)</script>',
        ]);

        $html = (string) $this->send($this->request('GET', '/'))->getBody();

        $this->assertStringNotContainsString('<script>alert(1)</script>', $html);
        $this->assertSame('</script><b>Cast Iron</b>', $this->manifest()['name']);
    }

    #[Test]
    public function a_member_cannot_change_them(): void
    {
        $response = $this->save(2, ['datlechin-pwa.name' => 'Hijacked']);

        $this->assertSame(403, $response->getStatusCode());
        $this->assertSame('The Cast Iron Club', $this->manifest()['name']);
    }

    /**
     * @param array<string, string> $settings
     */
    private function save(int $actor, array $settings): ResponseInterface
    {
        return $this->send($this->request('POST', '/api/settings', [
            'authenticatedAs' => $actor,
            'json' => $settings,
        ]));
    }

    /**
     * @return array<string, mixed>
     */
    private function manifest(): array
    {
        $response = $this->send($this->request('GET', '/manifest'));

        $this->assertSame(200, $response->getStatusCode());

        $manifest = json_decode((string) $response->getBody(), true);

        $this->assertIsArray($manifest);

        return $manifest;
    }
}
