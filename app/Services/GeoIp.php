<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

/**
 * Géolocalisation d'une adresse IP via ip-api.com (gratuit, HTTP uniquement).
 * Ne lève jamais d'exception : en cas d'échec, renvoie country/city = null
 * pour ne jamais bloquer l'enregistrement d'un scan.
 */
class GeoIp
{
    /**
     * @return array{country: ?string, city: ?string}
     */
    public function lookup(?string $ip): array
    {
        $empty = ['country' => null, 'city' => null];

        // IP vide, locale (127.0.0.1) ou privée : rien à géolocaliser.
        if (! $ip || ! filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE)) {
            return $empty;
        }

        // Cache 24 h par IP : évite de dépasser la limite gratuite (45 requêtes/minute).
        return Cache::remember('geoip:'.$ip, now()->addDay(), function () use ($ip, $empty) {
            try {
                $r = Http::timeout(2)->get("http://ip-api.com/json/{$ip}", [
                    'fields' => 'status,country,city',
                    'lang' => 'fr',
                ]);

                if ($r->successful() && $r->json('status') === 'success') {
                    return [
                        'country' => $r->json('country') ?: null,
                        'city' => $r->json('city') ?: null,
                    ];
                }
            } catch (\Throwable $e) {
                // la localisation ne doit jamais bloquer un scan
            }

            return $empty;
        });
    }
}
