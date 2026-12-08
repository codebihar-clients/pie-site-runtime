@if (! empty($props['eyebrow']))<p class="pie-eyebrow"@pieField('props.eyebrow')>{{ $props['eyebrow'] }}</p>@endif
<h1 @pieField('props.heading')>{{ $props['heading'] ?? '' }}</h1>
@if (! empty($props['text']))<p class="pie-hero-lead"@pieField('props.text')>{{ $props['text'] }}</p>@endif
@if (! empty($props['primary']) || ! empty($props['secondary']))
    <div class="pie-actions">
        @include('pie::partials.link', ['link' => $props['primary'] ?? null, 'field' => 'props.primary'])
        @include('pie::partials.link', ['link' => $props['secondary'] ?? null, 'class' => 'pie-btn pie-btn-ghost', 'field' => 'props.secondary'])
    </div>
@endif
@if (! empty($props['note']))<p class="pie-hero-note"@pieField('props.note')>{{ $props['note'] }}</p>@endif
