<x-public-site::admin-layout :title="__('public-site::public-site.admin.dashboard_title')">
    <x-admin-ui::page>
        <x-admin-ui::page-header
            :title="__('public-site::public-site.admin.dashboard_title')"
            :description="__('public-site::public-site.admin.dashboard_description')"
            icon="home"
        />

        <x-admin-ui::stat-grid aria-label="{{ __('public-site::public-site.admin.content_overview') }}">
            @foreach ($metrics as $metric)
                <x-admin-ui::stat-card
                    :label="$metric['label']"
                    :value="$metric['value'] ?? '—'"
                    :accent="$loop->first ? 'bg-zinc-900 dark:bg-white' : 'bg-accent'"
                >
                    <x-slot:icon>
                        <flux:icon :name="$metric['icon']" variant="micro" class="size-4" />
                    </x-slot:icon>
                </x-admin-ui::stat-card>
            @endforeach
        </x-admin-ui::stat-grid>

        <x-admin-ui::panel class="admin-panel-strong-border">
            <div class="admin-panel-header bg-zinc-50 dark:bg-zinc-900/60">
                <div>
                    <h2 class="admin-panel-title">{{ __('public-site::public-site.admin.manage_content') }}</h2>
                    <p class="admin-panel-description">{{ __('public-site::public-site.admin.manage_content_description') }}</p>
                </div>
            </div>

            <div class="divide-y divide-zinc-200 dark:divide-zinc-800">
                @foreach ($modules as $module)
                    <a href="{{ $module['url'] }}" class="group flex min-h-20 items-center gap-4 px-5 py-4 transition hover:bg-zinc-50/80 dark:hover:bg-white/[0.03]">
                        <span class="grid size-10 shrink-0 place-items-center rounded-md bg-accent/10 text-accent ring-1 ring-accent/15">
                            <flux:icon :name="$module['icon']" class="size-5" />
                        </span>
                        <span class="min-w-0 flex-1">
                            <span class="block text-[15px] font-semibold text-zinc-950 dark:text-white">{{ $module['label_text'] }}</span>
                            <span class="mt-1 block text-[13px] text-zinc-500 dark:text-zinc-400">{{ $module['description_text'] }}</span>
                        </span>
                        <flux:icon name="chevron-right" class="size-4 shrink-0 text-zinc-400 transition group-hover:translate-x-0.5 group-hover:text-accent" />
                    </a>
                @endforeach
            </div>
        </x-admin-ui::panel>
    </x-admin-ui::page>
</x-public-site::admin-layout>
