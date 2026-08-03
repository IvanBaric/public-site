<x-public-site::legal-layout
    :title="__('public-site::public-site.legal.terms.title')"
    :description="__('public-site::public-site.legal.terms.description')"
>
    @foreach ((array) __('public-site::public-site.legal.terms.sections') as $section)
        <section class="border-t border-zinc-200 pt-8 dark:border-zinc-800">
            <h2 class="text-xl font-semibold">{{ $section['title'] }}</h2>
            <div class="mt-4 space-y-4 text-base leading-7 text-zinc-600 dark:text-zinc-300">
                @foreach ($section['body'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>
        </section>
    @endforeach
</x-public-site::legal-layout>
