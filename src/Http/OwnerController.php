<?php

namespace Piehost\SiteRuntime\Http;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

// Linked from the Pie.host dashboard: remembers this browser as the owner's, so pages show the Edit button.
class OwnerController
{
    public function __invoke(Request $request): Response
    {
        $site = (string) $request->query('site');
        if (! preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/', $site)) {
            return redirect('/');
        }

        return response()->view('pie::owner', ['site' => $site])
            ->header('Cache-Control', 'no-store')
            ->header('X-Robots-Tag', 'noindex')
            ->header('Referrer-Policy', 'no-referrer');
    }
}
