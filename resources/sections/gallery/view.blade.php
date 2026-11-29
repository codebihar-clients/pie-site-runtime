@php $variant = $variant === 'wide' ? 'wide' : 'grid'; @endphp
@once
<style>
.pie-gallery-head{max-width:720px;margin-bottom:28px}
.pie-gallery-grid{display:grid;gap:16px;grid-template-columns:repeat(2,1fr)}
@media (min-width:860px){.pie-gallery-grid{grid-template-columns:repeat(3,1fr)}}
.pie-gallery-wide{display:grid;gap:20px;grid-template-columns:1fr}
@media (min-width:860px){.pie-gallery-wide{grid-template-columns:repeat(2,1fr)}}
.pie-gallery-grid .pie-media{aspect-ratio:1}
.pie-gallery-wide .pie-media{aspect-ratio:3/2}
.pie-gallery figure{margin:0}
.pie-gallery figcaption{margin-top:8px;font-size:15px;opacity:.75}
</style>
@endonce
<div class="pie-wrap">
    @if (! empty($props['heading']) || ! empty($props['text']))
        <div class="pie-gallery-head">
            @if (! empty($props['heading']))<h2>{{ $props['heading'] }}</h2>@endif
            @if (! empty($props['text']))<p class="pie-muted">{{ $props['text'] }}</p>@endif
        </div>
    @endif
    <div class="pie-gallery-{{ $variant }}">
        @foreach ($items as $item)
            @if (\Piehost\SiteRuntime\Safe::image($item['image'] ?? null))
                <figure>
                    <div class="pie-media">@include('pie::partials.image', ['image' => $item['image'], 'sizes' => $variant === 'wide' ? '(min-width: 860px) 50vw, 100vw' : '(min-width: 860px) 33vw, 50vw'])</div>
                    @if (! empty($item['caption']))<figcaption>{{ $item['caption'] }}</figcaption>@endif
                </figure>
            @endif
        @endforeach
    </div>
</div>
