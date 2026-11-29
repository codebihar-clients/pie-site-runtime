@if (! empty($props['eyebrow']))<p class="pie-eyebrow">{{ $props['eyebrow'] }}</p>@endif
<h1>{{ $props['heading'] ?? '' }}</h1>
@if (! empty($props['text']))<p class="pie-hero-lead">{{ $props['text'] }}</p>@endif
@if (! empty($props['primary']) || ! empty($props['secondary']))
    <div class="pie-actions">
        @include('pie::partials.link', ['link' => $props['primary'] ?? null])
        @include('pie::partials.link', ['link' => $props['secondary'] ?? null, 'class' => 'pie-btn pie-btn-ghost'])
    </div>
@endif
@if (! empty($props['note']))<p class="pie-hero-note">{{ $props['note'] }}</p>@endif
