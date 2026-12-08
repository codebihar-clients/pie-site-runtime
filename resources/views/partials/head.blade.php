@php $center = $center ?? false; $heading = $props['heading'] ?? null; @endphp
@if (! empty($props['eyebrow']) || ! empty($heading) || ! empty($props['text']))
    <div class="pie-head {{ $center ? 'pie-head-center' : '' }}">
        @if (! empty($props['eyebrow']))<p class="pie-eyebrow"@pieField('props.eyebrow')>{{ $props['eyebrow'] }}</p>@endif
        @if (! empty($heading))<h2 @pieField('props.heading')>{{ $heading }}</h2>@endif
        @if (! empty($props['text']))<p class="pie-lead"@pieField('props.text')>{{ $props['text'] }}</p>@endif
    </div>
@endif
