{{-- Edit button for the site's owner, shown only in a browser that opened the editor here. It grants nothing, Pie.host checks ownership on click. --}}
<script>
(function () {
    try {
        var owner = JSON.parse(localStorage.getItem('pie-owner') || 'null');
        if (!owner || !/^[0-9a-f-]{36}$/.test(owner.site) || sessionStorage.getItem('pie-owner-hidden')) return;

        var host = document.createElement('div');
        host.style.cssText = 'position:fixed;right:16px;bottom:max(16px,env(safe-area-inset-bottom));z-index:2147483647';
        var root = host.attachShadow ? host.attachShadow({ mode: 'closed' }) : host;
        root.innerHTML = '<style>'
            + '.w{display:flex;align-items:center;gap:4px;padding:4px;border-radius:999px;background:#111;box-shadow:0 0 0 1px rgba(255,255,255,.16),0 8px 24px rgba(0,0,0,.25);font:500 14px/1 system-ui,-apple-system,"Segoe UI",sans-serif}'
            + 'a{display:inline-flex;align-items:center;gap:8px;min-height:40px;padding:0 14px;border-radius:999px;color:#fff;text-decoration:none}'
            + 'a:hover,button:hover{background:#2a2826}'
            + 'button{width:32px;height:32px;margin-right:4px;border:0;border-radius:999px;background:transparent;color:#a8a196;font-size:18px;line-height:1;cursor:pointer}'
            + '</style><div class="w"><a><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>Edit website</a><button type="button" aria-label="Hide the edit button">&times;</button></div>';
        root.querySelector('a').href = @json(config('site-runtime.editor_api')) + '/app/v4/piesite/' + owner.site + '/customize';
        root.querySelector('button').addEventListener('click', function () {
            sessionStorage.setItem('pie-owner-hidden', '1');
            host.remove();
        });
        document.body.appendChild(host);
    } catch (e) {}
})();
</script>
