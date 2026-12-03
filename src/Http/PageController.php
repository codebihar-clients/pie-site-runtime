<?php

namespace Piehost\SiteRuntime\Http;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Piehost\SiteRuntime\Document;
use Piehost\SiteRuntime\Renderer;

class PageController
{
    public function __invoke(Request $request): Response
    {
        $document = Document::forHost($request->getHost());
        if (! $document) {
            return response()->view('pie::setup');
        }

        $page = $document->page($request->path());
        if (! $page) {
            return response()->view('pie::not-found', ['doc' => $document], 404);
        }

        return response((new Renderer($document))->page($page))
            ->header('X-Pie-Site-Version', (string) $document->version());
    }
}
