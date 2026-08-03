<flux:modal name="public-login" variant="floating" class="w-full max-w-md p-0!" dismissible :show="$errors->has('email') || $errors->has('password')">
    <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800">
        <div class="flex items-start gap-3">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-pink-50 text-pink-800 ring-1 ring-pink-100 dark:bg-pink-950/40 dark:text-pink-200 dark:ring-pink-900">
                <flux:icon name="arrow-right-end-on-rectangle" class="size-5" />
            </div>
            <div class="min-w-0">
                <flux:heading size="lg">{{ __('public-site::public-site.auth.login_title') }}</flux:heading>
                <flux:subheading class="mt-1">{{ __('public-site::public-site.auth.login_description') }}</flux:subheading>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('login.store') }}" class="relative space-y-5 px-6 py-6" x-data="{ submitting: false }" x-on:submit="submitting = true">
        @csrf

        @if ($errors->has('email') || $errors->has('password'))
            <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800" role="alert">
                {{ $errors->first('email') ?: $errors->first('password') }}
            </div>
        @endif

        <flux:input name="email" :label="__('public-site::public-site.auth.email')" :value="old('email')" type="email" autocomplete="email" placeholder="email@example.com" required />

        <div class="relative">
            <flux:input name="password" :label="__('public-site::public-site.auth.password')" type="password" autocomplete="current-password" required viewable />
            <button type="button" class="absolute top-0 cursor-pointer text-sm font-medium text-pink-700 transition hover:text-pink-900 end-0" x-on:click="$dispatch('modal-close', { name: 'public-login' }); $nextTick(() => $dispatch('modal-show', { name: 'public-password-reset' }))">
                {{ __('public-site::public-site.auth.forgot_link') }}
            </button>
        </div>

        <flux:checkbox name="remember" :label="__('public-site::public-site.auth.remember')" :checked="old('remember')" />

        <div class="flex items-center justify-end gap-3 border-t border-zinc-200 pt-5 dark:border-zinc-800">
            <flux:modal.close>
                <flux:button type="button" variant="ghost">{{ __('public-site::public-site.common.cancel') }}</flux:button>
            </flux:modal.close>
            <flux:button variant="primary" type="submit" x-bind:disabled="submitting">
                <span x-show="! submitting">{{ __('public-site::public-site.auth.sign_in') }}</span>
                <span x-show="submitting" x-cloak>{{ __('public-site::public-site.auth.signing_in') }}</span>
            </flux:button>
        </div>
    </form>
</flux:modal>
