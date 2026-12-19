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
