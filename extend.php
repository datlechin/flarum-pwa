<?php

/*
 * This file is part of datlechin/flarum-pwa.
 *
 * Copyright (c) 2026 Ngo Quoc Dat.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace Datlechin\Pwa;

use Flarum\Extend;

return [
    (new Extend\Frontend('forum'))
        ->js(__DIR__.'/js/dist/forum.js')
        ->content(AppOverrides::class),

    (new Extend\Frontend('admin'))
        ->js(__DIR__.'/js/dist/admin.js'),

    new Extend\Locales(__DIR__.'/locale'),

    (new Extend\Theme())
        ->manifest(fn (array $manifest) => resolve(AppOverrides::class)->manifest($manifest)),

    (new Extend\Routes('forum'))
        ->get('/sw.js', 'datlechin-pwa.sw', Http\RemoveOldServiceWorker::class),
];
