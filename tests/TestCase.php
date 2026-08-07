<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Tests;

use Flux\FluxServiceProvider;
use IvanBaric\Corexis\CorexisServiceProvider;
use IvanBaric\Pages\PagesServiceProvider;
use IvanBaric\PublicSite\PublicSiteServiceProvider;
use IvanBaric\TemplateEngine\TemplateEngineServiceProvider;
use Laravel\Fortify\FortifyServiceProvider;
use Livewire\LivewireServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

abstract class TestCase extends Orchestra
{
    protected function getPackageProviders($app): array
    {
        return [
            CorexisServiceProvider::class,
            TemplateEngineServiceProvider::class,
            LivewireServiceProvider::class,
            FluxServiceProvider::class,
            FortifyServiceProvider::class,
            PagesServiceProvider::class,
            PublicSiteServiceProvider::class,
        ];
    }

    protected function defineEnvironment($app): void
    {
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
        $app['config']->set('cache.default', 'array');
        $app['config']->set('app.key', 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=');
        $app['config']->set('public-site.auth.vite_assets', []);
        $app['config']->set('mail.default', 'array');
    }
}
