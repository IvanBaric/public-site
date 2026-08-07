@props(['title' => null])

@php
    $user = auth()->user();
    $context = app(\IvanBaric\PublicSite\Support\AdminContext::class);
    $navigation = $context->navigation($user);
    $publicUrl = $context->publicUrl($user);
    $appName = (string) config('app.name', 'Site');
    $brandMark = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($appName, 0, 1));
    $nameParts = \Illuminate\Support\Str::of((string) $user?->name)->explode(' ')->filter()->take(2);
    $initials = $nameParts->map(fn (string $part): string => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))->implode('');
    $initials = $initials !== '' ? $initials : $brandMark;
    $documentTitle = filled($title) ? $title.' - '.$appName : $appName;
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="admin-root">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ $documentTitle }}</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link rel="stylesheet" href="https://fonts.bunny.net/css?family=lexend:400,500,600,700">
        @include('public-site::partials.head', ['documentTitle' => $documentTitle])
    </head>
    <body class="admin-shell min-h-screen bg-white font-sans text-zinc-950 antialiased dark:bg-zinc-900 dark:text-white">
        <flux:sidebar sticky collapsible class="border-r border-zinc-200 bg-zinc-50 dark:border-zinc-800 dark:bg-zinc-950">
            <flux:sidebar.header>
                <flux:sidebar.brand :name="$appName" :href="route('public-site.admin.dashboard')">
                    <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center rounded-md bg-accent text-sm font-bold text-accent-foreground">{{ $brandMark }}</x-slot>
                </flux:sidebar.brand>
                <flux:sidebar.collapse class="in-data-flux-sidebar-on-desktop:not-in-data-flux-sidebar-collapsed-desktop:-mr-2" />
            </flux:sidebar.header>

            <flux:sidebar.nav>
                @foreach ($navigation as $item)
                    @if ((bool) ($item['separator_before'] ?? false))
                        <div class="my-2 border-t border-zinc-200 dark:border-zinc-800" aria-hidden="true"></div>
                    @endif
                    @php
                        $active = request()->routeIs(...(array) ($item['active'] ?? []));
                        $external = (bool) ($item['external'] ?? false);
                    @endphp
                    @if ($external)
                        <flux:sidebar.item :icon="$item['icon']" :href="$item['url']" target="_blank" rel="noopener">{{ $item['label_text'] }}</flux:sidebar.item>
                    @else
                        <flux:sidebar.item :icon="$item['icon']" :href="$item['url']" :current="$active">{{ $item['label_text'] }}</flux:sidebar.item>
                    @endif
                @endforeach
            </flux:sidebar.nav>

            <flux:spacer />

            @if ($user)
                <flux:dropdown position="top" align="start" class="hidden lg:block">
                    <flux:sidebar.profile :name="$user->name" :initials="$initials" icon:trailing="chevron-up-down" />
                    <flux:menu class="min-w-64">
                        <div class="flex items-center gap-3 px-3 py-2">
                            <flux:avatar :name="$user->name" :initials="$initials" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-zinc-950 dark:text-white">{{ $user->name }}</p>
                                <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</p>
                            </div>
                        </div>
                        <flux:menu.separator />
                        <flux:menu.item :href="$publicUrl" icon="globe-alt" target="_blank" rel="noopener">{{ __('public-site::public-site.admin.open_website') }}</flux:menu.item>
                        <flux:menu.item as="button" type="button" icon="lock-closed" x-on:click="$flux.modal('admin-account').show()">{{ __('public-site::public-site.admin.change_password') }}</flux:menu.item>
                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <flux:menu.separator />
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer">{{ __('public-site::public-site.menu.logout') }}</flux:menu.item>
                            </form>
                        @endif
                    </flux:menu>
                </flux:dropdown>
            @endif
        </flux:sidebar>

        <flux:header class="border-b border-zinc-200 bg-white lg:hidden dark:border-zinc-800 dark:bg-zinc-900">
            <flux:sidebar.toggle icon="bars-2" inset="left" />
            <flux:spacer />
            @if ($user)
                <flux:dropdown position="bottom" align="end">
                    <flux:profile :initials="$initials" icon-trailing="chevron-down" />
                    <flux:menu class="min-w-64">
                        <div class="px-3 py-2">
                            <p class="truncate text-sm font-semibold text-zinc-950 dark:text-white">{{ $user->name }}</p>
                            <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</p>
                        </div>
                        <flux:menu.separator />
                        <flux:menu.item :href="$publicUrl" icon="globe-alt" target="_blank" rel="noopener">{{ __('public-site::public-site.admin.open_website') }}</flux:menu.item>
                        <flux:menu.item as="button" type="button" icon="lock-closed" x-on:click="$flux.modal('admin-account').show()">{{ __('public-site::public-site.admin.change_password') }}</flux:menu.item>
                        @if (\Illuminate\Support\Facades\Route::has('logout'))
                            <flux:menu.separator />
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full cursor-pointer">{{ __('public-site::public-site.menu.logout') }}</flux:menu.item>
                            </form>
                        @endif
                    </flux:menu>
                </flux:dropdown>
            @endif
        </flux:header>

        <flux:main>{{ $slot }}</flux:main>

        @if ($user)
            <flux:modal name="admin-account" variant="flyout" position="right" class="w-full sm:w-[30rem]">
                <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800">
                    <div class="flex items-start gap-3">
                        <span class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-accent/10 text-accent"><flux:icon name="lock-closed" class="size-5" /></span>
                        <div>
                            <h2 class="text-base font-semibold text-zinc-950 dark:text-white">{{ __('public-site::public-site.admin.change_password') }}</h2>
                            <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400">{{ __('public-site::public-site.password.description') }}</p>
                        </div>
                    </div>
                </div>
                <div class="p-6"><livewire:public-site.account.change-password :embedded="true" /></div>
            </flux:modal>
        @endif

        @persist('public-site-admin-toast')
            <flux:toast.group position="bottom end"><flux:toast /></flux:toast.group>
        @endpersist
        @fluxScripts
    </body>
</html>
