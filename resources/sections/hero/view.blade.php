@php
    $variant = in_array($variant, ['split', 'cover', 'centered'], true) ? $variant : 'split';
    $hasImage = \Piehost\SiteRuntime\Safe::image($props['image'] ?? null) !== null;
@endphp
@once
<style>
.pie-hero-split .pie-hero-grid{display:grid;gap:40px;align-items:center}
@media (min-width:860px){.pie-hero-split .pie-hero-grid{grid-template-columns:1.1fr 1fr}}
.pie-hero-split .pie-media{aspect-ratio:4/3}
.pie-hero-centered{text-align:center}
.pie-hero-centered .pie-hero-copy{max-width:760px;margin:0 auto}
.pie-hero-centered .pie-actions{justify-content:center}
.pie-hero-centered .pie-media{margin-top:40px;aspect-ratio:16/9}
.pie-hero:has(.pie-hero-cover){padding:0}
.pie-hero-cover{position:relative}
.pie-hero-cover.has-bg{color:#fff}
.pie-hero-cover .pie-hero-bg{position:absolute;inset:0}
.pie-hero-cover .pie-hero-bg img{width:100%;height:100%;object-fit:cover}
.pie-hero-cover .pie-hero-bg::after{content:"";position:absolute;inset:0;background:linear-gradient(to top,rgba(0,0,0,.7),rgba(0,0,0,.25))}
.pie-hero-cover .pie-hero-inner{position:relative;min-height:min(80vh,720px);display:flex;align-items:flex-end;padding:96px 0 56px}
.pie-hero-cover .pie-hero-copy{max-width:760px}
.pie-hero-lead{font-size:clamp(18px,2.4vw,21px);opacity:.85}
</style>
@endonce
<div class="pie-hero-{{ $variant }} {{ $hasImage ? 'has-bg' : '' }}">
    @if ($variant === 'cover')
        @if ($hasImage)<div class="pie-hero-bg">@include('pie::partials.image', ['image' => $props['image'], 'eager' => true])</div>@endif
        <div class="pie-wrap pie-hero-inner">
            <div class="pie-hero-copy">@include('pie-sections::hero.copy')</div>
        </div>
    @else
        <div class="pie-wrap {{ $variant === 'split' && $hasImage ? 'pie-hero-grid' : '' }}">
            <div class="pie-hero-copy">@include('pie-sections::hero.copy')</div>
            @if ($hasImage)
                <div class="pie-media">@include('pie::partials.image', ['image' => $props['image'], 'eager' => true, 'sizes' => '(min-width: 860px) 50vw, 100vw'])</div>
            @endif
        </div>
    @endif
</div>
