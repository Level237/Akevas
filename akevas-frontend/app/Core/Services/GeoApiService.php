<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use Illuminate\Support\Facades\Cache;

class GeoApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
    ) {}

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
        $ttl = (int) config('akevas.cache.geo_ttl', 3600);

        return Cache::remember("akevas.bff.{$key}", $ttl, function () use ($endpoint): array {
            $response = $this->api->get($endpoint);
            if ($response->failed() || !is_array($response->data)) {
                return [];
            }

            if (array_is_list($response->data)) {
                return $response->data;
            }

            if (isset($response->data['data']) && is_array($response->data['data'])) {
                return array_values($response->data['data']);
            }

            return [];
        });
    }
}
