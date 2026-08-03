<?php

declare(strict_types=1);

use IvanBaric\Pages\Livewire\Admin\PageArchive;
use IvanBaric\PublicSite\Livewire\Account\ChangePassword;

return [
    'enabled' => true,

    'auth' => [
        'enabled' => env('PUBLIC_SITE_AUTH_ENABLED', true),
        'redirect' => env('PUBLIC_SITE_LOGIN_REDIRECT', '/'),
        'vite_assets' => ['resources/css/app.css', 'resources/js/app.js'],
        'head_view' => null,
        'image' => [
            'avif' => 'vendor/public-site/auth/login-workshop.avif',
            'webp' => 'vendor/public-site/auth/login-workshop.webp',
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
