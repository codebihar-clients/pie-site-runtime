@php
    use Piehost\SiteRuntime\Safe;
    $siteName = (string) $doc->get('site.name', '');
    $seo = $page['seo'] ?? [];
    $title = trim((string) ($seo['title'] ?? '')) ?: trim(($page['title'] ?? '').($siteName ? ' | '.$siteName : ''), ' |');
    $ogImage = Safe::image($seo['image'] ?? null);
    $logo = Safe::image($doc->get('nav.logo'));
    $navLinks = array_filter(array_map([Safe::class, 'link'], (array) $doc->get('nav.links', [])));
    $navCta = Safe::link($doc->get('nav.cta'));
    $social = array_filter(array_map([Safe::class, 'link'], (array) $doc->get('footer.social', [])));
    $fonts = $theme->googleFontsUrl();
@endphp
<!doctype html>
<html lang="{{ preg_match('/^[a-z]{2}(-[A-Z]{2})?$/', (string) $doc->get('site.lang')) ? $doc->get('site.lang') : 'en' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?: $siteName }}</title>
    @if (! empty($seo['description']))<meta name="description" content="{{ $seo['description'] }}">@endif
    <meta property="og:title" content="{{ $title ?: $siteName }}">
    @if (! empty($seo['description']))<meta property="og:description" content="{{ $seo['description'] }}">@endif
    @if ($ogImage)<meta property="og:image" content="{{ $ogImage['src'] }}">@endif
    @if ($fonts)
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link rel="stylesheet" href="{{ $fonts }}">
    @endif
    <style>{!! $theme->css() !!}</style>
    <style>{!! \Piehost\SiteRuntime\Theme::baseCss() !!}</style>
</head>
<body>
    <header class="pie-nav">
        <div class="pie-wrap pie-nav-inner">
            <a href="/" class="pie-brand">
                @if ($logo)<img src="{{ $logo['src'] }}" alt="{{ $logo['alt'] ?: $siteName }}" height="36"@pieField('nav.logo')>@endif
                <span @pieField('site.name')>{{ $siteName }}</span>
            </a>
            @if ($navLinks || $navCta)
                <input type="checkbox" id="pie-menu" class="pie-menu-toggle" aria-label="Menu">
                <label for="pie-menu" class="pie-menu-button" aria-hidden="true"><span></span></label>
                <nav class="pie-nav-links">
                    @foreach ($navLinks as $i => $link)
                        <a href="{{ $link['href'] }}" @if ($link['external']) target="_blank" rel="noopener" @endif @pieField("nav.links.$i")>{{ $link['label'] }}</a>
                    @endforeach
                    @if ($navCta)<a class="pie-btn" href="{{ $navCta['href'] }}"@pieField('nav.cta')>{{ $navCta['label'] }}</a>@endif
                </nav>
            @endif
        </div>
    </header>

    <main>
        @foreach ($sectionsHtml as $html){!! $html !!}@endforeach
    </main>

    <footer class="pie-footer">
        <div class="pie-wrap">
            <div class="pie-footer-inner">
                <div>
                    <p class="pie-footer-brand"@pieField('site.name')>{{ $siteName }}</p>
                    @if ($doc->get('footer.text'))<p @pieField('footer.text')>{{ $doc->get('footer.text') }}</p>@endif
                </div>
                @if ($social)
                    <nav>
                        @foreach ($social as $i => $link)<a href="{{ $link['href'] }}" @if ($link['external']) target="_blank" rel="noopener" @endif @pieField("footer.social.$i")>{{ $link['label'] }}</a>@endforeach
                    </nav>
                @endif
            </div>
            <p class="pie-footer-legal">© {{ date('Y') }} {{ $siteName }}</p>
        </div>
    </footer>
    @unless ($editing)
        @include('pie::partials.owner-button')
    @endunless
</body>
</html>
