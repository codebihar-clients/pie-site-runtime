@php $variant = $variant === 'list' ? 'list' : 'card'; @endphp
@once
<style>
.pie-hours-card{display:grid;gap:clamp(32px,5vw,72px);align-items:center}
@media (min-width:900px){.pie-hours-card{grid-template-columns:1fr 1fr}.pie-hours-card .pie-head{margin-bottom:0}}
.pie-hours-table{width:100%;border-collapse:collapse}
.pie-hours-table td{padding:14px 0;border-bottom:1px solid var(--t-line);font-size:17px}
.pie-hours-table tr:first-child td{border-top:1px solid var(--t-line)}
.pie-hours-table td:last-child{text-align:right;font-variant-numeric:tabular-nums;font-weight:600}
.pie-hours-list .pie-hours-table{max-width:640px}
.pie-hours-note{margin:18px 0 0;font-size:14px;color:var(--t-muted)}
</style>
@endonce
<div class="pie-wrap pie-hours-{{ $variant }}">
    @include('pie::partials.head', ['props' => $props])
    <div class="{{ $variant === 'card' ? 'pie-card' : '' }}">
        <table class="pie-hours-table">
            @foreach ($items as $i => $item)<tr><td @pieField("items.$i.days")>{{ $item['days'] ?? '' }}</td><td @pieField("items.$i.time")>{{ $item['time'] ?? '' }}</td></tr>@endforeach
        </table>
        @if (! empty($props['note']))<p class="pie-hours-note"@pieField('props.note')>{{ $props['note'] }}</p>@endif
    </div>
</div>
