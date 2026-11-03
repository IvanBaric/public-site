<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use InvalidArgumentException;
use IvanBaric\Pages\Support\PublicManagementRegistry;
use IvanBaric\PublicSite\Actions\ResetUserPasswordAction;
use IvanBaric\PublicSite\Http\Responses\LoginResponse;
use IvanBaric\PublicSite\Http\Responses\PasswordResetLinkResponse;
use IvanBaric\PublicSite\Http\Responses\PasswordResetResponse;
use IvanBaric\PublicSite\Livewire\Account\ChangePassword;
use IvanBaric\PublicSite\Livewire\Auth\RequestPasswordReset;
use IvanBaric\PublicSite\Models\WebsiteOrganization;
use IvanBaric\PublicSite\Support\AdminContext;
use IvanBaric\PublicSite\Support\PublicSiteMenuRegistry;
use Laravel\Fortify\Contracts\FailedPasswordResetLinkRequestResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;
use Laravel\Fortify\Contracts\PasswordResetResponse as PasswordResetResponseContract;
use Laravel\Fortify\Contracts\SuccessfulPasswordResetLinkRequestResponse;
use Laravel\Fortify\Features;
use Laravel\Fortify\Fortify;
use Livewire\Livewire;

final class PublicSiteServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/public-site.php', 'public-site');
        $this->configurePagesRouting();
        $this->configureAdminRouting();
        $this->configureAuthentication();
        $this->validatePublicRoutes();
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        $this->app->singleton(PublicSiteMenuRegistry::class);
        $this->app->singleton(AdminContext::class);
    }

    public function boot(): void
    {
        Relation::morphMap([
            WebsiteOrganization::MORPH_ALIAS => WebsiteOrganization::class,
        ]);

        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->loadTranslationsFrom(__DIR__.'/../lang', 'public-site');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'public-site');
        Blade::anonymousComponentPath(__DIR__.'/../resources/views/components', 'public-site');
        Blade::component('public-site::components.user-menu', 'public-user-menu');

        if (class_exists(Livewire::class)) {
            Livewire::component('public-site.account.change-password', ChangePassword::class);
            Livewire::component('public-site.auth.request-password-reset', RequestPasswordReset::class);
        }

        $this->configureAuthenticationRuntime();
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
            __DIR__.'/../resources/stubs/views/layouts/app.blade.php' => resource_path('views/layouts/app.blade.php'),
        ], 'public-site-views');

        $this->publishes([
            __DIR__.'/../resources/images' => public_path('vendor/public-site'),
        ], 'public-site-assets');
    }

    private function configureAuthentication(): void
    {
        $enabled = (bool) config('public-site.auth.enabled', true);
        $redirect = (string) config('public-site.auth.redirect', '/');

        config()->set('fortify.views', $enabled);
        config()->set('fortify.features', $enabled ? [Features::resetPasswords()] : []);
        config()->set('fortify.home', $redirect);
        config()->set('fortify.redirects.login', $redirect);
        config()->set('fortify.redirects.logout', $redirect);
        config()->set('fortify.redirects.password-reset', $redirect);
        config()->set('fortify.lowercase_usernames', true);
        config()->set('fortify.limiters.login', 'public-site-login');
        config()->set('fortify.middleware', array_values(array_unique([
            ...(array) config('fortify.middleware', ['web']),
            \IvanBaric\PublicSite\Http\Middleware\ValidatePasswordResetInput::class,
            \IvanBaric\PublicSite\Http\Middleware\ProtectPasswordConfirmation::class,
        ])));
    }

    private function configureAuthenticationRuntime(): void
    {
        if (! (bool) config('public-site.auth.enabled', true)) {
            return;
        }

        Fortify::loginView(static fn () => view('public-site::auth.login'));
        Fortify::requestPasswordResetLinkView(static fn () => view('public-site::auth.forgot-password'));
        Fortify::resetPasswordView(static fn (Request $request) => view('public-site::auth.reset-password', [
            'request' => $request,
        ]));
        Fortify::resetUserPasswordsUsing(ResetUserPasswordAction::class);

        $this->app->singleton(LoginResponseContract::class, LoginResponse::class);
        $this->app->singleton(PasswordResetResponseContract::class, PasswordResetResponse::class);
        $this->app->singleton(FailedPasswordResetLinkRequestResponse::class, PasswordResetLinkResponse::class);
        $this->app->singleton(SuccessfulPasswordResetLinkRequestResponse::class, PasswordResetLinkResponse::class);

        RateLimiter::for('public-site-password-confirmation', static function (Request $request): array {
            $actor = (string) $request->user()?->getAuthIdentifier();

            return [
                Limit::perMinute(max(1, (int) config('public-site.auth.password_confirmation.burst_attempts', 5)))
                    ->by('burst:'.hash('sha256', $actor.'|'.$request->ip())),
                Limit::perHour(max(1, (int) config('public-site.auth.password_confirmation.hourly_attempts', 30)))
                    ->by('actor-hour:'.hash('sha256', $actor)),
            ];
        });

        foreach (['public-site-password-reset-link', 'public-site-password-reset-token'] as $name) {
            RateLimiter::for($name, \IvanBaric\PublicSite\Support\PasswordResetRateLimits::forRequest(...));
        }

        RateLimiter::for('public-site-login', static function (Request $request): Limit {
            $username = $request->input(Fortify::username());
            if ($username !== null && ! is_string($username)) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    Fortify::username() => __('Unesite ispravan podatak za prijavu.'),
                ]);
            }

            $key = Str::transliterate(
                Str::lower((string) $username).'|'.$request->ip(),
            );

            return Limit::perMinute(5)->by($key);
        });
    }

    private function validatePublicRoutes(): void
    {
        foreach ([
            'PUBLIC_SITE_COOKIE_CONSENT_URI' => config('public-site.cookie_consent.uri', 'cookie-preferences'),
            'PUBLIC_SITE_LEGAL_PREFIX' => config('public-site.legal.prefix', 'legal'),
            'PUBLIC_SITE_ADMIN_PREFIX' => config('public-site.admin.prefix', 'app'),
        ] as $label => $value) {
            $path = trim((string) $value, '/');

            if ($path === '' || preg_match('/\A[A-Za-z0-9-]+(?:\/[A-Za-z0-9-]+)*\z/', $path) !== 1) {
                throw new InvalidArgumentException($label.' may contain only URL-safe path segments.');
            }
        }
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

        $headView = config('public-site.pages.head_view', 'public-site::partials.head');

        if ((! is_string(config('niva-template.layout.head_view'))
                || config('niva-template.layout.head_view') === '')
            && is_string($headView)
            && $headView !== '') {
            config()->set('niva-template.layout.head_view', $headView);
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

    private function configureAdminRouting(): void
    {
        if (! (bool) config('public-site.admin.enabled', true)) {
            return;
        }

        $prefix = trim((string) config('public-site.admin.prefix', 'app'), '/');
        $pagesPrefix = trim((string) config('public-site.admin.pages_prefix', ''), '/');

        if ($pagesPrefix === '') {
            $pagesPrefix = $prefix.'/pages';
        }

        if (preg_match('/\A[A-Za-z0-9-]+(?:\/[A-Za-z0-9-]+)*\z/', $pagesPrefix) !== 1) {
            throw new InvalidArgumentException('PUBLIC_SITE_PAGES_ADMIN_PREFIX may contain only URL-safe path segments.');
        }

        config()->set('pages.admin.prefix', $pagesPrefix);
        config()->set('pages.admin_ui.layout', 'layouts.app');
        config()->set('blog.admin_ui.layout', 'layouts.app');
        config()->set('settings.ui.layout', 'layouts.app');
        config()->set('velora.views.layouts.app', 'layouts.app');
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
