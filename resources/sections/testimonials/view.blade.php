@php $variant = $variant === 'single' ? 'single' : 'grid'; @endphp
@once
<style>
.pie-quote{display:flex;flex-direction:column;gap:22px;height:100%}
.pie-quote blockquote{margin:0;font-size:18px;line-height:1.6}
.pie-quote blockquote::before{content:"\201C";display:block;font-family:var(--pie-font-heading);font-size:56px;line-height:.6;color:var(--t-accent);margin-bottom:14px}
.pie-quote-by{display:flex;align-items:center;gap:12px;margin-top:auto}
.pie-quote-by img{width:44px;height:44px;border-radius:999px;object-fit:cover}
.pie-quote-by strong{display:block;font-size:15px}
.pie-quote-by span{font-size:14px;color:var(--t-muted)}
.pie-quote-single{max-width:900px;margin:0 auto;text-align:center}
.pie-quote-single blockquote{font-family:var(--pie-font-heading);font-weight:var(--pie-heading-weight);letter-spacing:var(--pie-heading-tracking);font-size:clamp(24px,3.4vw,40px);line-height:1.25;margin:0 0 28px;text-wrap:balance}
.pie-quote-single blockquote::before{content:"\201C";display:block;font-size:80px;line-height:.5;color:var(--t-accent);margin-bottom:20px}
.pie-quote-single .pie-quote-by{justify-content:center}
.pie-quote-single .pie-quote-by div{text-align:left}
</style>
@endonce
<div class="pie-wrap">
    @if ($variant === 'single' && $items)
        @php $i = 0; $item = $items[0]; $photo = \Piehost\SiteRuntime\Safe::image($item['photo'] ?? null); @endphp
        <figure class="pie-quote-single" style="margin:0 auto">
            <blockquote @pieField("items.$i.quote")>{{ $item['quote'] ?? '' }}</blockquote>
            <figcaption class="pie-quote-by">
                @if ($photo)<img src="{{ $photo['src'] }}" alt=""@pieField("items.$i.photo")>@endif
                <div><strong @pieField("items.$i.name")>{{ $item['name'] ?? '' }}</strong>@if (! empty($item['role']))<span @pieField("items.$i.role")>{{ $item['role'] }}</span>@endif</div>
            </figcaption>
        </figure>
    @else
        @include('pie::partials.head', ['props' => $props])
        <div class="pie-grid" style="--pie-min:300px">
            @foreach ($items as $i => $item)
                @php $photo = \Piehost\SiteRuntime\Safe::image($item['photo'] ?? null); @endphp
                <figure class="pie-card pie-quote" style="margin:0">
                    <blockquote @pieField("items.$i.quote")>{{ $item['quote'] ?? '' }}</blockquote>
                    <figcaption class="pie-quote-by">
                        @if ($photo)<img src="{{ $photo['src'] }}" alt="" loading="lazy"@pieField("items.$i.photo")>@endif
                        <div><strong @pieField("items.$i.name")>{{ $item['name'] ?? '' }}</strong>@if (! empty($item['role']))<span @pieField("items.$i.role")>{{ $item['role'] }}</span>@endif</div>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    @endif
</div>
