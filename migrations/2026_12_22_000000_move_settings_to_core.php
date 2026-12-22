<?php

/*
 * This file is part of datlechin/flarum-pwa.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

use Flarum\Forum\Branding\ShortName;
use Flarum\Forum\Branding\SplashScreen;
use Illuminate\Database\Schema\Builder;

// Flarum 2.1 has its own settings for these, so values are moved there when
// core's are empty. The others are replaced by core's app icon, "Open as an
// app" and service worker.
$moved = [
    'short_name' => [
        'key' => 'forum_short_name',
        'valid' => fn (string $value): bool => mb_strlen($value) <= ShortName::MAX_LENGTH,
    ],
    'background_color' => [
        'key' => 'splash_screen_background',
        'valid' => fn (string $value): bool => preg_match(SplashScreen::BACKGROUND_PATTERN, $value) === 1,
    ],
];

$removed = ['display', 'icon_192', 'icon_512', 'sw_enabled', 'sw_version'];

return [
    'up' => function (Builder $schema) use ($moved, $removed): void {
        $connection = $schema->getConnection();

        foreach ($moved as $old => $new) {
            $value = trim((string) $connection->table('settings')->where('key', "datlechin-pwa.$old")->value('value'));

            if ($value === '' || ! $new['valid']($value)) {
                continue;
            }

            if ((string) $connection->table('settings')->where('key', $new['key'])->value('value') === '') {
                $connection->table('settings')->updateOrInsert(['key' => $new['key']], ['value' => $value]);
            }
        }

        // The old default was standalone. Core keeps "Open as an app" off for
        // forums upgrading from 2.0, which would open installed apps in a tab.
        if ($connection->table('settings')->where('key', 'datlechin-pwa.display')->value('value') !== 'browser') {
            $connection->table('settings')->updateOrInsert(['key' => 'open_as_app'], ['value' => '1']);
        }

        $connection->table('settings')
            ->whereIn('key', array_map(
                fn (string $key): string => "datlechin-pwa.$key",
                array_merge(array_keys($moved), $removed),
            ))
            ->delete();
    },

    'down' => function (Builder $schema) use ($moved): void {
        $connection = $schema->getConnection();

        foreach ($moved as $old => $new) {
            $value = (string) $connection->table('settings')->where('key', $new['key'])->value('value');

            if ($value !== '') {
                $connection->table('settings')->insertOrIgnore(['key' => "datlechin-pwa.$old", 'value' => $value]);
            }
        }
    },
];
