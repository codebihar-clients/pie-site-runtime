@php $variant = $variant === 'card' ? 'card' : 'band'; @endphp
@once
<style>
.pie-cta:has(.pie-cta-band){background:var(--pie-primary);color:var(--pie-on-primary)}
.pie-cta-band .pie-btn{background:var(--pie-on-primary);color:var(--pie-primary);border-color:var(--pie-on-primary)}
.pie-cta-inner{text-align:center;max-width:720px;margin:0 auto}
.pie-cta-inner .pie-actions{justify-content:center}
.pie-cta-card .pie-cta-box{background:var(--pie-surface);border-radius:var(--pie-radius);padding:clamp(28px,6vw,56px);border:1px solid rgba(0,0,0,.08)}
</style>
@endonce
<div class="pie-wrap pie-cta-{{ $variant }}">
    <div class="{{ $variant === 'card' ? 'pie-cta-box' : '' }}">
        <div class="pie-cta-inner">
            <h2>{{ $props['heading'] ?? '' }}</h2>
            @if (! empty($props['text']))<p style="opacity:.85">{{ $props['text'] }}</p>@endif
            <div class="pie-actions">@include('pie::partials.link', ['link' => $props['link'] ?? null])</div>
        </div>
    </div>
</div>
