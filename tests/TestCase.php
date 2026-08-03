<?php

declare(strict_types=1);

namespace IvanBaric\PublicSite\Tests;

use IvanBaric\Corexis\CorexisServiceProvider;
use IvanBaric\Pages\PagesServiceProvider;
use IvanBaric\PublicSite\PublicSiteServiceProvider;
use IvanBaric\TemplateEngine\TemplateEngineServiceProvider;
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
    }
}
