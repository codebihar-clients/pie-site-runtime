@php
    $hasImage = $variant === 'split' && \Piehost\SiteRuntime\Safe::image($props['image'] ?? null) !== null;
    $map = \Piehost\SiteRuntime\Safe::href($props['map'] ?? null);
    $email = filter_var($props['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: null;
    $phone = trim((string) ($props['phone'] ?? ''));
@endphp
@once
<style>
.pie-contact-grid{display:grid;gap:40px;align-items:start}
@media (min-width:860px){.pie-contact-grid.has-image{grid-template-columns:1fr 1fr}}
.pie-contact-grid .pie-media{aspect-ratio:4/3}
.pie-contact-list{display:grid;gap:18px;margin-top:24px}
.pie-contact-list dt{font-size:13px;text-transform:uppercase;letter-spacing:.12em;opacity:.65}
.pie-contact-list dd{margin:4px 0 0;white-space:pre-line}
.pie-contact-list a{color:var(--pie-primary);font-weight:600;text-decoration:none}
</style>
@endonce
<div class="pie-wrap">
    <div class="pie-contact-grid {{ $hasImage ? 'has-image' : '' }}">
        <div>
            <h2>{{ $props['heading'] ?? 'Contact' }}</h2>
            @if (! empty($props['text']))<p class="pie-muted">{{ $props['text'] }}</p>@endif
            <dl class="pie-contact-list">
                @if ($email)<div><dt>Email</dt><dd><a href="mailto:{{ $email }}">{{ $email }}</a></dd></div>@endif
                @if ($phone !== '')<div><dt>Phone</dt><dd><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></dd></div>@endif
                @if (! empty($props['address']))<div><dt>Address</dt><dd>{{ $props['address'] }}@if ($map)<br><a href="{{ $map }}" target="_blank" rel="noopener">Open in maps</a>@endif</dd></div>@endif
                @if (! empty($props['hours']))<div><dt>Opening hours</dt><dd>{{ $props['hours'] }}</dd></div>@endif
            </dl>
        </div>
        @if ($hasImage)<div class="pie-media">@include('pie::partials.image', ['image' => $props['image'], 'sizes' => '(min-width: 860px) 50vw, 100vw'])</div>@endif
    </div>
</div>
