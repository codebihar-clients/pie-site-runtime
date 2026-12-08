@php $variant = $variant === 'list' ? 'list' : 'row'; @endphp
@once
<style>
.pie-steps-row{display:grid;gap:clamp(18px,2.4vw,28px);grid-template-columns:repeat(auto-fit,minmax(min(100%,220px),1fr));counter-reset:step}
.pie-step{position:relative;padding-top:22px;border-top:2px solid var(--t-fg)}
.pie-step-num{display:block;font-family:var(--pie-font-heading);font-weight:var(--pie-heading-weight);font-size:15px;color:var(--t-accent);margin-bottom:14px;letter-spacing:.04em}
.pie-step p{margin:0;color:var(--t-muted)}
.pie-steps-list{display:grid;gap:0;max-width:820px}
.pie-steps-list .pie-step{display:grid;grid-template-columns:64px 1fr;gap:16px;padding:24px 0;border-top:1px solid var(--t-line)}
.pie-steps-list .pie-step-num{font-size:clamp(26px,3vw,36px);margin:0;line-height:1}
</style>
@endonce
<div class="pie-wrap">
    @include('pie::partials.head', ['props' => $props])
    <ol class="pie-steps-{{ $variant }}" style="list-style:none;margin:0;padding:0">
        @foreach ($items as $i => $item)
            <li class="pie-step">
                <span class="pie-step-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div>
                    <h3 @pieField("items.$i.title")>{{ $item['title'] ?? '' }}</h3>
                    @if (! empty($item['text']))<p @pieField("items.$i.text")>{{ $item['text'] }}</p>@endif
                </div>
            </li>
        @endforeach
    </ol>
</div>
