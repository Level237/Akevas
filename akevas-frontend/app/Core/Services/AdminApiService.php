<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use App\Core\Api\ApiResponse;
use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use App\Core\Support\ProductNormalizer;
use Illuminate\Http\Client\Pool;
use Illuminate\Http\Client\Response;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;

class AdminApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
        private readonly PortalSessionManager $sessions,
    ) {}

    private function client(): AkevasApiClient
    {
        return $this->api->for(Portal::Admin);
    }

    /**
     * Charge les 7 endpoints du tableau de bord admin en parallèle via Http::pool().
     *
     * @return array{
     *   activeStats: array<string, mixed>,
     *   sellerStats: array<string, mixed>,
     *   deliveryStats: array<string, mixed>,
     *   recentSellers: list<array<string, mixed>>,
     *   recentDeliveries: list<array<string, mixed>>,
     *   recentProducts: list<array<string, mixed>>,
     *   recentOrders: list<array<string, mixed>>,
     * }
     */
    public function getDashboardBundle(): array
    {
        $baseUrl = rtrim((string) config('akevas.api.base_url'), '/');
        $verifySsl = (bool) config('akevas.api.verify_ssl', true);
        $timeout = (int) config('akevas.api.timeout', 15);
        $connectTimeout = (int) config('akevas.api.connect_timeout', 5);
        $token = $this->sessions->accessToken(Portal::Admin);

        $responses = Http::pool(function (Pool $pool) use ($baseUrl, $verifySsl, $timeout, $connectTimeout, $token): array {
            $make = function (string $key, string $uri) use ($pool, $baseUrl, $verifySsl, $timeout, $connectTimeout, $token) {
                $req = $pool->as($key)
                    ->acceptJson()
                    ->withOptions(['verify' => $verifySsl])
                    ->timeout($timeout)
                    ->connectTimeout($connectTimeout);

                if ($token !== null) {
                    $req = $req->withToken($token);
                }

                return $req->get("{$baseUrl}/{$uri}");
            };

            return [
                $make('activeStats', 'v1/admin/active/stats'),
                $make('sellerStats', 'v1/admin/active/seller/stats'),
                $make('deliveryStats', 'v1/admin/active/delivery/stats'),
                $make('recentSellers', 'v1/recent/sellers'),
                $make('recentDeliveries', 'v1/recent/deliveries'),
                $make('recentProducts', 'v1/recent/products'),
                $make('recentOrders', 'v1/admin/recent/orders'),
            ];
        });

        $recentProducts = ProductNormalizer::normalizeList($this->extractPoolList($responses['recentProducts'] ?? null));

        return [
            'activeStats' => $this->extractPoolObject($responses['activeStats'] ?? null),
            'sellerStats' => $this->extractPoolObject($responses['sellerStats'] ?? null),
            'deliveryStats' => $this->extractPoolObject($responses['deliveryStats'] ?? null),
            'recentSellers' => $this->extractPoolList($responses['recentSellers'] ?? null),
            'recentDeliveries' => $this->extractPoolList($responses['recentDeliveries'] ?? null),
            'recentProducts' => $recentProducts,
            'recentOrders' => $this->extractPoolList($responses['recentOrders'] ?? null),
        ];
    }

    // === Boutiques / Vendeurs ===

    public function getSellersResponse(): ApiResponse
    {
        return $this->client()->withTimeout(45)->get('v1/sellers');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function parseSellers(ApiResponse $response): array
    {
        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getSellers(): array
    {
        return $this->parseSellers($this->getSellersResponse());
    }

    public function getSellerResponse(string|int $id): ApiResponse
    {
        return $this->client()->withTimeout(30)->get('v1/sellers/'.rawurlencode((string) $id));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function parseSeller(ApiResponse $response): ?array
    {
        return $this->extractObject($response);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getSeller(string|int $id): ?array
    {
        return $this->parseSeller($this->getSellerResponse($id));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function confirmOrNotShop(string|int $shopId, array $payload): ApiResponse
    {
        return $this->client()->post('v1/shop/confirm/'.rawurlencode((string) $shopId), $payload);
    }

    public function sendCoinsToShop(string|int $shopId, int $coins): ApiResponse
    {
        return $this->client()->post('v1/give/coins', [
            'shopId' => (string) $shopId,
            'coins' => $coins,
        ]);
    }

    public function getKycDocument(int $userId, string $field): ?Response
    {
        $baseUrl = rtrim((string) config('akevas.api.base_url'), '/');
        $verifySsl = (bool) config('akevas.api.verify_ssl', true);
        $token = $this->sessions->accessToken(Portal::Admin);

        try {
            $request = Http::withOptions(['verify' => $verifySsl])
                ->timeout(15)
                ->connectTimeout((int) config('akevas.api.connect_timeout', 5));

            if ($token !== null) {
                $request = $request->withToken($token);
            }

            $response = $request->get("{$baseUrl}/v1/kyc/document/{$userId}/{$field}");

            return $response->successful() ? $response : null;
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function addShop(array $fields, array $files = []): ApiResponse
    {
        return $this->client()->withTimeout(60)->postMultipart('v1/add/shop', $fields, $files);
    }

    // === Produits ===

    /**
     * @return list<array<string, mixed>>
     */
    public function getProducts(): array
    {
        return ProductNormalizer::normalizeList($this->extractList($this->client()->get('v1/admin/products')));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getProductDetail(string $url): ?array
    {
        $response = $this->api->get('product/detail/'.rawurlencode($url));
        $object = $this->extractObject($response);

        return $object !== null ? ProductNormalizer::normalize($object) : null;
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function togglePublishProduct(string|int $productId, array $payload = []): ApiResponse
    {
        return $this->client()->post("v1/published/product/{$productId}", $payload);
    }

    // === Livreurs ===

    /**
     * @return list<array<string, mixed>>
     */
    public function getDeliveries(): array
    {
        return $this->extractList($this->client()->get('v1/admin/deliveries'));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getDelivery(string|int $id): ?array
    {
        return $this->extractObject($this->client()->get("v1/admin/deliveries/{$id}"));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function confirmOrNotDelivery(string|int $deliveryId, array $payload): ApiResponse
    {
        return $this->client()->post("v1/delivery/confirm/{$deliveryId}", $payload);
    }

    // === Clients ===

    /**
     * @return list<array<string, mixed>>
     */
    public function getCustomers(): array
    {
        return $this->extractList($this->client()->get('v1/admin/customers'));
    }

    // === Commandes ===

    /**
     * @return list<array<string, mixed>>
     */
    public function getOrders(): array
    {
        return $this->extractList($this->client()->get('v1/admin/orders'));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getOrderDetail(string|int $id): ?array
    {
        return $this->extractObject($this->client()->get("v1/admin/order/{$id}"));
    }

    // === Catégories ===

    /**
     * @return list<array<string, mixed>>
     */
    public function getAllCategories(): array
    {
        return $this->extractList($this->client()->get('v1/admin/all/categories'), ['categories', 'data']);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getCategory(string|int $id): ?array
    {
        $obj = $this->extractObject($this->client()->get("v1/admin/category/{$id}"));
        if ($obj === null) {
            return null;
        }

        return isset($obj['category']) && is_array($obj['category']) ? $obj['category'] : $obj;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getParentCategories(): array
    {
        return $this->extractList($this->api->get('categories/with-parent-id-null'));
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function addCategory(array $fields, array $files = []): ApiResponse
    {
        return $this->client()->postMultipart('v1/admin/add/category', $fields, $files);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function updateCategory(string|int $id, array $fields, array $files = []): ApiResponse
    {
        return $this->client()->postMultipart("v1/update/category/{$id}", $fields, $files);
    }

    public function deleteCategory(string|int $id): ApiResponse
    {
        return $this->client()->delete("v1/admin/category/{$id}");
    }

    // === Avis & Feedbacks ===

    /**
     * @return list<array<string, mixed>>
     */
    public function getProductReviews(): array
    {
        return $this->extractList($this->client()->get('v1/admin/reviews'));
    }

    public function moderateProductReview(string|int $reviewId, int $status): ApiResponse
    {
        return $this->client()->post("v1/decline/or/validate/{$reviewId}/{$status}");
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getShopReviews(): array
    {
        return $this->extractList($this->client()->get('v1/admin/list/shop/reviews'));
    }

    public function moderateShopReview(string|int $reviewId, int $status): ApiResponse
    {
        return $this->client()->post("v1/decline/or/validate/shop/review/{$reviewId}/{$status}");
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getFeedbacks(): array
    {
        return $this->extractList($this->client()->get('v1/admin/list/feedbacks'));
    }

    // === Villes & Quartiers ===

    /**
     * @return list<array<string, mixed>>
     */
    public function getTowns(): array
    {
        return $this->extractList($this->client()->get('v1/admin/towns'));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getTown(string|int $id): ?array
    {
        return $this->extractObject($this->client()->get("v1/admin/towns/{$id}"));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function addTown(array $payload): ApiResponse
    {
        return $this->client()->post('v1/admin/towns', $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateTown(string|int $id, array $payload): ApiResponse
    {
        return $this->client()->post("v1/update/town/{$id}", $payload);
    }

    public function deleteTown(string|int $id): ApiResponse
    {
        return $this->client()->delete("v1/admin/towns/{$id}");
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getQuarters(): array
    {
        return $this->extractList($this->client()->get('v1/admin/quarters'));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getQuarter(string|int $id): ?array
    {
        return $this->extractObject($this->client()->get("v1/admin/quarters/{$id}"));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function addQuarter(array $payload): ApiResponse
    {
        return $this->client()->post('v1/admin/quarters', $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateQuarter(string|int $id, array $payload): ApiResponse
    {
        return $this->client()->put("v1/admin/quarters/{$id}", $payload);
    }

    public function deleteQuarter(string|int $id): ApiResponse
    {
        return $this->client()->delete("v1/admin/quarters/{$id}");
    }

    // === Compte Admin ===

    /**
     * @return array<string, mixed>|null
     */
    public function getCurrentUser(): ?array
    {
        return $this->extractObject($this->client()->get('v1/current/user'));
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateUser(array $payload): ApiResponse
    {
        return $this->client()->post('v1/update/user', $payload);
    }

    // === Helpers internes ===

    /**
     * @return array<string, mixed>|null
     */
    private function extractObject(ApiResponse $response): ?array
    {
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        if (isset($response->data['data']) && is_array($response->data['data'])) {
            return $response->data['data'];
        }

        return $response->data;
    }

    /**
     * @param  list<string>  $keys
     * @return list<array<string, mixed>>
     */
    private function extractList(ApiResponse $response, array $keys = ['data', 'categories', 'orders', 'products', 'sellers', 'deliveries', 'customers', 'reviews', 'feedbacks', 'towns', 'quarters']): array
    {
        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        if (array_is_list($response->data)) {
            return array_values(array_filter($response->data, 'is_array'));
        }

        foreach ($keys as $key) {
            if (isset($response->data[$key]) && is_array($response->data[$key])) {
                return array_values(array_filter($response->data[$key], 'is_array'));
            }
        }

        return [];
    }

    /**
     * @return array<string, mixed>
     */
    private function extractPoolObject(mixed $response): array
    {
        if (!$response instanceof Response || !$response->successful()) {
            return [];
        }

        $json = $response->json();
        if (!is_array($json)) {
            return [];
        }

        return (isset($json['data']) && is_array($json['data'])) ? $json['data'] : $json;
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
            return array_values(array_filter($json, 'is_array'));
        }

        foreach (['data', 'orders', 'products', 'sellers', 'deliveries'] as $key) {
            if (isset($json[$key]) && is_array($json[$key])) {
                return array_values(array_filter($json[$key], 'is_array'));
            }
        }

        return [];
    }
}
