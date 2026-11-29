@php $variant = $variant === 'list' ? 'list' : 'grid'; @endphp
@once
<style>
.pie-features-head{max-width:720px;margin-bottom:36px}
.pie-features-grid{display:grid;gap:24px;grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr))}
.pie-features-grid .pie-card .pie-media{border-radius:0;aspect-ratio:4/3}
.pie-features-grid .pie-card-body{padding:20px}
.pie-features-list{display:grid;gap:28px;max-width:820px}
.pie-features-list .pie-feature{display:grid;gap:18px;grid-template-columns:1fr}
@media (min-width:640px){.pie-features-list .pie-feature.has-image{grid-template-columns:160px 1fr}}
.pie-features-list .pie-media{aspect-ratio:4/3}
.pie-feature p{margin:0}
.pie-feature a{display:inline-block;margin-top:10px;color:var(--pie-primary);font-weight:600;text-decoration:none}
</style>
@endonce
<div class="pie-wrap">
    @if (! empty($props['heading']) || ! empty($props['text']) || ! empty($props['eyebrow']))
        <div class="pie-features-head">
            @if (! empty($props['eyebrow']))<p class="pie-eyebrow">{{ $props['eyebrow'] }}</p>@endif
            @if (! empty($props['heading']))<h2>{{ $props['heading'] }}</h2>@endif
            @if (! empty($props['text']))<p class="pie-muted">{{ $props['text'] }}</p>@endif
        </div>
    @endif
    <div class="pie-features-{{ $variant }}">
        @foreach ($items as $item)
            @php $hasImage = \Piehost\SiteRuntime\Safe::image($item['image'] ?? null) !== null; @endphp
            <article class="pie-feature {{ $variant === 'grid' ? 'pie-card' : '' }} {{ $hasImage ? 'has-image' : '' }}">
                @if ($hasImage)<div class="pie-media">@include('pie::partials.image', ['image' => $item['image'], 'sizes' => '(min-width: 860px) 33vw, 100vw'])</div>@endif
                <div class="pie-card-body">
                    <h3>{{ $item['title'] ?? '' }}</h3>
                    @if (! empty($item['text']))<p class="pie-muted">{{ $item['text'] }}</p>@endif
                    @include('pie::partials.link', ['link' => $item['link'] ?? null, 'class' => 'pie-feature-link'])
                </div>
            </article>
        @endforeach
    </div>
</div>
