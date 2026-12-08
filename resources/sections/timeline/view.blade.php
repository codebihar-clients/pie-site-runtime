@once
<style>
.pie-timeline{max-width:900px;position:relative}
.pie-timeline-row{display:grid;gap:6px 32px;padding:26px 0;border-top:1px solid var(--t-line)}
.pie-timeline-row:last-child{border-bottom:1px solid var(--t-line)}
@media (min-width:700px){.pie-timeline-row{grid-template-columns:180px 1fr}}
.pie-timeline-when{color:var(--t-muted);font-variant-numeric:tabular-nums;font-size:15px;padding-top:4px}
.pie-timeline-row h3{margin:0}
.pie-timeline-org{color:var(--t-accent);font-weight:600;margin:4px 0 8px}
.pie-timeline-row p:last-child{margin-bottom:0;color:var(--t-muted)}
</style>
@endonce
<div class="pie-wrap">
    @include('pie::partials.head', ['props' => $props])
    <div class="pie-timeline">
        @foreach ($items as $i => $item)
            <div class="pie-timeline-row">
                <div class="pie-timeline-when"@pieField("items.$i.period")>{{ $item['period'] ?? '' }}</div>
                <div>
                    <h3 @pieField("items.$i.title")>{{ $item['title'] ?? '' }}</h3>
                    @if (! empty($item['org']))<p class="pie-timeline-org"@pieField("items.$i.org")>{{ $item['org'] }}</p>@endif
                    @if (! empty($item['text']))<p @pieField("items.$i.text")>{{ $item['text'] }}</p>@endif
                </div>
            </div>
        @endforeach
    </div>
</div>
