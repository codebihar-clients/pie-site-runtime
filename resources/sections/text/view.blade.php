@php
    $variant = in_array($variant, ['left', 'center', 'image', 'image-left'], true) ? $variant : 'left';
    $withImage = in_array($variant, ['image', 'image-left'], true);
@endphp
@once
<style>
.pie-text-body{font-size:18px;line-height:1.75}
.pie-text-body p{color:color-mix(in srgb,var(--t-fg) 82%,var(--t-bg))}
.pie-text-left .pie-text-inner,.pie-text-center .pie-text-inner{max-width:760px}
.pie-text-center .pie-text-inner{margin:0 auto;text-align:center}
.pie-text-center .pie-eyebrow,.pie-text-center .pie-actions{justify-content:center}
.pie-text-split{display:grid;gap:clamp(36px,5vw,80px);align-items:center}
@media (min-width:900px){.pie-text-split{grid-template-columns:1fr 1fr}.pie-text-image-left .pie-text-split>.pie-media{order:-1}}
</style>
@endonce
<div class="pie-wrap pie-text-{{ $variant }}">
    <div class="{{ $withImage ? 'pie-text-split' : '' }}">
        <div class="pie-text-inner">
            @if (! empty($props['eyebrow']))<p class="pie-eyebrow"@pieField('props.eyebrow')>{{ $props['eyebrow'] }}</p>@endif
            @if (! empty($props['heading']))<h2 @pieField('props.heading')>{{ $props['heading'] }}</h2>@endif
            <div class="pie-text-body"@pieField('props.body')>
                @foreach (\Piehost\SiteRuntime\Safe::paragraphs($props['body'] ?? '') as $paragraph)
                    <p>{!! nl2br(e($paragraph)) !!}</p>
                @endforeach
            </div>
            @if (! empty($props['link']))<div class="pie-actions">@include('pie::partials.link', ['link' => $props['link'], 'field' => 'props.link'])</div>@endif
        </div>
        @if ($withImage)
            @include('pie::partials.media', ['image' => $props['image'] ?? null, 'field' => 'props.image', 'ratio' => '4/5', 'sizes' => '(min-width: 900px) 50vw, 100vw'])
        @endif
    </div>
</div>
