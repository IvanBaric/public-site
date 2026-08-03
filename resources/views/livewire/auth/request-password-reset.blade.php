<flux:modal name="public-password-reset" variant="floating" class="w-full max-w-md p-0!" dismissible>
    <div class="border-b border-zinc-200 px-6 py-5 dark:border-zinc-800">
        <div class="flex items-start gap-3">
            <div class="flex size-10 shrink-0 items-center justify-center rounded-lg bg-pink-50 text-pink-800 ring-1 ring-pink-100 dark:bg-pink-950/40 dark:text-pink-200 dark:ring-pink-900">
                <flux:icon name="key" class="size-5" />
            </div>
            <div class="min-w-0">
                <flux:heading size="lg">{{ __('public-site::public-site.auth.forgot_title') }}</flux:heading>
                <flux:subheading class="mt-1">{{ __('public-site::public-site.auth.forgot_description') }}</flux:subheading>
            </div>
        </div>
    </div>

    @if ($sent)
        <div class="space-y-5 px-6 py-6">
            <div class="rounded-lg border border-emerald-200 bg-emerald-50 px-5 py-5 text-center dark:border-emerald-900 dark:bg-emerald-950/35">
                <div class="mx-auto flex size-11 items-center justify-center rounded-full bg-white text-emerald-700 shadow-sm ring-1 ring-emerald-200 dark:bg-zinc-900 dark:text-emerald-300 dark:ring-emerald-900">
                    <flux:icon name="envelope" class="size-5" />
                </div>
                <p class="mt-4 font-semibold text-emerald-950 dark:text-emerald-100">{{ __('public-site::public-site.auth.check_email') }}</p>
                <p class="mt-2 text-sm leading-6 text-emerald-800 dark:text-emerald-200">{{ __('public-site::public-site.auth.reset_link_generic') }}</p>
            </div>
            <div class="flex justify-end border-t border-zinc-200 pt-5 dark:border-zinc-800">
                <flux:modal.close>
                    <flux:button type="button" variant="primary" wire:click="resetForm">{{ __('public-site::public-site.common.ok') }}</flux:button>
                </flux:modal.close>
            </div>
        </div>
    @else
        <form wire:submit="sendResetLink" class="space-y-5 px-6 py-6">
            <flux:input wire:model="email" :label="__('public-site::public-site.auth.email')" type="email" autocomplete="email" placeholder="email@example.com" wire:loading.attr="disabled" wire:target="sendResetLink" autofocus />

            <p class="text-sm leading-6 text-zinc-500 dark:text-zinc-400">{{ __('public-site::public-site.auth.reset_privacy_note') }}</p>

            <div class="flex items-center justify-end gap-3 border-t border-zinc-200 pt-5 dark:border-zinc-800">
                <flux:button type="button" variant="ghost" x-on:click="$dispatch('modal-close', { name: 'public-password-reset' }); $nextTick(() => $dispatch('modal-show', { name: 'public-login' }))">
                    {{ __('public-site::public-site.auth.back_to_login') }}
                </flux:button>
                <flux:button variant="primary" type="submit" wire:loading.attr="disabled" wire:target="sendResetLink">
                    <span wire:loading.remove wire:target="sendResetLink">{{ __('public-site::public-site.auth.send_reset_link') }}</span>
                    <span wire:loading wire:target="sendResetLink">{{ __('public-site::public-site.auth.sending') }}</span>
                </flux:button>
            </div>
        </form>
    @endif
</flux:modal>
