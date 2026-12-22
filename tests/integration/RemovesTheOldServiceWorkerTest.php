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

use Flarum\Testing\integration\TestCase;
use PHPUnit\Framework\Attributes\Test;

class RemovesTheOldServiceWorkerTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-pwa');
    }

    #[Test]
    public function the_old_address_serves_a_worker_that_removes_itself(): void
    {
        $response = $this->send($this->request('GET', '/sw.js'));

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('text/javascript; charset=utf-8', $response->getHeaderLine('Content-Type'));
        $this->assertSame('no-cache', $response->getHeaderLine('Cache-Control'));

        $script = (string) $response->getBody();

        $this->assertStringContainsString("key.indexOf('flarum-pwa-') === 0", $script);
        $this->assertStringContainsString('self.registration.unregister()', $script);
    }

    #[Test]
    public function it_is_served_under_a_subdirectory_too(): void
    {
        $this->config('url', 'http://localhost/forum');

        $this->assertSame(200, $this->send($this->request('GET', '/forum/sw.js'))->getStatusCode());
    }

    #[Test]
    public function core_s_service_worker_stays_off_when_the_forum_does_not_open_as_an_app(): void
    {
        $this->setting('open_as_app', '0');

        $body = json_decode((string) $this->send($this->request('GET', '/api'))->getBody(), true);

        $this->assertIsArray($body);
        $this->assertFalse($body['data']['attributes']['serviceWorker']);
    }
}
