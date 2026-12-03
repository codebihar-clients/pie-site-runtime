<?php

namespace Piehost\SiteRuntime\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Piehost\SiteRuntime\Document;
use Piehost\SiteRuntime\Renderer;

// Editor preview: Pie.host posts a draft signed with the site's render secret, nothing is stored.
class PreviewController
{
    public function render(Request $request): Response
    {
        $secret = (string) config('site-runtime.render_secret');
        $signature = (string) $request->header('X-Pie-Signature');
        $body = $request->getContent();

        abort_if($secret === '' || strlen($body) > 2_000_000, 404);
        abort_unless(hash_equals(hash_hmac('sha256', $body, $secret), $signature), 403);

        $payload = json_decode($body, true);
        // Signed requests older than 5 minutes are rejected so a captured one can't be replayed later.
        abort_unless(is_array($payload) && abs(time() - (int) ($payload['ts'] ?? 0)) < 300 && is_array($payload['document'] ?? null), 422);

        $document = new Document($payload['document']);
        $page = $document->page((string) ($payload['page'] ?? '/')) ?? ($payload['document']['pages'][0] ?? null);
        abort_unless(is_array($page), 404);

        // Pie.host loads this into a sandboxed srcdoc iframe, so no framing headers are needed.
        return response((new Renderer($document, editing: true))->page($page))
            ->header('Cache-Control', 'no-store');
    }

    // Lets Pie.host see which published version the pod is serving.
    public function status(Request $request): JsonResponse
    {
        return response()->json(['version' => Document::forHost($request->getHost())?->version()])
            ->header('Cache-Control', 'no-store');
    }
}
