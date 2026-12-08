@php $img = \Piehost\SiteRuntime\Safe::image($image ?? null); @endphp
@if ($img)
    <img src="{{ $img['src'] }}" alt="{{ $img['alt'] }}"
        @if ($img['srcset']) srcset="{{ $img['srcset'] }}" sizes="{{ $sizes ?? '100vw' }}" @endif
        @if ($img['width']) width="{{ $img['width'] }}" @endif
        @if ($img['height']) height="{{ $img['height'] }}" @endif
        @if (! ($eager ?? false)) loading="lazy" @endif
        decoding="async"@pieField($field ?? '')>
@endif
