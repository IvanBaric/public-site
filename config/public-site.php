<?php

declare(strict_types=1);

use IvanBaric\Pages\Livewire\Admin\PageArchive;
use IvanBaric\PublicSite\Livewire\Account\ChangePassword;

return [
    'enabled' => true,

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
