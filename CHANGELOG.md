# Changelog

All notable changes to this project are documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.1.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [1.0.0] - 2026-12-22

Requires Flarum 2.1, which has its own web app manifest and service worker. The extension now builds on them.

### Changed

- **Breaking:** Requires Flarum 2.1.
- **Breaking:** The manifest is Flarum's own, at `/manifest`, instead of `/manifest.webmanifest`. The extension only changes its name and theme color.
- **Breaking:** The display mode is replaced by "Open as an app from the home screen" in Appearance. It is turned on unless the display mode was "Browser tab".
- The short name is moved to Flarum's Short Name setting in Basics, if that is empty.
- The background color is moved to Flarum's Splash Screen Background setting in Appearance, if that is empty.

### Removed

- **Breaking:** The icon URL settings. Upload an App Icon in Appearance instead.
- **Breaking:** The service worker and its cache settings. When the forum opens as an app, Flarum's own service worker shows an offline page instead.

### Fixed

- On Flarum 2.1, the forum script threw `Cannot read properties of undefined (reading 'attribute')`, so the Install button never showed.
- The service worker answered page loads from its cache first, so a page could show an old state, such as being logged out right after logging in. Browsers that still have it remove it and its cache on their next visit.
- The theme color only changed the manifest, not the page's `theme-color` tag.
- The installed app was locked to portrait.
- On a forum in a subfolder, the manifest and service worker URLs pointed to the domain root.

[1.0.0]: https://github.com/datlechin/flarum-pwa/releases/tag/v1.0.0
