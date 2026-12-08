<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex">
    <title>Opening your website</title>
</head>
<body>
    <script>
        try {
            localStorage.setItem('pie-owner', JSON.stringify({ site: @json($site) }));
            sessionStorage.removeItem('pie-owner-hidden');
        } catch (e) {}
        location.replace('/');
    </script>
    <noscript><a href="/">Continue to the website</a></noscript>
</body>
</html>
