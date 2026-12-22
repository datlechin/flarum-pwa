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

use Flarum\Frontend\Document;
use Flarum\Settings\SettingsRepositoryInterface;

/**
 * The app name and theme color an admin set in place of the forum title and
 * primary color.
 */
class AppOverrides
{
    public function __construct(
        protected SettingsRepositoryInterface $settings,
    ) {
    }

    public function __invoke(Document $document): void
    {
        if ($color = $this->setting('theme_color')) {
            $document->meta['theme-color'] = $color;
        }
    }

    /**
     * @param array<string, mixed> $manifest
     * @return array<string, mixed>
     */
    public function manifest(array $manifest): array
    {
        if ($name = $this->setting('name')) {
            $manifest['name'] = $name;
        }

        if ($color = $this->setting('theme_color')) {
            $manifest['theme_color'] = $color;
        }

        return $manifest;
    }

    protected function setting(string $key): ?string
    {
        $value = $this->settings->get("datlechin-pwa.$key");

        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }
}
