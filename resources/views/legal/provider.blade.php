@php
    $provider = collect((array) config('public-site.legal.provider', []))
        ->filter(static fn (mixed $value): bool => is_string($value) && trim($value) !== '');
@endphp

<x-public-site::legal-layout
    :title="__('public-site::public-site.legal.provider.title')"
    :description="__('public-site::public-site.legal.provider.description')"
>
    @if ($provider->isEmpty() && app()->environment('local'))
        <div class="rounded-lg border border-amber-200 bg-amber-50 px-5 py-4 text-sm font-medium text-amber-900 dark:border-amber-900 dark:bg-amber-950/35 dark:text-amber-200">
            {{ __('public-site::public-site.legal.configuration_notice') }}
        </div>
    @endif

    <section class="border-t border-zinc-200 pt-8 dark:border-zinc-800">
        <dl class="divide-y divide-zinc-200 border-y border-zinc-200 text-base dark:divide-zinc-800 dark:border-zinc-800">
            @foreach ($provider as $key => $value)
                <div class="grid gap-1 py-4 sm:grid-cols-[15rem_1fr] sm:gap-6">
                    <dt class="font-medium text-zinc-950 dark:text-white">{{ __("public-site::public-site.legal.provider.{$key}") }}</dt>
                    <dd class="text-zinc-600 dark:text-zinc-300">{{ $value }}</dd>
                </div>
            @endforeach
        </dl>
    </section>
</x-public-site::legal-layout>
