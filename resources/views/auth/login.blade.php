<x-public-site::auth-layout :title="__('public-site::public-site.auth.login_title')">
    <div class="space-y-7">
        <div>
            <div class="flex size-11 items-center justify-center rounded-lg bg-pink-50 text-pink-800 ring-1 ring-pink-100 dark:bg-pink-950/40 dark:text-pink-200 dark:ring-pink-900">
                <flux:icon name="arrow-right-end-on-rectangle" class="size-5" />
            </div>
            <flux:heading size="xl" class="mt-5">{{ __('public-site::public-site.auth.login_title') }}</flux:heading>
            <flux:subheading class="mt-2 leading-6">{{ __('public-site::public-site.auth.login_description') }}</flux:subheading>
        </div>

        @if (session('status'))
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/35 dark:text-emerald-200" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('email') || $errors->has('password'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-900 dark:bg-red-950/35 dark:text-red-200" role="alert">
                {{ $errors->first('email') ?: $errors->first('password') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true">
            @csrf

            <flux:input name="email" :label="__('public-site::public-site.auth.email')" :value="is_string(old('email')) ? old('email') : ''" type="email" autocomplete="email" placeholder="email@example.com" required autofocus />

            <div class="relative">
                <flux:input name="password" :label="__('public-site::public-site.auth.password')" type="password" autocomplete="current-password" required viewable />
                <a href="{{ route('password.request') }}" class="absolute top-0 text-sm font-medium text-pink-700 transition hover:text-pink-900 dark:text-pink-300 dark:hover:text-pink-100 end-0">
                    {{ __('public-site::public-site.auth.forgot_link') }}
                </a>
            </div>

            <flux:checkbox name="remember" :label="__('public-site::public-site.auth.remember')" :checked="old('remember')" />

            <flux:button variant="primary" type="submit" class="w-full" x-bind:disabled="submitting">
                <span x-show="! submitting">{{ __('public-site::public-site.auth.sign_in') }}</span>
                <span x-show="submitting" x-cloak>{{ __('public-site::public-site.auth.signing_in') }}</span>
            </flux:button>
        </form>

        <p class="text-center text-xs leading-5 text-zinc-500 dark:text-zinc-400">
            {{ __('public-site::public-site.auth.legal_prefix') }}
            @if (Route::has('legal.terms'))
                <a href="{{ route('legal.terms') }}" class="font-medium underline underline-offset-4 hover:text-zinc-900 dark:hover:text-white">{{ __('public-site::public-site.legal.terms.title') }}</a>
            @endif
            @if (Route::has('legal.privacy'))
                {{ __('public-site::public-site.auth.and') }}
                <a href="{{ route('legal.privacy') }}" class="font-medium underline underline-offset-4 hover:text-zinc-900 dark:hover:text-white">{{ __('public-site::public-site.legal.privacy.title') }}</a>.
            @endif
        </p>
    </div>
</x-public-site::auth-layout>
