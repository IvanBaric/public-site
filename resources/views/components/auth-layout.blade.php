@props(['title'])

@php
    $appName = (string) config('app.name', 'Site');
    $brandMark = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($appName, 0, 1));
    $backUrl = url((string) config('public-site.legal.public_url', '/'));
    $headView = config('public-site.auth.head_view');
    $viteAssets = array_values(array_filter((array) config('public-site.auth.vite_assets', []), 'is_string'));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ $title }} - {{ $appName }}</title>

        @if (is_string($headView) && $headView !== '' && view()->exists($headView))
            @include($headView, ['documentTitle' => $title])
        @elseif ($viteAssets !== [])
            @vite($viteAssets)
        @endif

        @fluxAppearance
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased dark:bg-zinc-950 dark:text-white">
        <div class="grid min-h-dvh lg:grid-cols-[minmax(0,1.05fr)_minmax(26rem,0.95fr)]">
            <aside class="relative hidden min-h-dvh overflow-hidden bg-zinc-950 text-white lg:block">
                <picture>
                    <source srcset="{{ asset((string) config('public-site.auth.image.avif')) }}" type="image/avif">
                    <source srcset="{{ asset((string) config('public-site.auth.image.webp')) }}" type="image/webp">
                    <img
                        src="{{ asset((string) config('public-site.auth.image.webp')) }}"
                        alt=""
                        class="absolute inset-0 size-full object-cover"
                        loading="eager"
                        decoding="async"
                        fetchpriority="high"
                    >
                </picture>
                <div class="absolute inset-0 bg-zinc-950/30"></div>
                <div class="absolute inset-x-0 bottom-0 h-2/3 bg-linear-to-t from-zinc-950/90 via-zinc-950/45 to-transparent"></div>

                <a href="{{ $backUrl }}" class="absolute left-10 top-10 z-20 inline-flex items-center gap-3 rounded-lg border border-white/20 bg-zinc-950/55 px-3 py-2 text-sm font-semibold text-white shadow-sm backdrop-blur-md transition hover:bg-zinc-950/75">
                    <span class="flex size-9 items-center justify-center rounded-md bg-white/15 text-sm font-bold ring-1 ring-white/20" aria-hidden="true">{{ $brandMark }}</span>
                    {{ $appName }}
                </a>

                <div class="absolute inset-x-0 bottom-0 z-20 p-10 xl:p-14">
                    <div class="max-w-xl">
                        <p class="text-sm font-semibold uppercase tracking-[0.14em] text-white/70">{{ __('public-site::public-site.auth.editor_eyebrow') }}</p>
                        <h1 class="mt-4 text-4xl font-semibold leading-tight text-white xl:text-5xl">{{ __('public-site::public-site.auth.editor_title') }}</h1>
                        <p class="mt-5 max-w-lg text-base leading-7 text-white/78">{{ __('public-site::public-site.auth.editor_description') }}</p>
                    </div>
                </div>
            </aside>

            <main class="flex min-h-dvh items-center justify-center px-6 py-10 sm:px-8 lg:px-12">
                <div class="w-full max-w-[25rem]">
                    <a href="{{ $backUrl }}" class="mb-9 flex items-center justify-center gap-3 font-semibold lg:hidden">
                        <span class="flex size-10 items-center justify-center rounded-md bg-zinc-950 text-sm font-bold text-white dark:bg-white dark:text-zinc-950" aria-hidden="true">{{ $brandMark }}</span>
                        <span>{{ $appName }}</span>
                    </a>

                    {{ $slot }}
                </div>
            </main>
        </div>

        @fluxScripts
    </body>
</html>
