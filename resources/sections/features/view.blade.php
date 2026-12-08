@php $variant = in_array($variant, ['grid', 'split', 'numbered'], true) ? $variant : 'grid'; @endphp
@once
<style>
.pie-features-grid .pie-card{display:flex;flex-direction:column;gap:12px;padding:0;overflow:hidden}
.pie-features-grid .pie-card-body{padding:clamp(22px,2.6vw,30px);display:flex;flex-direction:column;gap:10px;flex:1}
.pie-features-grid .pie-card-body p{margin:0;color:var(--t-muted)}
.pie-features-grid .pie-card .pie-media{border-radius:0}
.pie-feature-dot{width:40px;height:40px;border-radius:calc(var(--pie-radius) * .6);background:var(--t-soft);display:grid;place-items:center;color:var(--t-accent);font-weight:700;font-size:15px}
.pie-features-split{display:grid;gap:clamp(32px,5vw,80px)}
@media (min-width:900px){.pie-features-split{grid-template-columns:.9fr 1.1fr}.pie-features-split .pie-head{position:sticky;top:110px;align-self:start;margin-bottom:0}}
.pie-features-numbered .pie-feature-rows{max-width:880px}
.pie-feature-rows{display:grid}
.pie-feature-row{display:grid;gap:6px;padding:26px 0;border-top:1px solid var(--t-line)}
.pie-feature-row:last-child{border-bottom:1px solid var(--t-line)}
.pie-feature-row p{margin:0;color:var(--t-muted)}
.pie-features-numbered .pie-feature-row{grid-template-columns:72px 1fr;column-gap:20px}
.pie-feature-num{font-family:var(--pie-font-heading);font-size:clamp(28px,3vw,40px);line-height:1;color:var(--t-accent);font-weight:var(--pie-heading-weight)}
.pie-feature-row .pie-link{margin-top:6px}
</style>
@endonce
@if ($variant === 'grid')
    <div class="pie-wrap pie-features-grid">
        @include('pie::partials.head', ['props' => $props])
        <div class="pie-grid" style="--pie-min:260px">
            @foreach ($items as $i => $item)
                @php $img = \Piehost\SiteRuntime\Safe::image($item['image'] ?? null); @endphp
                <article class="pie-card">
                    @if ($img)
                        @include('pie::partials.media', ['image' => $item['image'], 'field' => "items.$i.image", 'ratio' => '4/3', 'sizes' => '(min-width: 900px) 33vw, 100vw'])
                    @endif
                    <div class="pie-card-body">
                        @if (! $img)
                            <span class="pie-feature-dot">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        @endif
                        <h3 @pieField("items.$i.title")>{{ $item['title'] ?? '' }}</h3>
                        @if (! empty($item['text']))<p @pieField("items.$i.text")>{{ $item['text'] }}</p>@endif
                        @include('pie::partials.link', ['link' => $item['link'] ?? null, 'class' => 'pie-link', 'field' => "items.$i.link"])
                    </div>
                </article>
            @endforeach
        </div>
    </div>
@else
    <div class="pie-wrap pie-features-{{ $variant }}">
        @include('pie::partials.head', ['props' => $props])
        <div class="pie-feature-rows">
            @foreach ($items as $i => $item)
                <div class="pie-feature-row">
                    @if ($variant === 'numbered')
                        <span class="pie-feature-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    @endif
                    <div>
                        <h3 @pieField("items.$i.title")>{{ $item['title'] ?? '' }}</h3>
                        @if (! empty($item['text']))<p @pieField("items.$i.text")>{{ $item['text'] }}</p>@endif
                        @include('pie::partials.link', ['link' => $item['link'] ?? null, 'class' => 'pie-link', 'field' => "items.$i.link"])
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif
