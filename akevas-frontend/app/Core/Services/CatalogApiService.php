<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use App\Core\Auth\Portal;
use Illuminate\Support\Facades\Cache;

class CatalogApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
    ) {}

    /**
     * @return list<array<string, mixed>>
     */
    public function getHomeShops(): array
    {
        return $this->cachedList('home.shops', 'home/shops');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getHomeProducts(): array
    {
        return $this->cachedList('home.products', 'home/products');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getRootCategories(): array
    {
        return $this->cachedList('home.categories.root', 'categories/with-parent-id-null');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getProfileShops(): array
    {
        return $this->cachedList('home.shops.profiles', 'get/profile/shop');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getGenders(): array
    {
        return $this->cachedList('catalog.genders', 'all/genders');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getProductDetail(string $productUrl): ?array
    {
        $ttl = (int) config('akevas.cache.catalog_ttl', 120);

        return Cache::remember("akevas.bff.product.detail.{$productUrl}", $ttl, function () use ($productUrl): ?array {
            $response = $this->api->get('product/detail/'.rawurlencode($productUrl));

            if ($response->failed() || !is_array($response->data)) {
                return null;
            }

            if (isset($response->data['data']) && is_array($response->data['data'])) {
                return $response->data['data'];
            }

            return $response->data;
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getSimilarProducts(string $productId): array
    {
        return $this->cachedList("product.similar.{$productId}", 'similar/products/'.rawurlencode($productId));
    }

    public function postProductReview(string $productId, int $rating, string $comment): \App\Core\Api\ApiResponse
    {
        return $this->api->for(Portal::Client)->post('v1/make/comment/product/'.rawurlencode($productId), [
            'rating' => $rating,
            'comment' => $comment,
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{items: list<array<string, mixed>>, meta: array<string, mixed>}
     */
    public function getAllProducts(array $filters = []): array
    {
        $response = $this->api->get('all/products', array_filter($filters, fn ($v) => $v !== null && $v !== ''));

        return $this->extractPaginated($response);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCategoryByUrl(string $url): ?array
    {
        $ttl = (int) config('akevas.cache.catalog_ttl', 120);

        return Cache::remember("akevas.bff.category.url.{$url}", $ttl, function () use ($url): ?array {
            $response = $this->api->get('category/by-url/'.rawurlencode($url));
            if ($response->failed() || !is_array($response->data)) {
                return null;
            }

            return is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array{items: list<array<string, mixed>>, meta: array<string, mixed>}
     */
    public function getProductsByCategory(string $url, array $filters = []): array
    {
        $response = $this->api->get(
            'product/by-category/'.rawurlencode($url),
            array_filter($filters, fn ($v) => $v !== null && $v !== ''),
        );

        return $this->extractPaginated($response);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getGenderWithCategories(string|int $genderId): ?array
    {
        $ttl = (int) config('akevas.cache.catalog_ttl', 120);

        return Cache::remember("akevas.bff.gender.{$genderId}", $ttl, function () use ($genderId): ?array {
            $response = $this->api->get('current/gender/categories/'.rawurlencode((string) $genderId));
            if ($response->failed() || !is_array($response->data)) {
                return null;
            }

            return is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getShopsByGender(string|int $genderId): array
    {
        return $this->cachedList("shops.gender.{$genderId}", 'home/shops/'.rawurlencode((string) $genderId));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getAllShops(): array
    {
        return $this->cachedList('shops.all', 'all/shops');
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getShopDetail(string|int $shopId): ?array
    {
        $ttl = (int) config('akevas.cache.catalog_ttl', 120);

        return Cache::remember("akevas.bff.shop.{$shopId}", $ttl, function () use ($shopId): ?array {
            $response = $this->api->get('shop/'.rawurlencode((string) $shopId));
            if ($response->failed() || !is_array($response->data)) {
                return null;
            }

            return is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
        });
    }

    /**
     * @return array{items: list<array<string, mixed>>, meta: array<string, mixed>}
     */
    private function extractPaginated(\App\Core\Api\ApiResponse $response): array
    {
        if ($response->failed() || !is_array($response->data)) {
            return ['items' => [], 'meta' => []];
        }

        if (array_is_list($response->data)) {
            return ['items' => $response->data, 'meta' => []];
        }

        $items = is_array($response->data['data'] ?? null) ? array_values($response->data['data']) : [];
        $meta = is_array($response->data['meta'] ?? null) ? $response->data['meta'] : [
            'current_page' => $response->data['current_page'] ?? 1,
            'last_page' => $response->data['last_page'] ?? 1,
            'total' => $response->data['total'] ?? count($items),
        ];

        return ['items' => $items, 'meta' => $meta];
    }

    /**
     * @return array{products: list<array<string, mixed>>, shops: list<array<string, mixed>>}
     */
    public function search(string $query): array
    {
        $clean = trim($query);
        if (mb_strlen($clean) < 2) {
            return ['products' => [], 'shops' => []];
        }

        $response = $this->api->for(Portal::Client)->get('search/'.rawurlencode($clean).'/0');

        if ($response->failed() || !is_array($response->data)) {
            return ['products' => [], 'shops' => []];
        }

        return [
            'products' => is_array($response->data['products'] ?? null) ? array_values($response->data['products']) : [],
            'shops' => is_array($response->data['shops'] ?? null) ? array_values($response->data['shops']) : [],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function cachedList(string $cacheKey, string $endpoint): array
    {
        $fullKey = "akevas.bff.{$cacheKey}";
        $cached = Cache::get($fullKey);
        if (is_array($cached)) {
            return $cached;
        }

        $response = $this->api->get($endpoint);
        if ($response->failed() || !is_array($response->data)) {
            // Ne jamais mettre en cache une réponse API en erreur
            return [];
        }

        $items = [];
        if (array_is_list($response->data)) {
            $items = $response->data;
        } elseif (isset($response->data['data']) && is_array($response->data['data'])) {
            $items = array_values($response->data['data']);
        }

        if (!empty($items)) {
            Cache::put($fullKey, $items, (int) config('akevas.cache.catalog_ttl', 120));
        }

        return $items;
    }
}
