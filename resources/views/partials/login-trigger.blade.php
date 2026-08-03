@guest
    @php($mobile = (bool) ($mobile ?? false))

    <flux:modal.trigger name="public-login">
        @if ($mobile)
            <flux:button type="button" variant="ghost" icon="arrow-right-end-on-rectangle" class="w-full justify-start">
                {{ __('public-site::public-site.auth.sign_in') }}
            </flux:button>
        @else
            <flux:tooltip :content="__('public-site::public-site.auth.sign_in')" position="bottom">
                <flux:button type="button" variant="ghost" size="sm" icon="arrow-right-end-on-rectangle" :aria-label="__('public-site::public-site.auth.sign_in')" />
            </flux:tooltip>
        @endif
    </flux:modal.trigger>
@endguest
