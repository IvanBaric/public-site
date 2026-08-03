<x-public-site::legal-layout
    :title="__('public-site::public-site.legal.privacy.title')"
    :description="__('public-site::public-site.legal.privacy.description')"
>
    @foreach ((array) __('public-site::public-site.legal.privacy.sections') as $section)
        <section class="border-t border-zinc-200 pt-8 dark:border-zinc-800">
            <h2 class="text-xl font-semibold">{{ $section['title'] }}</h2>
            <div class="mt-4 space-y-4 text-base leading-7 text-zinc-600 dark:text-zinc-300">
                @foreach ($section['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>
    @endforeach

    @if (filled(config('public-site.legal.provider.privacy_email')))
        <section class="border-t border-zinc-200 pt-8 dark:border-zinc-800">
            <h2 class="text-xl font-semibold">{{ __('public-site::public-site.legal.provider.privacy_email') }}</h2>
            <p class="mt-4 text-base leading-7 text-zinc-600 dark:text-zinc-300">
                {{ __('public-site::public-site.legal.privacy.contact', ['email' => config('public-site.legal.provider.privacy_email')]) }}
            </p>
        </section>
    @endif
</x-public-site::legal-layout>
