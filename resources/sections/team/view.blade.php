@php $variant = $variant === 'list' ? 'list' : 'grid'; @endphp
@once
<style>
.pie-team-grid{display:grid;gap:clamp(18px,2.4vw,28px);grid-template-columns:repeat(auto-fill,minmax(min(100%,220px),1fr))}
.pie-person .pie-media{aspect-ratio:4/5;margin-bottom:16px}
.pie-person h3{margin:0}
.pie-person-role{color:var(--t-muted);font-size:15px;margin:4px 0 0}
.pie-person-bio{color:var(--t-muted);font-size:15.5px;margin:10px 0 0}
.pie-team-list{display:grid}
.pie-team-list .pie-person{display:grid;gap:18px;padding:28px 0;border-top:1px solid var(--t-line)}
.pie-team-list .pie-person:last-child{border-bottom:1px solid var(--t-line)}
@media (min-width:700px){.pie-team-list .pie-person{grid-template-columns:140px 1fr}.pie-team-list .pie-media{margin:0}}
</style>
@endonce
<div class="pie-wrap">
    @include('pie::partials.head', ['props' => $props])
    <div class="pie-team-{{ $variant }}">
        @foreach ($items as $i => $item)
            <div class="pie-person">
                @include('pie::partials.media', ['image' => $item['photo'] ?? null, 'field' => "items.$i.photo", 'ratio' => '4/5', 'sizes' => '(min-width: 900px) 25vw, 50vw'])
                <div>
                    <h3 @pieField("items.$i.name")>{{ $item['name'] ?? '' }}</h3>
                    @if (! empty($item['role']))<p class="pie-person-role"@pieField("items.$i.role")>{{ $item['role'] }}</p>@endif
                    @if (! empty($item['bio']))<p class="pie-person-bio"@pieField("items.$i.bio")>{{ $item['bio'] }}</p>@endif
                    @if (! empty($item['link']))<div style="margin-top:10px">@include('pie::partials.link', ['link' => $item['link'], 'class' => 'pie-link', 'field' => "items.$i.link"])</div>@endif
                </div>
            </div>
        @endforeach
    </div>
</div>
