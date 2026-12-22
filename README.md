# PWA

[![License](https://img.shields.io/badge/license-MIT-blue.svg)](LICENSE.md) [![Latest Stable Version](https://img.shields.io/packagist/v/datlechin/flarum-pwa.svg)](https://packagist.org/packages/datlechin/flarum-pwa) [![Total Downloads](https://img.shields.io/packagist/dt/datlechin/flarum-pwa.svg)](https://packagist.org/packages/datlechin/flarum-pwa) [![Sponsor](https://img.shields.io/github/sponsors/datlechin?logo=githubsponsors&label=Sponsor)](https://github.com/sponsors/datlechin)

A [Flarum](https://flarum.org) extension. Adds an Install button to the header, and lets you set the name and theme color of the forum's app.

Flarum 2.1 can already open the forum as an app. The app icon, splash screen and "Open as an app from the home screen" are in **Appearance**, and the short name is in **Basics**.

## Features

- An Install button in the header, when the browser offers to install the forum. Chrome and Edge do once the forum has an app icon and opens as an app.
- If someone dismisses the install prompt, the button is hidden until they open a new tab.
- An app name to use instead of the forum title.
- A theme color to use instead of the primary color, for the browser's toolbar and the phone's status bar.

Safari has no install prompt. On iPhones and iPads, people add the forum with Share > Add to Home Screen.

## Installation

Requires Flarum 2.1 and PHP 8.2 or later.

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

## Links

- [Packagist](https://packagist.org/packages/datlechin/flarum-pwa)
- [GitHub](https://github.com/datlechin/flarum-pwa)
