@php $variant = $variant === 'centered' ? 'centered' : 'split'; @endphp
@once
<style>
.pie-faq-split{display:grid;gap:clamp(32px,5vw,80px)}
@media (min-width:900px){.pie-faq-split{grid-template-columns:.8fr 1.2fr}.pie-faq-split .pie-head{margin-bottom:0}}
.pie-faq-centered .pie-faq-list{max-width:820px;margin:0 auto}
.pie-faq-list details{border-top:1px solid var(--t-line)}
.pie-faq-list details:last-child{border-bottom:1px solid var(--t-line)}
.pie-faq-list summary{list-style:none;cursor:pointer;display:flex;justify-content:space-between;align-items:center;gap:20px;padding:22px 0;font-weight:600;font-size:18px}
.pie-faq-list summary::-webkit-details-marker{display:none}
.pie-faq-list summary::after{content:"+";font-size:24px;font-weight:400;color:var(--t-accent);transition:transform .2s;flex-shrink:0}
.pie-faq-list details[open] summary::after{transform:rotate(45deg)}
.pie-faq-list .pie-faq-answer{padding:0 0 22px;color:var(--t-muted);max-width:68ch}
.pie-faq-answer p:last-child{margin-bottom:0}
</style>
@endonce
<div class="pie-wrap pie-faq-{{ $variant }}">
    @include('pie::partials.head', ['props' => $props, 'center' => $variant === 'centered'])
    <div class="pie-faq-list">
        @foreach ($items as $i => $item)
            <details>
                <summary><span @pieField("items.$i.question")>{{ $item['question'] ?? '' }}</span></summary>
                <div class="pie-faq-answer"@pieField("items.$i.answer")>
                    @foreach (\Piehost\SiteRuntime\Safe::paragraphs($item['answer'] ?? '') as $p)<p>{!! nl2br(e($p)) !!}</p>@endforeach
                </div>
            </details>
        @endforeach
    </div>
</div>
