@once
<style>
.pie-schedule-meta{display:flex;flex-wrap:wrap;gap:10px;margin:-20px 0 36px}
.pie-schedule-meta span{padding:7px 14px;border-radius:999px;border:1px solid var(--t-line);font-size:14px;font-weight:500}
.pie-agenda{max-width:900px}
.pie-agenda-row{display:grid;gap:6px 28px;padding:22px 0;border-top:1px solid var(--t-line)}
.pie-agenda-row:last-child{border-bottom:1px solid var(--t-line)}
@media (min-width:640px){.pie-agenda-row{grid-template-columns:140px 1fr}}
.pie-agenda-time{font-family:var(--pie-font-heading);font-weight:var(--pie-heading-weight);color:var(--t-accent);font-variant-numeric:tabular-nums;font-size:18px}
.pie-agenda-row h3{margin:0 0 4px}
.pie-agenda-row p{margin:0;color:var(--t-muted)}
.pie-agenda-host{font-size:14px;margin-top:6px!important}
</style>
@endonce
<div class="pie-wrap">
    @include('pie::partials.head', ['props' => $props])
    @if (! empty($props['date']) || ! empty($props['location']))
        <div class="pie-schedule-meta">
            @if (! empty($props['date']))<span @pieField('props.date')>{{ $props['date'] }}</span>@endif
            @if (! empty($props['location']))<span @pieField('props.location')>{{ $props['location'] }}</span>@endif
        </div>
    @endif
    <div class="pie-agenda">
        @foreach ($items as $i => $item)
            <div class="pie-agenda-row">
                <div class="pie-agenda-time"@pieField("items.$i.time")>{{ $item['time'] ?? '' }}</div>
                <div>
                    <h3 @pieField("items.$i.title")>{{ $item['title'] ?? '' }}</h3>
                    @if (! empty($item['text']))<p @pieField("items.$i.text")>{{ $item['text'] }}</p>@endif
                    @if (! empty($item['speaker']))<p class="pie-agenda-host"@pieField("items.$i.speaker")>{{ $item['speaker'] }}</p>@endif
                </div>
            </div>
        @endforeach
    </div>
</div>
