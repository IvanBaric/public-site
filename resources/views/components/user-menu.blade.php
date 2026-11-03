@props([
    'mobile' => false,
    'buttonClass' => null,
])

@php
    $user = auth()->user();
    $items = $user
        ? app(\IvanBaric\PublicSite\Support\PublicSiteMenuRegistry::class)->available()
        : [];
    $managementEvent = (string) config('public-site.management_event', 'pages-open-public-management');
@endphp

@if ($user && $items !== [])
    @if ($mobile)
        <div {{ $attributes->class('border-t border-zinc-200 pt-2 dark:border-zinc-800') }}>
            <details class="group/public-site-menu">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-3 rounded-lg px-3 py-3 text-sm font-semibold text-zinc-800 transition hover:bg-zinc-100 marker:hidden dark:text-zinc-100 dark:hover:bg-zinc-800">
                    <span class="flex min-w-0 items-center gap-2.5">
                        <flux:icon icon="user-circle" class="size-4 shrink-0" />
                        <span>{{ __('public-site::public-site.menu.administration') }}</span>
                    </span>
                    <flux:icon icon="chevron-down" class="size-4 transition group-open/public-site-menu:rotate-180" />
                </summary>

                <div class="mt-1 grid gap-1 pl-2">
                    @foreach ($items as $item)
                        @php
                            $eventName = $item->panel !== null ? $managementEvent : $item->event;
                            $eventPayload = $item->panel !== null ? ['panel' => $item->panel] : [];
                        @endphp

                        @if ($item->route !== null)
                            <a href="{{ route($item->route) }}" class="flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:text-zinc-200 dark:hover:bg-zinc-800">
                                <flux:icon :icon="$item->icon" class="size-4 shrink-0 text-zinc-400" />
                                <span class="truncate">{{ $item->translatedLabel() }}</span>
                            </a>
                        @else
                            <button
                                type="button"
                                x-data
                                data-admin-modal-open="{{ $item->panel !== null ? (string) config('pages.public_management.modal_name', 'public-management') : '' }}"
                                x-on:click="Livewire.dispatch({{ \Illuminate\Support\Js::from($eventName) }}, {{ \Illuminate\Support\Js::from($eventPayload) }})"
                                class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:text-zinc-200 dark:hover:bg-zinc-800"
                            >
                                <flux:icon :icon="$item->icon" class="size-4 shrink-0 text-zinc-400" />
                                <span class="truncate">{{ $item->translatedLabel() }}</span>
                            </button>
                        @endif
                    @endforeach

                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}" class="mt-1">
                            @csrf
                            <button type="submit" class="flex w-full cursor-pointer items-center gap-2.5 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-zinc-700 transition hover:bg-zinc-100 dark:text-zinc-200 dark:hover:bg-zinc-800">
                                <flux:icon icon="arrow-left-start-on-rectangle" class="size-4 shrink-0 text-zinc-400" />
                                <span>{{ __('public-site::public-site.menu.logout') }}</span>
                            </button>
                        </form>
                    @endif
                </div>
            </details>
        </div>
    @else
        <flux:dropdown position="bottom" align="end" {{ $attributes }}>
            <flux:button
                type="button"
                variant="ghost"
                size="sm"
                icon="user-circle"
                tooltip="{{ __('public-site::public-site.menu.user_menu') }}"
                aria-label="{{ __('public-site::public-site.menu.user_menu') }}"
                :class="$buttonClass"
            />

            <flux:menu class="min-w-64">
                <div class="px-3 py-2 text-sm">
                    <p class="truncate font-semibold text-zinc-950 dark:text-white">{{ $user->name }}</p>
                    <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $user->email }}</p>
                </div>

                <flux:menu.separator />

                @foreach ($items as $item)
                    @php
                        $eventName = $item->panel !== null ? $managementEvent : $item->event;
                        $eventPayload = $item->panel !== null ? ['panel' => $item->panel] : [];
                    @endphp

                    @if ($item->route !== null)
                        <flux:menu.item :href="route($item->route)" :icon="$item->icon">
                            {{ $item->translatedLabel() }}
                        </flux:menu.item>
                    @else
                        <flux:menu.item
                            as="button"
                            type="button"
                            :icon="$item->icon"
                            x-data
                            data-admin-modal-open="{{ $item->panel !== null ? (string) config('pages.public_management.modal_name', 'public-management') : '' }}"
                                x-on:click="Livewire.dispatch({{ \Illuminate\Support\Js::from($eventName) }}, {{ \Illuminate\Support\Js::from($eventPayload) }})"
                            class="w-full cursor-pointer"
                        >
                            {{ $item->translatedLabel() }}
                        </flux:menu.item>
                    @endif
                @endforeach

                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-left-start-on-rectangle" class="w-full cursor-pointer">
                            {{ __('public-site::public-site.menu.logout') }}
                        </flux:menu.item>
                    </form>
                @endif
            </flux:menu>
        </flux:dropdown>
    @endif
@endif
