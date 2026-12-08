@php
    $variant = in_array($variant, ['split', 'cover', 'centered', 'minimal'], true) ? $variant : 'split';
    $hasImage = \Piehost\SiteRuntime\Safe::image($props['image'] ?? null) !== null;
@endphp
@once
<style>
.pie-hero{padding-top:clamp(48px,7vw,96px)}
.pie-hero h1{max-width:16ch}
.pie-hero-lead{font-size:clamp(18px,1.8vw,22px);line-height:1.55;color:var(--t-muted);max-width:40ch;margin:0}
.pie-hero-note{margin:18px 0 0;font-size:14px;color:var(--t-muted)}
.pie-hero-split .pie-wrap{display:grid;gap:clamp(36px,5vw,72px);align-items:center}
@media (min-width:900px){.pie-hero-split .pie-wrap{grid-template-columns:1.05fr 1fr}}
.pie-hero-centered{text-align:center}
.pie-hero-centered h1,.pie-hero-centered .pie-hero-lead{margin-left:auto;margin-right:auto}
.pie-hero-centered .pie-eyebrow,.pie-hero-centered .pie-actions{justify-content:center}
.pie-hero-centered .pie-hero-visual{margin-top:clamp(40px,6vw,72px)}
.pie-hero-minimal h1{font-size:clamp(46px,9vw,124px);max-width:14ch;line-height:.98}
.pie-hero-minimal .pie-hero-lead{max-width:46ch}
.pie-hero:has(.pie-hero-cover){padding:0}
.pie-hero-cover{position:relative;min-height:min(88vh,820px);display:flex;align-items:flex-end;isolation:isolate}
.pie-hero-cover .pie-hero-bg{position:absolute;inset:0;z-index:-1}
.pie-hero-cover .pie-hero-bg img,.pie-hero-cover .pie-hero-bg .pie-art{width:100%;height:100%;object-fit:cover;border-radius:0}
.pie-hero-cover.has-bg{color:#fff}
.pie-hero-cover.has-bg .pie-hero-bg::after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,rgba(0,0,0,.15) 0%,rgba(0,0,0,.25) 45%,rgba(0,0,0,.72) 100%)}
.pie-hero-cover.has-bg .pie-hero-lead,.pie-hero-cover.has-bg .pie-hero-note{color:rgba(255,255,255,.85)}
.pie-hero-cover.has-bg .pie-btn-ghost{color:#fff;border-color:rgba(255,255,255,.5)}
.pie-hero-cover.has-bg .pie-eyebrow{color:#fff}
.pie-hero-cover .pie-wrap{padding:clamp(120px,16vw,200px) 0 clamp(48px,7vw,88px)}
</style>
@endonce
<div class="pie-hero-{{ $variant }} {{ $hasImage ? 'has-bg' : '' }}">
    @if ($variant === 'cover')
        <div class="pie-hero-bg"@pieField('props.image')>
            @if ($hasImage)@include('pie::partials.image', ['image' => $props['image'], 'eager' => true, 'field' => ''])@else<div class="pie-art"></div>@endif
        </div>
        <div class="pie-wrap"><div style="max-width:780px">@include('pie-sections::hero.copy')</div></div>
    @elseif ($variant === 'minimal')
        <div class="pie-wrap">@include('pie-sections::hero.copy')</div>
    @else
        <div class="pie-wrap">
            <div>@include('pie-sections::hero.copy')</div>
            <div class="pie-hero-visual">
                @include('pie::partials.media', ['image' => $props['image'] ?? null, 'ratio' => $variant === 'centered' ? '16/8' : '4/5', 'field' => 'props.image', 'eager' => true, 'sizes' => $variant === 'centered' ? '100vw' : '(min-width: 900px) 50vw, 100vw'])
            </div>
        </div>
    @endif
</div>
