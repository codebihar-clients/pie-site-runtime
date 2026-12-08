@php
    $variant = in_array($variant, ['menu', 'cards', 'rows'], true) ? $variant : 'menu';
    $groups = [];
    foreach ($items as $i => $item) {
        $groups[trim((string) ($item['category'] ?? ''))][$i] = $item;
    }
@endphp
@once
<style>
.pie-price-groups{display:grid;gap:clamp(40px,5vw,64px)}
.pie-price-group h3{font-size:clamp(20px,2vw,26px);margin-bottom:20px;padding-bottom:14px;border-bottom:1px solid var(--t-line)}
.pie-price-menu{display:grid;gap:22px 56px}
@media (min-width:860px){.pie-price-menu{grid-template-columns:1fr 1fr}}
.pie-price-line{display:flex;align-items:baseline;gap:10px}
.pie-price-name{font-weight:600;font-size:18px}
.pie-price-dots{flex:1;border-bottom:1.5px dotted var(--t-line);transform:translateY(-4px);min-width:24px}
.pie-price-value{font-family:var(--pie-font-heading);font-weight:var(--pie-heading-weight);font-size:18px;white-space:nowrap}
.pie-price-desc{margin:4px 0 0;color:var(--t-muted);font-size:15.5px;line-height:1.55}
.pie-price-tag{display:inline-block;margin-left:8px;padding:2px 9px;border-radius:999px;background:var(--t-soft);color:var(--t-accent);font-size:11.5px;font-weight:700;letter-spacing:.06em;text-transform:uppercase;vertical-align:middle}
.pie-price-cards{display:grid;gap:clamp(14px,2vw,22px);grid-template-columns:repeat(auto-fit,minmax(min(100%,260px),1fr))}
.pie-price-card{display:flex;flex-direction:column;gap:10px}
.pie-price-card .pie-price-value{font-size:clamp(28px,3vw,36px);margin-top:auto;padding-top:14px}
.pie-price-rows>div{display:grid;grid-template-columns:1fr auto;gap:4px 24px;padding:18px 0;border-top:1px solid var(--t-line)}
.pie-price-rows>div:last-child{border-bottom:1px solid var(--t-line)}
.pie-price-note{margin-top:32px;font-size:14px;color:var(--t-muted)}
</style>
@endonce
<div class="pie-wrap">
    @include('pie::partials.head', ['props' => $props])
    <div class="pie-price-groups">
        @foreach ($groups as $category => $rows)
            <div class="pie-price-group">
                @if ($category !== '')<h3>{{ $category }}</h3>@endif
                @if ($variant === 'cards')
                    <div class="pie-price-cards">
                        @foreach ($rows as $i => $item)
                            <div class="pie-card pie-price-card">
                                <div class="pie-price-name"><span @pieField("items.$i.name")>{{ $item['name'] ?? '' }}</span>@if (! empty($item['tag']))<span class="pie-price-tag"@pieField("items.$i.tag")>{{ $item['tag'] }}</span>@endif</div>
                                @if (! empty($item['description']))<p class="pie-price-desc"@pieField("items.$i.description")>{{ $item['description'] }}</p>@endif
                                @if (($item['price'] ?? '') !== '')<div class="pie-price-value"@pieField("items.$i.price")>{{ $item['price'] }}</div>@endif
                            </div>
                        @endforeach
                    </div>
                @elseif ($variant === 'rows')
                    <div class="pie-price-rows">
                        @foreach ($rows as $i => $item)
                            <div>
                                <span class="pie-price-name"><span @pieField("items.$i.name")>{{ $item['name'] ?? '' }}</span>@if (! empty($item['tag']))<span class="pie-price-tag"@pieField("items.$i.tag")>{{ $item['tag'] }}</span>@endif</span>
                                <span class="pie-price-value"@pieField("items.$i.price")>{{ $item['price'] ?? '' }}</span>
                                @if (! empty($item['description']))<p class="pie-price-desc" style="grid-column:1/-1"@pieField("items.$i.description")>{{ $item['description'] }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="pie-price-menu">
                        @foreach ($rows as $i => $item)
                            <div>
                                <div class="pie-price-line">
                                    <span class="pie-price-name"><span @pieField("items.$i.name")>{{ $item['name'] ?? '' }}</span>@if (! empty($item['tag']))<span class="pie-price-tag"@pieField("items.$i.tag")>{{ $item['tag'] }}</span>@endif</span>
                                    @if (($item['price'] ?? '') !== '')<span class="pie-price-dots"></span><span class="pie-price-value"@pieField("items.$i.price")>{{ $item['price'] }}</span>@endif
                                </div>
                                @if (! empty($item['description']))<p class="pie-price-desc"@pieField("items.$i.description")>{{ $item['description'] }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach
    </div>
    @if (! empty($props['note']))<p class="pie-price-note"@pieField('props.note')>{{ $props['note'] }}</p>@endif
</div>
