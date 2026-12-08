@php $l = \Piehost\SiteRuntime\Safe::link($link ?? null); @endphp
@if ($l)<a class="{{ $class ?? 'pie-btn' }}" href="{{ $l['href'] }}" @if ($l['external']) target="_blank" rel="noopener" @endif @pieField($field ?? '')>{{ $l['label'] }}</a>@endif
