<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use App\Core\Auth\Portal;
use App\Core\Support\ProductNormalizer;
use Illuminate\Http\Client\Pool;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class CatalogApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
    ) {}

    /**
     * Charge les 5 blocs de la page d'accueil EN PARALLÈLE (Http::pool) avec cache Stale-While-Revalidate.
     *
     * @return array{
     *   genders: list<array<string, mixed>>,
     *   profileShops: list<array<string, mixed>>,
     *   shops: list<array<string, mixed>>,
     *   products: list<array<string, mixed>>,
     *   categories: list<array<string, mixed>>
     * }
     */
    public function getHomepageBundle(): array
    {
        $ttl = (int) config('akevas.cache.catalog_ttl', 300);
        $staleTtl = max($ttl * 3, 900);

        $bundle = Cache::get('akevas.bff.homepage.bundle');
        if (is_array($bundle)) {
            return $bundle;
        }

        $baseUrl = config('akevas.api.base_url');
        $verifySsl = (bool) config('akevas.api.verify_ssl', true);
        $timeout = (int) config('akevas.api.timeout', 15);
        $connectTimeout = (int) config('akevas.api.connect_timeout', 5);

        $responses = Http::pool(fn (Pool $pool) => [
            $pool->as('genders')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/all/genders"),
            $pool->as('profileShops')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/get/profile/shop"),
            $pool->as('shops')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/home/shops"),
            $pool->as('products')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/home/products"),
            $pool->as('categories')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/categories/with-parent-id-null"),
        ]);

        $result = [
            'genders' => $this->extractPoolList($responses['genders'] ?? null),
            'profileShops' => $this->extractPoolList($responses['profileShops'] ?? null),
            'shops' => $this->extractPoolList($responses['shops'] ?? null),
            'products' => ProductNormalizer::normalizeList($this->extractPoolList($responses['products'] ?? null)),
            'categories' => $this->extractPoolList($responses['categories'] ?? null),
        ];

        // Mettre en cache individuellement les listes non vides pour accélérer toutes les autres pages
        $cacheMap = [
            'catalog.genders' => $result['genders'],
            'home.shops.profiles' => $result['profileShops'],
            'home.shops' => $result['shops'],
            'home.products' => $result['products'],
            'home.categories.root' => $result['categories'],
        ];

        $hasAnyData = false;
        foreach ($cacheMap as $key => $list) {
            if (!empty($list)) {
                $hasAnyData = true;
                Cache::put("akevas.bff.{$key}", $list, $staleTtl);
            }
        }

        if ($hasAnyData) {
            Cache::put('akevas.bff.homepage.bundle', $result, $ttl);
        }

        return $result;
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function extractPoolList(mixed $response): array
    {
        if (!$response instanceof \Illuminate\Http\Client\Response || !$response->successful()) {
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
    public function getHomeShops(): array
    {
        return $this->cachedList('home.shops', 'home/shops');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getHomeProducts(): array
    {
        return ProductNormalizer::normalizeList($this->cachedList('home.products', 'home/products'));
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
                return ProductNormalizer::normalize($response->data['data']);
            }

            return ProductNormalizer::normalize($response->data);
        });
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getSimilarProducts(string $productId): array
    {
        return ProductNormalizer::normalizeList($this->cachedList("product.similar.{$productId}", 'similar/products/'.rawurlencode($productId)));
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
     * Charge les sous-catégories groupées par genre pour le MegaMenu desktop
     * depuis GET /api/category/gender/{id}[?gender={genderId}].
     *
     * @return array<string, mixed>
     */
    public function getCategoryChildren(string|int $categoryId, ?int $genderId = null): array
    {
        $suffix = $genderId !== null && $genderId !== 4 ? "g{$genderId}" : 'all';
        $cacheKey = "akevas.bff.category.children.{$categoryId}.{$suffix}";

        $cached = Cache::get($cacheKey);
        if (is_array($cached)) {
            return $cached;
        }

        $query = ($genderId !== null && $genderId !== 4) ? ['gender' => $genderId] : [];
        $response = $this->api->get('category/gender/'.rawurlencode((string) $categoryId), $query);

        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        $data = is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
        if (!is_array($data)) {
            return [];
        }

        if (!empty($data)) {
            Cache::put($cacheKey, $data, 900);
        }

        return $data;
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
     * Charge la page complète d'un genre (profil, description, boutiques, produits, catégories)
     * depuis GET /api/current/gender/{id}.
     *
     * @return array<string, mixed>|null
     */
    public function getCurrentGender(string|int $genderId): ?array
    {
        $cacheKey = "akevas.bff.gender.full.{$genderId}";
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && !empty($cached)) {
            return $cached;
        }

        $response = $this->api->get('current/gender/'.rawurlencode((string) $genderId));
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        $data = is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
        if (!is_array($data) || empty($data)) {
            return null;
        }

        if (isset($data['products']) && is_array($data['products'])) {
            $data['products'] = ProductNormalizer::normalizeList(array_values($data['products']));
        } else {
            $data['products'] = [];
        }

        $data['shops'] = isset($data['shops']) && is_array($data['shops']) ? array_values($data['shops']) : [];
        $data['categories'] = isset($data['categories']) && is_array($data['categories']) ? array_values($data['categories']) : [];

        Cache::put($cacheKey, $data, (int) config('akevas.cache.catalog_ttl', 300));

        return $data;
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
     * Charge les boutiques paginées depuis GET /api/all/shops?page={page}.
     *
     * @return array{items: list<array<string, mixed>>, meta: array<string, mixed>}
     */
    public function getPaginatedShops(int $page = 1): array
    {
        $page = max(1, $page);
        $cacheKey = "akevas.bff.shops.page.{$page}";
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && !empty($cached['items'])) {
            return $cached;
        }

        $response = $this->api->get('all/shops', ['page' => $page]);
        if ($response->failed() || !is_array($response->data)) {
            return ['items' => [], 'meta' => ['current_page' => $page, 'last_page' => 1, 'total' => 0]];
        }

        if (array_is_list($response->data)) {
            $result = [
                'items' => $response->data,
                'meta' => ['current_page' => $page, 'last_page' => 1, 'total' => count($response->data)],
            ];
        } else {
            $items = is_array($response->data['data'] ?? null) ? array_values($response->data['data']) : [];
            $meta = is_array($response->data['meta'] ?? null) ? $response->data['meta'] : [
                'current_page' => (int) ($response->data['current_page'] ?? $page),
                'last_page' => (int) ($response->data['last_page'] ?? 1),
                'total' => (int) ($response->data['total'] ?? count($items)),
            ];
            $result = ['items' => $items, 'meta' => $meta];
        }

        if (!empty($result['items'])) {
            Cache::put($cacheKey, $result, (int) config('akevas.cache.catalog_ttl', 300));
        }

        return $result;
    }

    /**
     * Charge en parallèle les détails d'une boutique, ses avis et son nombre de ventes.
     *
     * @return array{shop: array<string, mixed>|null, reviews: list<array<string, mixed>>, salesCount: int}
     */
    public function getShopPageBundle(string|int $shopId): array
    {
        $cacheKey = "akevas.bff.shop.bundle.{$shopId}";
        $cached = Cache::get($cacheKey);
        if (is_array($cached) && !empty($cached['shop'])) {
            return $cached;
        }

        $baseUrl = config('akevas.api.base_url');
        $verifySsl = (bool) config('akevas.api.verify_ssl', true);
        $timeout = (int) config('akevas.api.timeout', 15);
        $connectTimeout = (int) config('akevas.api.connect_timeout', 5);
        $encodedId = rawurlencode((string) $shopId);

        $responses = Http::pool(fn (Pool $pool) => [
            $pool->as('shop')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/shop/{$encodedId}"),
            $pool->as('reviews')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/list/reviews/shop/{$encodedId}"),
            $pool->as('sales')->acceptJson()->withOptions(['verify' => $verifySsl])->timeout($timeout)->connectTimeout($connectTimeout)->get("{$baseUrl}/get/sales/{$encodedId}"),
        ]);

        $shop = null;
        $shopRes = $responses['shop'] ?? null;
        if ($shopRes instanceof \Illuminate\Http\Client\Response && $shopRes->successful()) {
            $json = $shopRes->json();
            if (is_array($json)) {
                $raw = is_array($json['data'] ?? null) ? $json['data'] : $json;

                // GET /api/shop/{id} retourne un SellerResource avec les données boutique sous la clé imbriquée `shop`
                if (isset($raw['shop']) && is_array($raw['shop'])) {
                    $shop = array_merge([
                        'seller_id' => $raw['id'] ?? null,
                        'isSeller' => $raw['isSeller'] ?? 1,
                        'created_at' => $raw['created_at'] ?? null,
                    ], $raw['shop']);
                } else {
                    $shop = $raw;
                }

                if (isset($shop['products']) && is_array($shop['products'])) {
                    $shop['products'] = ProductNormalizer::normalizeList(array_values($shop['products']));
                }
            }
        }

        $reviews = $this->extractPoolList($responses['reviews'] ?? null);

        $salesCount = 0;
        $salesRes = $responses['sales'] ?? null;
        if ($salesRes instanceof \Illuminate\Http\Client\Response && $salesRes->successful()) {
            $salesBody = $salesRes->json();
            $salesCount = is_numeric($salesBody) ? (int) $salesBody : (int) ($salesBody['sales'] ?? $salesBody['count'] ?? 0);
        }

        $bundle = [
            'shop' => $shop,
            'reviews' => $reviews,
            'salesCount' => $salesCount,
        ];

        if ($shop !== null) {
            Cache::put($cacheKey, $bundle, (int) config('akevas.cache.catalog_ttl', 300));
        }

        return $bundle;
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
            return ['items' => ProductNormalizer::normalizeList($response->data), 'meta' => []];
        }

        $items = is_array($response->data['data'] ?? null) ? array_values($response->data['data']) : [];
        $meta = is_array($response->data['meta'] ?? null) ? $response->data['meta'] : [
            'current_page' => $response->data['current_page'] ?? 1,
            'last_page' => $response->data['last_page'] ?? 1,
            'total' => $response->data['total'] ?? count($items),
        ];

        return ['items' => ProductNormalizer::normalizeList($items), 'meta' => $meta];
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
            'products' => is_array($response->data['products'] ?? null) ? ProductNormalizer::normalizeList(array_values($response->data['products'])) : [],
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
