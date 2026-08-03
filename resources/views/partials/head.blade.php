@php
    $headView = config('public-site.auth.head_view');
    $viteAssets = array_values(array_filter((array) config('public-site.auth.vite_assets', []), 'is_string'));
@endphp

@if (is_string($headView) && $headView !== '' && $headView !== 'public-site::partials.head' && view()->exists($headView))
    @include($headView, ['documentTitle' => $documentTitle ?? null])
@elseif ($viteAssets !== [])
    @vite($viteAssets)
@endif

@fluxAppearance
