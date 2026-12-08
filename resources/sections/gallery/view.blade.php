@php
    $variant = in_array($variant, ['grid', 'mosaic', 'wide'], true) ? $variant : 'grid';
    $photos = array_filter($items, fn ($i) => \Piehost\SiteRuntime\Safe::image($i['image'] ?? null));
@endphp
@once
<style>
.pie-gallery figure{margin:0}
.pie-gallery figcaption{margin-top:10px;font-size:14px;color:var(--t-muted)}
.pie-gallery-grid,.pie-gallery-mosaic,.pie-gallery-wide{display:grid;gap:clamp(10px,1.6vw,18px)}
.pie-gallery-grid{grid-template-columns:repeat(2,1fr)}
@media (min-width:860px){.pie-gallery-grid{grid-template-columns:repeat(3,1fr)}}
.pie-gallery-grid .pie-media{aspect-ratio:1}
.pie-gallery-wide{grid-template-columns:1fr}
@media (min-width:860px){.pie-gallery-wide{grid-template-columns:repeat(2,1fr)}}
.pie-gallery-wide .pie-media{aspect-ratio:3/2}
.pie-gallery-mosaic{grid-template-columns:repeat(2,1fr)}
.pie-gallery-mosaic .pie-media{aspect-ratio:1}
@media (min-width:860px){.pie-gallery-mosaic{grid-template-columns:repeat(4,1fr)}.pie-gallery-mosaic figure:first-child{grid-column:span 2;grid-row:span 2}.pie-gallery-mosaic figure:first-child .pie-media{aspect-ratio:auto;height:100%}}
.pie-gallery-empty{display:grid;gap:clamp(10px,1.6vw,18px);grid-template-columns:repeat(3,1fr)}
.pie-gallery-empty .pie-art{aspect-ratio:1}
</style>
@endonce
<div class="pie-wrap">
    @include('pie::partials.head', ['props' => $props])
    @if ($photos)
        <div class="pie-gallery-{{ $variant }}">
            @foreach ($photos as $i => $item)
                <figure>
                    <div class="pie-media"@pieField("items.$i.image")>@include('pie::partials.image', ['image' => $item['image'], 'field' => '', 'sizes' => '(min-width: 860px) 33vw, 50vw'])</div>
                    @if (! empty($item['caption']))<figcaption @pieField("items.$i.caption")>{{ $item['caption'] }}</figcaption>@endif
                </figure>
            @endforeach
        </div>
    @else
        <div class="pie-gallery-empty" aria-hidden="true"><div class="pie-art"></div><div class="pie-art"></div><div class="pie-art"></div></div>
    @endif
</div>
