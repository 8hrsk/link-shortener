<?php

namespace App\Services;

/**
 * Service for parsing HTTP User-Agent strings and Referer headers.
 */
class AgentParser
{
    /**
     * Extract the browser name from a User-Agent string.
     *
     * @param string|null $userAgent The raw User-Agent header value.
     * @return string The detected browser name (e.g. "Chrome", "Firefox", "Safari").
     */
    public function parseBrowser(?string $userAgent): string
    {
        if (empty($userAgent)) {
            return 'Unknown';
        }

        // Order matters: check more specific identifiers before generic ones.
        // Edge contains "Chrome" in its UA, Opera contains "Chrome" too.
        $browsers = [
            'OPR'             => 'Opera',
            'Opera'           => 'Opera',
            'Edg'             => 'Edge',
            'YaBrowser'       => 'Yandex Browser',
            'SamsungBrowser'  => 'Samsung Browser',
            'UCBrowser'       => 'UC Browser',
            'Chrome'          => 'Chrome',
            'Firefox'         => 'Firefox',
            'Safari'          => 'Safari',
            'MSIE'            => 'Internet Explorer',
            'Trident'         => 'Internet Explorer',
        ];

        foreach ($browsers as $token => $name) {
            if (str_contains($userAgent, $token)) {
                return $name;
            }
        }

        return 'Other';
    }

    /**
     * Extract the domain name from a Referer URL.
     *
     * @param string|null $referer The raw Referer header value.
     * @return string The referrer domain (e.g. "google.com") or "Direct" if none.
     */
    public function parseRefererDomain(?string $referer): string
    {
        if (empty($referer)) {
            return 'Direct';
        }

        $host = parse_url($referer, PHP_URL_HOST);

        if (empty($host)) {
            return 'Direct';
        }

        // Strip "www." prefix for cleaner grouping.
        return preg_replace('/^www\./i', '', $host) ?: $host;
    }
}
