@php
    $variant = in_array($variant, ['left', 'center', 'image'], true) ? $variant : 'left';
    $hasImage = $variant === 'image' && \Piehost\SiteRuntime\Safe::image($props['image'] ?? null) !== null;
@endphp
@once
<style>
.pie-text-body{max-width:720px;font-size:18px}
.pie-text-center{text-align:center}
.pie-text-center .pie-text-body{margin:0 auto}
.pie-text-center .pie-actions{justify-content:center}
.pie-text-split{display:grid;gap:40px;align-items:center}
@media (min-width:860px){.pie-text-split{grid-template-columns:1fr 1fr}}
.pie-text-split .pie-media{aspect-ratio:4/3}
</style>
@endonce
<div class="pie-wrap pie-text-{{ $variant }}">
    <div class="{{ $hasImage ? 'pie-text-split' : '' }}">
        <div class="pie-text-body">
            @if (! empty($props['eyebrow']))<p class="pie-eyebrow">{{ $props['eyebrow'] }}</p>@endif
            @if (! empty($props['heading']))<h2>{{ $props['heading'] }}</h2>@endif
            @foreach (\Piehost\SiteRuntime\Safe::paragraphs($props['body'] ?? '') as $paragraph)
                <p>{!! nl2br(e($paragraph)) !!}</p>
            @endforeach
            @if (! empty($props['link']))<div class="pie-actions">@include('pie::partials.link', ['link' => $props['link']])</div>@endif
        </div>
        @if ($hasImage)<div class="pie-media">@include('pie::partials.image', ['image' => $props['image'], 'sizes' => '(min-width: 860px) 50vw, 100vw'])</div>@endif
    </div>
</div>
