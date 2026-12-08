@php $variant = in_array($variant, ['band', 'split', 'card'], true) ? $variant : 'band'; @endphp
@once
<style>
.pie-cta-band{text-align:center;max-width:820px;margin:0 auto}
.pie-cta-band .pie-actions{justify-content:center}
.pie-cta-band h2{font-size:clamp(34px,5vw,60px)}
.pie-cta-split{display:grid;gap:28px;align-items:end}
@media (min-width:860px){.pie-cta-split{grid-template-columns:1.4fr auto}.pie-cta-split .pie-actions{margin-top:0}}
.pie-cta-card{background:var(--t-card);border:1px solid var(--t-line);border-radius:calc(var(--pie-radius) * 1.4);padding:clamp(32px,6vw,72px);display:grid;gap:28px;align-items:center}
@media (min-width:860px){.pie-cta-card{grid-template-columns:1.4fr auto}.pie-cta-card .pie-actions{margin-top:0}}
.pie-cta p{color:var(--t-muted);font-size:clamp(17px,1.5vw,20px);margin:0;max-width:56ch}
.pie-cta-band p{margin:0 auto}
.pie-cta h2{margin-bottom:.3em}
</style>
@endonce
<div class="pie-wrap">
    <div class="pie-cta-{{ $variant }}">
        <div>
            <h2 @pieField('props.heading')>{{ $props['heading'] ?? '' }}</h2>
            @if (! empty($props['text']))<p @pieField('props.text')>{{ $props['text'] }}</p>@endif
        </div>
        <div class="pie-actions">
            @include('pie::partials.link', ['link' => $props['link'] ?? null, 'field' => 'props.link'])
            @include('pie::partials.link', ['link' => $props['secondary'] ?? null, 'class' => 'pie-btn pie-btn-ghost', 'field' => 'props.secondary'])
        </div>
    </div>
</div>
