<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;
use InvalidArgumentException;
use IvanBaric\Pages\Support\PublicManagementRegistry;
use IvanBaric\PublicSite\Livewire\Account\ChangePassword;
use IvanBaric\PublicSite\Support\PublicSiteMenuRegistry;
use Livewire\Livewire;

final class PublicSiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/public-site.php', 'public-site');
        $this->configurePagesRouting();

        $this->app->singleton(PublicSiteMenuRegistry::class);
    }

    public function boot(): void
    {
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'public-site');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'public-site');
        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'public-site');
        Blade::component('public-site::components.user-menu', 'public-user-menu');

        if (class_exists(Livewire::class)) {
            Livewire::component('public-site.account.change-password', ChangePassword::class);
        }

        $this->configurePagesRuntime();
        $this->registerPagesPanels();

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/public-site.php' => config_path('public-site.php'),
        ], 'public-site-config');

        $this->publishes([
            __DIR__.'/../lang' => lang_path('vendor/public-site'),
        ], 'public-site-translations');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/public-site'),
        ], 'public-site-views');
    }

    private function configurePagesRuntime(): void
    {
        if (! (bool) config('public-site.enabled', true)) {
            return;
        }

        $layout = config('public-site.pages.layout');

        if ((! is_string($layout) || $layout === '')
            && (bool) config('public-site.pages.use_niva_template_layout', true)
            && view()->exists('niva-template::components.public-layout')) {
            $layout = 'niva-template::public-layout';
        }

        if (is_string($layout) && $layout !== '') {
            config()->set('pages.public_site.layout', $layout);
        }

        if (is_string(config('pages.public_site.subject.model'))
            && config('pages.public_site.subject.model') !== '') {
            return;
        }

        $subjectModel = config('public-site.pages.subject_model');

        if ((! is_string($subjectModel) || $subjectModel === '')
            && (bool) config('public-site.pages.use_velora_organization', true)) {
            $subjectModel = config('velora.models.organization');
        }

        if (is_string($subjectModel) && $subjectModel !== '' && class_exists($subjectModel)) {
            config()->set('pages.public_site.subject.model', $subjectModel);
        }
    }

    private function configurePagesRouting(): void
    {
        if (! (bool) config('public-site.enabled', true)) {
            return;
        }

        config()->set(
            'pages.public_site.enabled',
            (bool) config('public-site.pages.public_site_enabled', true),
        );
        config()->set(
            'pages.public_site.route.enabled',
            (bool) config('public-site.pages.route_enabled', true),
        );
        config()->set(
            'pages.public_site.content_route.enabled',
            (bool) config('public-site.pages.content_route_enabled', false),
        );

        $prefix = trim((string) config('public-site.pages.route_prefix', ''), '/');

        if ($prefix !== '' && preg_match('/\A[A-Za-z0-9-]+(?:\/[A-Za-z0-9-]+)*\z/', $prefix) !== 1) {
            throw new InvalidArgumentException('PUBLIC_SITE_PREFIX may contain only URL-safe path segments.');
        }

        $routeBase = $prefix === '' ? '' : '/'.$prefix;

        config()->set('pages.public_site.route.uri', $routeBase.'/{subjectSlug}/{pageSlug?}');
        config()->set('pages.public_site.content_route.uri', $routeBase.'/{subjectSlug}/{pageSlug}/{contentSlug}');
    }

    private function registerPagesPanels(): void
    {
        if (! (bool) config('public-site.enabled', true)
            || ! class_exists(PublicManagementRegistry::class)) {
            return;
        }

        $configured = config('public-site.panels', []);
        $existing = config('pages.public_management.panels', []);

        if (! is_array($configured) || ! is_array($existing)) {
            return;
        }

        $available = [];

        foreach ($configured as $key => $panel) {
            if (is_string($key) && is_array($panel) && $this->panelIsAvailable($panel)) {
                $available[$key] = $panel;
            }
        }

        config()->set('pages.public_management.enabled', true);
        config()->set(
            'pages.public_management.event',
            (string) config('public-site.management_event', 'pages-open-public-management'),
        );
        config()->set('pages.public_management.panels', array_replace($available, $existing));
    }

    /** @param array<string, mixed> $panel */
    private function panelIsAvailable(array $panel): bool
    {
        $component = $panel['component'] ?? null;

        return ! is_string($component) || $component === '' || class_exists($component);
    }
}
