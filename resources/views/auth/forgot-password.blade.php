<x-public-site::auth-layout :title="__('public-site::public-site.auth.forgot_title')">
    <div class="space-y-7">
        <div>
            <div class="flex size-11 items-center justify-center rounded-lg bg-pink-50 text-pink-800 ring-1 ring-pink-100 dark:bg-pink-950/40 dark:text-pink-200 dark:ring-pink-900">
                <flux:icon name="key" class="size-5" />
            </div>
            <flux:heading size="xl" class="mt-5">{{ __('public-site::public-site.auth.forgot_title') }}</flux:heading>
            <flux:subheading class="mt-2 leading-6">{{ __('public-site::public-site.auth.forgot_description') }}</flux:subheading>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium leading-6 text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/35 dark:text-emerald-200" role="status">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true">
            @csrf
            <flux:input name="email" :label="__('public-site::public-site.auth.email')" :value="is_string(old('email')) ? old('email') : ''" type="email" autocomplete="email" placeholder="email@example.com" required autofocus />

            <flux:button variant="primary" type="submit" class="w-full" x-bind:disabled="submitting">
                <span x-show="! submitting">{{ __('public-site::public-site.auth.send_reset_link') }}</span>
                <span x-show="submitting" x-cloak>{{ __('public-site::public-site.auth.sending') }}</span>
            </flux:button>
        </form>

        <a href="{{ route('login') }}" class="flex items-center justify-center gap-2 text-sm font-medium text-zinc-600 transition hover:text-zinc-950 dark:text-zinc-300 dark:hover:text-white">
            <flux:icon name="arrow-left" class="size-4" />
            {{ __('public-site::public-site.auth.back_to_login') }}
        </a>
    </div>
</x-public-site::auth-layout>
