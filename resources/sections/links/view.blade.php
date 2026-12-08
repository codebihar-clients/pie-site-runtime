@php $photo = \Piehost\SiteRuntime\Safe::image($props['image'] ?? null); @endphp
@once
<style>
.pie-links-wrap{max-width:560px;margin:0 auto;text-align:center}
.pie-links-avatar{width:104px;height:104px;border-radius:999px;margin:0 auto 20px;overflow:hidden}
.pie-links-avatar img,.pie-links-avatar .pie-art{width:100%;height:100%;object-fit:cover;border-radius:999px}
.pie-links-wrap h1{font-size:clamp(30px,5vw,42px);margin-bottom:10px}
.pie-links-wrap>p{color:var(--t-muted);margin:0 auto 32px;max-width:40ch}
.pie-links-list{display:grid;gap:12px;text-align:left}
.pie-links-list a{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:18px 22px;border-radius:var(--pie-radius-btn);background:var(--t-card);border:1px solid var(--t-line);text-decoration:none;font-weight:600;transition:transform .15s,border-color .15s}
.pie-links-list a:hover{transform:translateY(-2px);border-color:var(--t-fg)}
.pie-links-list a small{display:block;font-weight:400;color:var(--t-muted);font-size:14px;margin-top:2px}
.pie-links-list a::after{content:"→";color:var(--t-accent)}
</style>
@endonce
<div class="pie-wrap">
    <div class="pie-links-wrap">
        <div class="pie-links-avatar"@pieField('props.image')>@if ($photo)<img src="{{ $photo['src'] }}" alt="">@else<div class="pie-art"></div>@endif</div>
        <h1 @pieField('props.heading')>{{ $props['heading'] ?? '' }}</h1>
        @if (! empty($props['text']))<p @pieField('props.text')>{{ $props['text'] }}</p>@endif
        <div class="pie-links-list">
            @foreach ($items as $i => $item)
                @php $l = \Piehost\SiteRuntime\Safe::link($item['link'] ?? null); @endphp
                @if ($l)
                    <a href="{{ $l['href'] }}" @if ($l['external']) target="_blank" rel="noopener" @endif @pieField("items.$i.link")>
                        <span>{{ $l['label'] }}@if (! empty($item['text']))<small @pieField("items.$i.text")>{{ $item['text'] }}</small>@endif</span>
                    </a>
                @endif
            @endforeach
        </div>
    </div>
</div>
