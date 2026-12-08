{{-- A photo when there is one, otherwise brand-colour artwork, so layouts never show an empty box. --}}
<div class="{{ $class ?? 'pie-media' }}" style="aspect-ratio:{{ $ratio ?? '4/3' }}"@pieField($field ?? '')>
    @if (\Piehost\SiteRuntime\Safe::image($image ?? null))
        @include('pie::partials.image', ['image' => $image, 'sizes' => $sizes ?? '100vw', 'eager' => $eager ?? false, 'field' => ''])
    @else
        <div class="pie-art" style="width:100%;height:100%"></div>
    @endif
</div>
