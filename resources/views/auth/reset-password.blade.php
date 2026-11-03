<x-public-site::auth-layout :title="__('public-site::public-site.auth.reset_title')">
    <div class="space-y-7">
        <div>
            <div class="flex size-11 items-center justify-center rounded-lg bg-pink-50 text-pink-800 ring-1 ring-pink-100 dark:bg-pink-950/40 dark:text-pink-200 dark:ring-pink-900">
                <flux:icon name="lock-closed" class="size-5" />
            </div>
            <flux:heading size="xl" class="mt-5">{{ __('public-site::public-site.auth.reset_title') }}</flux:heading>
            <flux:subheading class="mt-2 leading-6">{{ __('public-site::public-site.auth.reset_description') }}</flux:subheading>
        </div>

        @if ($errors->any())
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800 dark:border-red-900 dark:bg-red-950/35 dark:text-red-200" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5" x-data="{ submitting: false }" x-on:submit="submitting = true">
            @csrf
            <input type="hidden" name="token" value="{{ request()->route('token') }}">

            <flux:input name="email" :label="__('public-site::public-site.auth.email')" :value="is_string(request('email')) ? request('email') : ''" type="email" autocomplete="email" required />
            <flux:input name="password" :label="__('public-site::public-site.auth.new_password')" type="password" autocomplete="new-password" required viewable />
            <flux:input name="password_confirmation" :label="__('public-site::public-site.auth.confirm_password')" type="password" autocomplete="new-password" required viewable />

            <flux:button variant="primary" type="submit" class="w-full" x-bind:disabled="submitting">
                <span x-show="! submitting">{{ __('public-site::public-site.auth.save_password') }}</span>
                <span x-show="submitting" x-cloak>{{ __('public-site::public-site.auth.saving') }}</span>
            </flux:button>
        </form>
    </div>
</x-public-site::auth-layout>
