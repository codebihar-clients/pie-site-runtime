<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Customize website</title>
    <style>
        html,body{margin:0;height:100%}
        body{font-family:system-ui,-apple-system,sans-serif;background:#f3eee3;color:#111111}
        #pie-editor-boot{min-height:100%;display:grid;place-items:center;padding:24px;box-sizing:border-box;text-align:center}
        #pie-editor-boot p{color:#5b5348;margin:8px 0 0}
        #pie-editor-boot a{color:#b84216}
    </style>
</head>
<body>
    <div id="pie-editor-boot"><div><strong>Opening the editor</strong><p>One moment…</p></div></div>
    <div id="pie-editor"></div>
    <script>
    (function () {
        var api = @json($api);
        var key = 'pie-editor:' + location.host;
        var boot = document.getElementById('pie-editor-boot');
        var code = new URLSearchParams(location.hash.slice(1)).get('code');
        var token = null;
        try { token = sessionStorage.getItem(key); } catch (e) {}

        // The one-time code never stays in the address bar or history.
        if (location.hash) history.replaceState(null, '', location.pathname + location.search);

        function fail(message) {
            try { sessionStorage.removeItem(key); } catch (e) {}
            boot.innerHTML = '<div><strong>The editor could not open</strong><p></p><p><a href="' + api + '/app/v4/dashboard?products=piesite">Open it again from your Pie.host dashboard</a></p></div>';
            boot.querySelector('p').textContent = message;
        }

        if (!code && !token) return fail('Editing links work once, open the editor from your dashboard.');

        var headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
        if (!code) headers.Authorization = 'Bearer ' + token;

        fetch(api + '/api/piesite-editor/session', { method: 'POST', headers: headers, body: JSON.stringify(code ? { code: code } : {}), credentials: 'omit' })
            .then(function (res) { return res.json().then(function (data) { return { ok: res.ok, data: data }; }); })
            .then(function (r) {
                if (!r.ok) return fail(r.data && r.data.message ? r.data.message : 'Your editing session has ended.');
                try {
                    sessionStorage.setItem(key, r.data.token);
                    // Pages of this site now show the owner's Edit button in this browser.
                    localStorage.setItem('pie-owner', JSON.stringify({ site: r.data.site.uuid }));
                    sessionStorage.removeItem('pie-owner-hidden');
                } catch (e) {}
                window.PieEditor = { api: api, token: r.data.token, session: r.data };

                var css = document.createElement('link');
                css.rel = 'stylesheet';
                css.href = r.data.editor.css;
                document.head.appendChild(css);

                var js = document.createElement('script');
                js.src = r.data.editor.js;
                js.onload = function () { boot.remove(); };
                js.onerror = function () { fail('The editor files could not be loaded, check your connection and try again.'); };
                document.body.appendChild(js);
            })
            .catch(function () { fail('Pie.host could not be reached, check your connection and try again.'); });
    })();
    </script>
</body>
</html>
