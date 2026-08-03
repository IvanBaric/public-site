# IvanBaric Public Site

`ivanbaric/public-site` is the thin runtime integration package for public-first administration.

It provides:

- a reusable public user menu
- safe menu item configuration
- automatic activation of the Pages public-site runtime
- optional Velora Organization subject discovery
- automatic registration of available Pages management panels
- an embeddable account password panel
- extension points for host and optional package panels

It does not own pages, sections, section items, templates, teams, billing, statistics, or other domain records. Those remain in their dedicated packages.

## Installation

The recommended installation path is the Starter preset:

```bash
composer require ivanbaric/starter:dev-main
php artisan starter:install --preset=public-site
```

Direct package installation is supported for existing applications:

```bash
composer require ivanbaric/public-site:dev-main
php artisan vendor:publish --tag=public-site-config
```

Render the default user menu inside a Livewire-aware public header:

```blade
<x-public-site::user-menu />
```

Host applications may add menu items and Pages management panels in `config/public-site.php`. Database configuration never accepts arbitrary PHP or Blade paths; package integrations remain registered in code/config.

The package enables the main Pages public route and preserves an explicitly configured `pages.public_site.subject.model`. When that value is empty, the Starter preset automatically uses the configured Velora Organization model. When Niva Template is installed, its public layout is selected automatically. A host may override or disable each fallback in `public-site.pages`.
