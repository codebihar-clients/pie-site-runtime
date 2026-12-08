@php
    $variant = in_array($variant, ['simple', 'split', 'card'], true) ? $variant : 'simple';
    $map = \Piehost\SiteRuntime\Safe::href($props['map'] ?? null);
    $email = filter_var($props['email'] ?? '', FILTER_VALIDATE_EMAIL) ?: null;
    $phone = trim((string) ($props['phone'] ?? ''));
    $rows = array_filter([
        'Email' => $email ? ['props.email', '<a href="mailto:'.e($email).'">'.e($email).'</a>'] : null,
        'Phone' => $phone !== '' ? ['props.phone', '<a href="tel:'.e(preg_replace('/[^0-9+]/', '', $phone)).'">'.e($phone).'</a>'] : null,
        'Visit' => ! empty($props['address']) ? ['props.address', nl2br(e($props['address'])).($map ? '<br><a href="'.e($map).'" target="_blank" rel="noopener">Get directions</a>' : '')] : null,
        'Hours' => ! empty($props['hours']) ? ['props.hours', nl2br(e($props['hours']))] : null,
    ]);
@endphp
@once
<style>
.pie-contact-grid{display:grid;gap:clamp(32px,5vw,72px);align-items:start}
@media (min-width:900px){.pie-contact-grid{grid-template-columns:1fr 1fr}}
.pie-contact-list{display:grid;gap:0;margin:0}
.pie-contact-list>div{display:grid;gap:4px;padding:20px 0;border-top:1px solid var(--t-line)}
.pie-contact-list>div:last-child{border-bottom:1px solid var(--t-line)}
@media (min-width:560px){.pie-contact-list>div{grid-template-columns:120px 1fr}}
.pie-contact-list dt{font-size:13px;letter-spacing:.12em;text-transform:uppercase;color:var(--t-muted);padding-top:3px}
.pie-contact-list dd{margin:0;font-size:18px}
.pie-contact-list a{color:var(--t-accent);text-decoration:none;font-weight:500}
.pie-contact-list a:hover{text-decoration:underline}
.pie-contact-card{background:var(--t-card);border:1px solid var(--t-line);border-radius:calc(var(--pie-radius) * 1.4);padding:clamp(28px,5vw,56px)}
</style>
@endonce
<div class="pie-wrap">
    <div class="{{ $variant === 'card' ? 'pie-contact-card' : '' }}">
        <div class="pie-contact-grid">
            <div>
                @include('pie::partials.head', ['props' => $props + ['heading' => $props['heading'] ?? 'Get in touch']])
            </div>
            <div>
                @if ($variant === 'split')
                    @include('pie::partials.media', ['image' => $props['image'] ?? null, 'field' => 'props.image', 'ratio' => '4/3', 'sizes' => '(min-width: 900px) 50vw, 100vw'])
                    <div style="height:28px"></div>
                @endif
                @if ($rows)
                    <dl class="pie-contact-list">
                        @foreach ($rows as $label => [$field, $html])<div><dt>{{ $label }}</dt><dd @pieField($field)>{!! $html !!}</dd></div>@endforeach
                    </dl>
                @endif
            </div>
        </div>
    </div>
</div>
