<?php

namespace Piehost\SiteRuntime\Http;

use Illuminate\Http\Response;

// On-site editor shell: the page itself holds no site data, the editor signs in with Pie.host and loads from the CDN.
class EditController
{
    public function __invoke(): Response
    {
        return response()->view('pie::edit', ['api' => config('site-runtime.editor_api')])
            ->header('Cache-Control', 'no-store')
            ->header('X-Robots-Tag', 'noindex')
            ->header('Referrer-Policy', 'no-referrer')
            ->header('X-Frame-Options', 'DENY');
    }
}
