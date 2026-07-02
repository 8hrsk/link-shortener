<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Transition;
use App\Services\AgentParser;
use App\Services\GeoIPService;
use Illuminate\Http\Request;

class RedirectController extends Controller
{
    /**
     * Handle redirection by short code.
     *
     * Looks up the link, logs the transition details (IP, country, browser,
     * user agent, referrer domain), and performs a 302 redirect to the original URL.
     *
     * @param Request $request
     * @param string $code The short code from the URL path.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function __invoke(Request $request, string $code)
    {
        $link = Link::where('code', $code)->firstOrFail();

        $agentParser = new AgentParser();
        $geoIpService = new GeoIPService();

        $ip = $request->ip();
        $userAgent = $request->userAgent();
        $referer = $request->header('referer');

        Transition::create([
            'link_id'    => $link->id,
            'ip_address' => $ip,
            'country'    => $geoIpService->resolveCountry($ip),
            'browser'    => $agentParser->parseBrowser($userAgent),
            'user_agent' => $userAgent ? mb_substr($userAgent, 0, 512) : null,
            'referrer'   => $agentParser->parseRefererDomain($referer),
        ]);

        return redirect()->away($link->original_url, 302);
    }
}
