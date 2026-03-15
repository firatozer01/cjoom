<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    protected array $supported = ['tr', 'en'];

    public function handle(Request $request, Closure $next): Response
    {
        $locale = $this->resolveLocale($request);

        app()->setLocale($locale);
        session(['locale' => $locale]);

        return $next($request);
    }

    private function resolveLocale(Request $request): string
    {
        // 1. Explicit user choice via query param (lang switch)
        if ($request->has('_lang')) {
            $lang = $request->query('_lang');
            if (in_array($lang, $this->supported)) {
                return $lang;
            }
        }

        // 2. Session (previously set preference)
        if (session()->has('locale')) {
            $lang = session('locale');
            if (in_array($lang, $this->supported)) {
                return $lang;
            }
        }

        // 3. Cookie preference
        if ($request->hasCookie('locale')) {
            $lang = $request->cookie('locale');
            if (in_array($lang, $this->supported)) {
                return $lang;
            }
        }

        // 4. IP-based geolocation (cached per IP for 24 hours)
        return $this->detectFromIp($request);
    }

    private function detectFromIp(Request $request): string
    {
        $ip = $request->ip();

        // Skip for local/private IPs
        if ($this->isLocalIp($ip)) {
            return 'tr'; // Default to Turkish for local development
        }

        $cacheKey = 'locale_ip_' . md5($ip);

        return Cache::remember($cacheKey, now()->addDay(), function () use ($ip) {
            try {
                $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=countryCode");

                if ($response->successful()) {
                    $countryCode = $response->json('countryCode');
                    return $countryCode === 'TR' ? 'tr' : 'en';
                }
            } catch (\Throwable $e) {
                // Geolocation failed, fall through to default
            }

            // Fall back to Accept-Language header
            $acceptLanguage = request()->header('Accept-Language', '');
            if (str_starts_with($acceptLanguage, 'tr')) {
                return 'tr';
            }

            return 'en';
        });
    }

    private function isLocalIp(string $ip): bool
    {
        return in_array($ip, ['127.0.0.1', '::1'])
            || str_starts_with($ip, '192.168.')
            || str_starts_with($ip, '10.')
            || str_starts_with($ip, '172.');
    }
}
