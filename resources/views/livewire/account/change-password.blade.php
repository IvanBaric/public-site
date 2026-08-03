<form wire:submit="save" class="relative space-y-6 p-1 sm:p-2">
    <div>
        <h2 class="text-base font-semibold text-zinc-950 dark:text-white">
            {{ __('public-site::public-site.password.title') }}
        </h2>
        <p class="mt-1 text-sm leading-6 text-zinc-500 dark:text-zinc-400">
            {{ __('public-site::public-site.password.description') }}
        </p>
    </div>

    <flux:input
        wire:model="form.current_password"
        type="password"
        :label="__('public-site::public-site.password.current')"
        autocomplete="current-password"
        viewable
        required
    />

    <flux:input
        wire:model="form.password"
        type="password"
        :label="__('public-site::public-site.password.new')"
        autocomplete="new-password"
        viewable
        required
    />

    <flux:input
        wire:model="form.password_confirmation"
        type="password"
        :label="__('public-site::public-site.password.confirmation')"
        autocomplete="new-password"
        viewable
        required
    />

    <div class="flex justify-end border-t border-zinc-200 pt-5 dark:border-zinc-800">
        <flux:button type="submit" variant="primary" icon="check" wire:loading.attr="disabled" wire:target="save">
            {{ __('public-site::public-site.password.save') }}
        </flux:button>
    </div>
</form>
