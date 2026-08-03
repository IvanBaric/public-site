# IvanBaric Public Site

`ivanbaric/public-site` is the thin runtime integration package for public-first administration.

It provides:

- a reusable public user menu
- safe menu item configuration
- automatic activation of the Pages public-site runtime
- optional Velora Organization subject discovery
- automatic registration of available Pages management panels
- an embeddable account password panel
- Fortify-backed login, forgotten-password and reset-password flows
- reusable frontend login and password-reset modals
- Corexis cookie-consent persistence
- configurable privacy, cookie, terms and provider pages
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
php artisan vendor:publish --tag=public-site-assets
```

Render the default user menu inside a Livewire-aware public header:

```blade
<x-public-site::user-menu />
```

Host applications may add menu items and Pages management panels in `config/public-site.php`. Database configuration never accepts arbitrary PHP or Blade paths; package integrations remain registered in code/config.

The package enables the main Pages public route and preserves an explicitly configured `pages.public_site.subject.model`. When that value is empty, the Starter preset automatically uses the configured Velora Organization model. When Niva Template is installed, its public layout is selected automatically. A host may override or disable each fallback in `public-site.pages`.

## Authentication and legal configuration

The reusable auth flow is enabled by default. Set the public CMS destination and the real legal provider details in the host environment:

```dotenv
PUBLIC_SITE_LOGIN_REDIRECT=/demo/my-site
LEGAL_PROVIDER_NAME="Example business"
LEGAL_PROVIDER_ADDRESS="Example address"
LEGAL_PROVIDER_TAX_ID="Example tax ID"
LEGAL_PROVIDER_EMAIL=hello@example.com
LEGAL_PRIVACY_EMAIL=privacy@example.com
```

Registration is deliberately disabled. Only password reset is enabled through Fortify, with enumeration-safe responses and rate limits. Legal pages never invent missing provider data; local applications show a configuration notice until the host supplies real values.
