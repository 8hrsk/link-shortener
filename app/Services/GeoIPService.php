<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Service for resolving an IP address to a country name using a free GeoIP API.
 *
 * Uses ip-api.com (free for non-commercial use, no API key required).
 * Rate limit: 45 requests per minute.
 */
class GeoIPService
{
    /**
     * IP ranges that are considered local/private and should not be queried.
     *
     * @var list<string>
     */
    private const LOCAL_PREFIXES = [
        '127.',
        '10.',
        '192.168.',
        '172.16.', '172.17.', '172.18.', '172.19.',
        '172.20.', '172.21.', '172.22.', '172.23.',
        '172.24.', '172.25.', '172.26.', '172.27.',
        '172.28.', '172.29.', '172.30.', '172.31.',
        '::1',
        'fd',
        'fc',
    ];

    /**
     * Resolve an IP address to a country name.
     *
     * @param string $ip The IPv4 or IPv6 address to look up.
     * @return string The country name (e.g. "Germany") or "Local / Unknown" for private IPs.
     */
    public function resolveCountry(string $ip): string
    {
        if ($this->isLocalIp($ip)) {
            return 'Local / Unknown';
        }

        try {
            $response = Http::timeout(3)
                ->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,country',
                ]);

            if ($response->successful() && $response->json('status') === 'success') {
                return $response->json('country', 'Unknown');
            }
        } catch (\Throwable $e) {
            Log::warning("GeoIP lookup failed for {$ip}: {$e->getMessage()}");
        }

        return 'Unknown';
    }

    /**
     * Check if the given IP is a local/private address.
     *
     * @param string $ip The IP address to check.
     * @return bool True if the IP is local/private.
     */
    private function isLocalIp(string $ip): bool
    {
        foreach (self::LOCAL_PREFIXES as $prefix) {
            if (str_starts_with($ip, $prefix)) {
                return true;
            }
        }

        return false;
    }
}
