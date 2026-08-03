@props(['title', 'description'])

@php
    $appName = (string) config('app.name', 'Site');
    $backUrl = url((string) config('public-site.legal.public_url', '/'));
    $effectiveDate = config('public-site.legal.effective_date');
    $headView = config('public-site.auth.head_view');
    $viteAssets = array_values(array_filter((array) config('public-site.auth.vite_assets', []), 'is_string'));
    $legalLinks = collect([
        'legal.privacy' => __('public-site::public-site.legal.privacy.title'),
        'legal.cookies' => __('public-site::public-site.legal.cookies.title'),
        'legal.terms' => __('public-site::public-site.legal.terms.title'),
        'legal.provider' => __('public-site::public-site.legal.provider.title'),
    ])->filter(static fn (string $label, string $route): bool => Route::has($route));
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} - {{ $appName }}</title>

        @if (is_string($headView) && $headView !== '' && view()->exists($headView))
            @include($headView, ['documentTitle' => $title])
        @elseif ($viteAssets !== [])
            @vite($viteAssets)
        @endif

        @fluxAppearance
    </head>
    <body class="min-h-screen bg-white text-zinc-950 antialiased dark:bg-zinc-950 dark:text-white">
        <header class="border-b border-zinc-200 dark:border-zinc-800">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-5 lg:px-8">
                <a href="{{ $backUrl }}" class="text-base font-semibold transition hover:text-pink-800 dark:hover:text-pink-200">{{ $appName }}</a>
                <a href="{{ $backUrl }}" class="inline-flex items-center gap-2 text-sm font-medium text-zinc-600 transition hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white">
                    <flux:icon name="arrow-left" class="size-4" />
                    {{ __('public-site::public-site.common.back_to_site') }}
                </a>
            </div>
        </header>

        <main class="mx-auto max-w-4xl px-6 py-14 lg:px-8 lg:py-20">
            <p class="text-sm font-semibold uppercase tracking-[0.14em] text-pink-700 dark:text-pink-300">{{ __('public-site::public-site.legal.navigation') }}</p>
            <h1 class="mt-4 text-4xl font-semibold leading-tight sm:text-5xl">{{ $title }}</h1>
            <p class="mt-5 max-w-3xl text-lg leading-8 text-zinc-600 dark:text-zinc-300">{{ $description }}</p>
            @if (is_string($effectiveDate) && $effectiveDate !== '')
                <p class="mt-4 text-sm text-zinc-500 dark:text-zinc-400">{{ __('public-site::public-site.legal.effective_date', ['date' => $effectiveDate]) }}</p>
            @endif

            <div class="mt-12 space-y-10">
                {{ $slot }}
            </div>
        </main>

        <footer class="border-t border-zinc-200 dark:border-zinc-800">
            <div class="mx-auto flex max-w-6xl flex-col gap-4 px-6 py-8 text-sm text-zinc-500 dark:text-zinc-400 lg:flex-row lg:items-center lg:justify-between lg:px-8">
                <p>&copy; {{ now()->year }} {{ $appName }}</p>
                <nav class="flex flex-wrap gap-x-5 gap-y-2" aria-label="{{ __('public-site::public-site.legal.navigation') }}">
                    @foreach ($legalLinks as $route => $label)
                        <a href="{{ route($route) }}" class="transition hover:text-zinc-950 dark:hover:text-white">{{ $label }}</a>
                    @endforeach
                </nav>
            </div>
        </footer>

        <x-corexis::cookie-consent :enabled="(bool) config('public-site.cookie_consent.enabled', true)" />
        @fluxScripts
    </body>
</html>
