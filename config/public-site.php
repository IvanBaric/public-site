<?php

declare(strict_types=1);

use IvanBaric\Pages\Livewire\Admin\PageArchive;
use IvanBaric\PublicSite\Livewire\Account\ChangePassword;

return [
    'enabled' => true,

    'admin' => [
        'enabled' => env('PUBLIC_SITE_ADMIN_ENABLED', true),
        'prefix' => env('PUBLIC_SITE_ADMIN_PREFIX', 'app'),
        'middleware' => ['web', 'auth'],
        'public_url' => env('PUBLIC_SITE_ADMIN_PUBLIC_URL'),
        'pages_prefix' => env('PUBLIC_SITE_PAGES_ADMIN_PREFIX'),
        'navigation' => [
            ['key' => 'dashboard', 'label' => 'public-site::public-site.admin.navigation.dashboard', 'description' => 'public-site::public-site.admin.modules.dashboard', 'icon' => 'home', 'route' => 'public-site.admin.dashboard', 'active' => 'public-site.admin.dashboard', 'sort_order' => 10],
            ['key' => 'website', 'label' => 'public-site::public-site.admin.navigation.website', 'description' => 'public-site::public-site.admin.modules.website', 'icon' => 'globe-alt', 'public_url' => true, 'external' => true, 'sort_order' => 20],
            ['key' => 'pages', 'label' => 'public-site::public-site.admin.navigation.pages', 'description' => 'public-site::public-site.admin.modules.pages', 'icon' => 'document-text', 'route' => 'admin.pages.index', 'active' => ['admin.pages.index', 'admin.pages.create', 'admin.pages.edit', 'admin.pages.show', 'admin.pages.sections*'], 'sort_order' => 30],
            ['key' => 'modules', 'label' => 'public-site::public-site.admin.navigation.modules', 'description' => 'public-site::public-site.admin.modules.modules', 'icon' => 'rectangle-stack', 'route' => 'admin.pages.blueprints.index', 'active' => 'admin.pages.blueprints.*', 'sort_order' => 35],
            ['key' => 'blog', 'label' => 'public-site::public-site.admin.navigation.blog', 'description' => 'public-site::public-site.admin.modules.blog', 'icon' => 'newspaper', 'route' => 'admin.blog.index', 'active' => 'admin.blog.*', 'sort_order' => 40],
            ['key' => 'galleries', 'label' => 'public-site::public-site.admin.navigation.galleries', 'description' => 'public-site::public-site.admin.modules.galleries', 'icon' => 'photo', 'route' => 'admin.galleries.index', 'active' => 'admin.galleries.*', 'sort_order' => 50],
            ['key' => 'team', 'label' => 'public-site::public-site.admin.navigation.team', 'description' => 'public-site::public-site.admin.modules.team', 'icon' => 'users', 'route' => 'teams.settings', 'active' => 'teams.*', 'sort_order' => 60],
            ['key' => 'archive', 'label' => 'public-site::public-site.admin.navigation.archive', 'description' => 'public-site::public-site.admin.modules.archive', 'icon' => 'archive-box', 'route' => 'admin.pages.archive', 'active' => 'admin.pages.archive', 'separator_before' => true, 'sort_order' => 70],
            ['key' => 'settings', 'label' => 'public-site::public-site.admin.navigation.settings', 'description' => 'public-site::public-site.admin.modules.settings', 'icon' => 'cog-6-tooth', 'route' => 'settings.pages.index', 'active' => 'settings.pages.*', 'sort_order' => 80],
        ],
    ],

    'auth' => [
        'enabled' => env('PUBLIC_SITE_AUTH_ENABLED', true),
        'redirect' => env('PUBLIC_SITE_LOGIN_REDIRECT', '/'),
        'vite_assets' => ['resources/css/app.css', 'resources/js/app.js'],
        'head_view' => null,
        'image' => [
            'avif' => 'vendor/public-site/auth/login-workshop.avif',
            'webp' => 'vendor/public-site/auth/login-workshop.webp',
        ],
        'password_confirmation' => [
            'burst_attempts' => 5,
            'hourly_attempts' => 30,
        ],
        'password_reset' => [
            'burst_attempts' => 5,
            'hourly_attempts' => 10,
            'ip_hourly_attempts' => 30,
        ],
    ],

    'cookie_consent' => [
        'enabled' => env('PUBLIC_SITE_COOKIE_CONSENT_ENABLED', true),
        'uri' => env('PUBLIC_SITE_COOKIE_CONSENT_URI', 'cookie-preferences'),
        'forget_when_necessary' => [],
    ],

    'legal' => [
        'enabled' => env('PUBLIC_SITE_LEGAL_ENABLED', true),
        'prefix' => env('PUBLIC_SITE_LEGAL_PREFIX', 'legal'),
        'public_url' => env('PUBLIC_SITE_LEGAL_BACK_URL', env('PUBLIC_SITE_LOGIN_REDIRECT', '/')),
        'effective_date' => env('PUBLIC_SITE_LEGAL_EFFECTIVE_DATE'),
        'provider' => [
            'name' => env('LEGAL_PROVIDER_NAME'),
            'legal_form' => env('LEGAL_PROVIDER_LEGAL_FORM'),
            'address' => env('LEGAL_PROVIDER_ADDRESS'),
            'tax_id' => env('LEGAL_PROVIDER_TAX_ID'),
            'vat_id' => env('LEGAL_PROVIDER_VAT_ID'),
            'registry' => env('LEGAL_PROVIDER_REGISTRY'),
            'registration_number' => env('LEGAL_PROVIDER_REGISTRATION_NUMBER'),
            'authority' => env('LEGAL_PROVIDER_AUTHORITY'),
            'email' => env('LEGAL_PROVIDER_EMAIL', env('MAIL_FROM_ADDRESS')),
            'phone' => env('LEGAL_PROVIDER_PHONE'),
            'privacy_email' => env('LEGAL_PRIVACY_EMAIL', env('LEGAL_PROVIDER_EMAIL', env('MAIL_FROM_ADDRESS'))),
            'complaints_email' => env('LEGAL_COMPLAINTS_EMAIL', env('LEGAL_PROVIDER_EMAIL', env('MAIL_FROM_ADDRESS'))),
        ],
    ],

    'management_event' => 'pages-open-public-management',

    'pages' => [
        'public_site_enabled' => true,
        'route_enabled' => true,
        'content_route_enabled' => false,
        'route_prefix' => env('PUBLIC_SITE_PREFIX', ''),
        'subject_model' => null,
        'use_velora_organization' => true,
        'layout' => null,
        'use_niva_template_layout' => true,
        'head_view' => 'public-site::partials.head',
    ],

    'menu' => [
        'items' => [
            [
                'key' => 'pages',
                'label' => 'public-site::public-site.menu.pages',
                'icon' => 'document-text',
                'permission' => 'pages.view',
                'panel' => 'pages',
                'sort_order' => 30,
            ],
            [
                'key' => 'archive',
                'label' => 'public-site::public-site.menu.archive',
                'icon' => 'archive-box',
                'permission' => 'pages.update',
                'panel' => 'archive',
                'sort_order' => 40,
            ],
            [
                'key' => 'account',
                'label' => 'public-site::public-site.menu.account',
                'icon' => 'user-circle',
                'panel' => 'account',
                'sort_order' => 80,
            ],
        ],
    ],

    'panels' => [
        'pages' => [
            'title' => 'public-site::public-site.menu.pages',
            'icon' => 'document-text',
            'permission' => 'pages.view',
            'event' => 'pages-open-public-page-structure',
        ],
        'archive' => [
            'title' => 'public-site::public-site.menu.archive',
            'icon' => 'archive-box',
            'permission' => 'pages.update',
            'component' => PageArchive::class,
            'parameters' => ['embedded' => true],
        ],
        'account' => [
            'title' => 'public-site::public-site.menu.account',
            'icon' => 'user-circle',
            'component' => ChangePassword::class,
            'parameters' => ['embedded' => true],
        ],
    ],
];
