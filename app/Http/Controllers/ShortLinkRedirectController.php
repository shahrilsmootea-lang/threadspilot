<?php

namespace App\Http\Controllers;

use App\Models\ShortLink;
use App\Services\ShortLinkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ShortLinkRedirectController extends Controller
{
    public function __invoke(Request $request, string $code, ShortLinkService $shortLinks): RedirectResponse
    {
        $shortLink = ShortLink::where('code', $code)->firstOrFail();

        $shortLinks->recordClick($shortLink, $request->ip(), $request->userAgent(), $request->header('referer'));

        return redirect()->away($shortLink->destination_url);
    }
}
