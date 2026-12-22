# PWA

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-pwa.svg)](https://packagist.org/packages/datlechin/flarum-pwa) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-pwa.svg)](https://packagist.org/packages/datlechin/flarum-pwa) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Adds an Install button to the header, and lets you set the name and theme color of the forum's app.

## Features

- An Install button in the header, shown when the browser offers to install the forum. Chrome and Edge offer it once the forum has an app icon and "Open as an app from the home screen" is on, both in **Appearance**.
- If someone dismisses the install prompt, the button stays hidden until they open a new tab.
- An app name and theme color to use instead of the forum title and primary color.

Safari has no install prompt. On iPhone and iPad, people use Share > Add to Home Screen.

## Installation

Requires Flarum 2.1.

```sh
composer require datlechin/flarum-pwa:"*"
```

## Updating

```sh
composer update datlechin/flarum-pwa:"*"
php flarum migrate
php flarum cache:clear
```

## Settings

| Setting | Default | Description |
| --- | --- | --- |
| App Name | Forum title | Shown when someone installs the forum as an app. |
| Theme Color | Primary color | Used for the browser's toolbar and the phone's status bar. |

## Sponsors

If this extension is useful to you, you can sponsor the work via [GitHub Sponsors](https://github.com/sponsors/datlechin) or [Buy Me a Coffee](https://buymeacoffee.com/ngoquocdat).

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-pwa)
- [GitHub](https://github.com/datlechin/flarum-pwa)
