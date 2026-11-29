@php $theme = new \Piehost\SiteRuntime\Theme($doc->get('theme', [])); @endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Page not found | {{ $doc->get('site.name') }}</title>
    <style>{!! $theme->css() !!}</style>
    <style>{!! \Piehost\SiteRuntime\Theme::baseCss() !!}</style>
</head>
<body>
    <main class="pie-wrap" style="min-height:80vh;display:grid;place-content:center;text-align:center">
        <h1>Page not found</h1>
        <p class="pie-muted">The page you are looking for doesn't exist.</p>
        <p><a class="pie-btn" href="/">Go to the homepage</a></p>
    </main>
</body>
</html>
