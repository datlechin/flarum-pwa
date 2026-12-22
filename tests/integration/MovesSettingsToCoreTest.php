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

class MovesSettingsToCoreTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->extension('datlechin-pwa');
    }

    #[Test]
    public function the_short_name_and_background_move_to_core(): void
    {
        $this->store([
            'datlechin-pwa.short_name' => 'Cast Iron',
            'datlechin-pwa.background_color' => '#f4efe6',
        ]);

        $this->migrate('up');

        $this->assertSame('Cast Iron', $this->value('forum_short_name'));
        $this->assertSame('#f4efe6', $this->value('splash_screen_background'));
        $this->assertNull($this->value('datlechin-pwa.short_name'));
        $this->assertNull($this->value('datlechin-pwa.background_color'));
    }

    #[Test]
    public function a_value_already_set_in_core_is_kept(): void
    {
        $this->store([
            'forum_short_name' => 'Skillets',
            'datlechin-pwa.short_name' => 'Cast Iron',
        ]);

        $this->migrate('up');

        $this->assertSame('Skillets', $this->value('forum_short_name'));
        $this->assertNull($this->value('datlechin-pwa.short_name'));
    }

    #[Test]
    public function an_empty_core_value_is_filled_in(): void
    {
        $this->store([
            'forum_short_name' => '',
            'datlechin-pwa.short_name' => 'Cast Iron',
        ]);

        $this->migrate('up');

        $this->assertSame('Cast Iron', $this->value('forum_short_name'));
    }

    #[Test]
    public function values_core_would_refuse_are_not_moved(): void
    {
        $this->store([
            'datlechin-pwa.short_name' => 'The Cast Iron Cooking Club',
            'datlechin-pwa.background_color' => 'rgba(0, 0, 0, 0.5)',
        ]);

        $this->migrate('up');

        $this->assertNull($this->value('forum_short_name'));
        $this->assertNull($this->value('splash_screen_background'));
    }

    #[Test]
    public function the_settings_core_replaces_are_removed_and_the_others_kept(): void
    {
        $this->store([
            'datlechin-pwa.name' => 'Cast Iron',
            'datlechin-pwa.theme_color' => '#b84a1c',
            'datlechin-pwa.display' => 'fullscreen',
            'datlechin-pwa.icon_192' => '/assets/pwa-192.png',
            'datlechin-pwa.icon_512' => '/assets/pwa-512.png',
            'datlechin-pwa.sw_enabled' => '1',
            'datlechin-pwa.sw_version' => '3',
        ]);

        $this->migrate('up');

        $this->assertSame('Cast Iron', $this->value('datlechin-pwa.name'));
        $this->assertSame('#b84a1c', $this->value('datlechin-pwa.theme_color'));

        foreach (['display', 'icon_192', 'icon_512', 'sw_enabled', 'sw_version'] as $key) {
            $this->assertNull($this->value("datlechin-pwa.$key"), "$key was left behind");
        }
    }

    #[Test]
    public function the_forum_opens_as_an_app_as_it_did_by_default(): void
    {
        $this->store(['open_as_app' => '0']);

        $this->migrate('up');

        $this->assertSame('1', $this->value('open_as_app'));
    }

    #[Test]
    public function every_display_mode_but_the_browser_opens_as_an_app(): void
    {
        $this->store(['open_as_app' => '0', 'datlechin-pwa.display' => 'fullscreen']);

        $this->migrate('up');

        $this->assertSame('1', $this->value('open_as_app'));
    }

    #[Test]
    public function the_browser_display_mode_keeps_opening_in_the_browser(): void
    {
        $this->store(['open_as_app' => '0', 'datlechin-pwa.display' => 'browser']);

        $this->migrate('up');

        $this->assertSame('0', $this->value('open_as_app'));
    }

    #[Test]
    public function a_forum_without_the_old_settings_gains_nothing(): void
    {
        $before = $this->database()->table('settings')->count();

        $this->migrate('up');

        $this->assertSame($before, $this->database()->table('settings')->count());
    }

    #[Test]
    public function rolling_back_copies_core_s_values_back(): void
    {
        $this->store([
            'forum_short_name' => 'Cast Iron',
            'splash_screen_background' => '#f4efe6',
        ]);

        $this->migrate('down');

        $this->assertSame('Cast Iron', $this->value('datlechin-pwa.short_name'));
        $this->assertSame('#f4efe6', $this->value('datlechin-pwa.background_color'));
        $this->assertSame('Cast Iron', $this->value('forum_short_name'));
    }

    private function migrate(string $direction): void
    {
        $migration = require __DIR__.'/../../migrations/2026_12_22_000000_move_settings_to_core.php';

        $migration[$direction]($this->database()->getSchemaBuilder());
    }

    /**
     * @param array<string, string> $values
     */
    private function store(array $values): void
    {
        foreach ($values as $key => $value) {
            $this->database()->table('settings')->updateOrInsert(['key' => $key], ['value' => $value]);
        }
    }

    private function value(string $key): ?string
    {
        $value = $this->database()->table('settings')->where('key', $key)->value('value');

        return is_string($value) ? $value : null;
    }
}
