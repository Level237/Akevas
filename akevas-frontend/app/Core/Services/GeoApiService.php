<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class GeoApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
    ) {}

    /**
     * Charge villes et quartiers en parallèle (avec cache BFF).
     *
     * @return array{towns: list<array<string, mixed>>, quarters: list<array<string, mixed>>}
     */
    public function getLocations(): array
    {
        $towns = Cache::get('akevas.bff.geo.towns');
        $quarters = Cache::get('akevas.bff.geo.quarters');

        $needTowns = !is_array($towns) || empty($towns);
        $needQuarters = !is_array($quarters) || empty($quarters);

        if (!$needTowns && !$needQuarters) {
            return [
                'towns' => $towns,
                'quarters' => $quarters,
            ];
        }

        $baseUrl = config('akevas.api.base_url');
        $verifySsl = (bool) config('akevas.api.verify_ssl', true);
        $timeout = (int) config('akevas.api.timeout', 15);
        $connectTimeout = (int) config('akevas.api.connect_timeout', 5);
        $ttl = (int) config('akevas.cache.geo_ttl', 3600);

        $responses = Http::pool(function (Pool $pool) use ($needTowns, $needQuarters, $baseUrl, $verifySsl, $timeout, $connectTimeout) {
            $requests = [];
            if ($needTowns) {
                $requests[] = $pool->as('towns')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/towns");
            }
            if ($needQuarters) {
                $requests[] = $pool->as('quarters')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/quarters");
            }

            return $requests;
        });

        if ($needTowns) {
            $towns = $this->extractPoolList($responses['towns'] ?? null);
            if (!empty($towns)) {
                Cache::put('akevas.bff.geo.towns', $towns, $ttl);
            }
        }

        if ($needQuarters) {
            $quarters = $this->extractPoolList($responses['quarters'] ?? null);
            if (!empty($quarters)) {
                Cache::put('akevas.bff.geo.quarters', $quarters, $ttl);
            }
        }

        return [
            'towns' => is_array($towns) ? $towns : [],
            'quarters' => is_array($quarters) ? $quarters : [],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function extractPoolList(mixed $response): array
    {
        if (!$response instanceof Response || !$response->successful()) {
            return [];
        }

        $json = $response->json();
        if (!is_array($json)) {
            return [];
        }

        if (array_is_list($json)) {
            return $json;
        }

        return isset($json['data']) && is_array($json['data']) ? array_values($json['data']) : [];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getTowns(): array
    {
        return $this->cachedList('geo.towns', 'towns');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getQuarters(): array
    {
        return $this->cachedList('geo.quarters', 'quarters');
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function cachedList(string $key, string $endpoint): array
    {
        $fullKey = "akevas.bff.{$key}";
        $cached = Cache::get($fullKey);
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }

        $response = $this->api->get($endpoint);
        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        $items = [];
        if (array_is_list($response->data)) {
            $items = $response->data;
        } elseif (isset($response->data['data']) && is_array($response->data['data'])) {
            $items = array_values($response->data['data']);
        }

        if (!empty($items)) {
            Cache::put($fullKey, $items, (int) config('akevas.cache.geo_ttl', 3600));
        }

        return $items;
    }
}
