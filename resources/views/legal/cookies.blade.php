<x-public-site::legal-layout
    :title="__('public-site::public-site.legal.cookies.title')"
    :description="__('public-site::public-site.legal.cookies.description')"
>
    @foreach (['necessary', 'analytics', 'settings'] as $section)
        <section class="border-t border-zinc-200 pt-8 dark:border-zinc-800">
            <h2 class="text-xl font-semibold">{{ __("public-site::public-site.legal.cookies.{$section}_title") }}</h2>
            <p class="mt-4 text-base leading-7 text-zinc-600 dark:text-zinc-300">{{ __("public-site::public-site.legal.cookies.{$section}_body") }}</p>

            @if ($section === 'settings')
                <button type="button" data-corexis-cookie-settings class="mt-5 inline-flex min-h-11 cursor-pointer items-center justify-center rounded-lg bg-pink-700 px-5 text-sm font-semibold text-white transition hover:bg-pink-800 focus:outline-none focus:ring-2 focus:ring-pink-700 focus:ring-offset-2 dark:focus:ring-offset-zinc-950">
                    {{ __('public-site::public-site.legal.cookies.open_settings') }}
                </button>
            @endif
        </section>
    @endforeach
</x-public-site::legal-layout>
