<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use App\Core\Api\ApiResponse;
use App\Core\Auth\Portal;
use App\Core\Support\OrderNormalizer;
use App\Core\Support\ProductNormalizer;
use Illuminate\Http\UploadedFile;

class SellerApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
    ) {}

    private function client(): AkevasApiClient
    {
        return $this->api->for(Portal::Seller);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getSubscriptions(): array
    {
        $response = $this->api->get('list/subscriptions');

        return $this->extractList($response);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int, UploadedFile|null>|null>  $files
     */
    public function createSeller(array $fields, array $files = []): ApiResponse
    {
        return $this->api->withTimeout(60)->postMultipart('create/seller', $fields, $files);
    }

    public function checkEmailAndPhone(string $email, string $phone): ApiResponse
    {
        return $this->api->post('check/email-and-phone-number', [
            'email' => $email,
            'phone' => $phone,
        ]);
    }

    public function checkShopStatus(string $email): ApiResponse
    {
        return $this->api->post('check/shop/status', [
            'email' => $email,
        ]);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getCategoryByGender(string|int $genderId): array
    {
        $response = $this->api->get("get/category/by-gender/{$genderId}");
        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        if (isset($response->data['categories']) && is_array($response->data['categories'])) {
            return array_values(array_filter($response->data['categories'], 'is_array'));
        }

        return $this->extractList($response);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function currentSeller(): ?array
    {
        $response = $this->client()->get('v1/current/seller');
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        $data = $response->data;
        if (isset($data['shop']) && is_array($data['shop'])) {
            return $data;
        }

        return isset($data['data']) && is_array($data['data']) ? $data['data'] : $data;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getProducts(): array
    {
        $response = $this->client()->get('v1/seller/products');

        return ProductNormalizer::normalizeList($this->extractList($response));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getTrashProducts(): array
    {
        $response = $this->client()->get('v1/trash/products');

        return ProductNormalizer::normalizeList($this->extractList($response));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getRejectedProducts(): array
    {
        $response = $this->client()->get('v1/reject/products');

        return ProductNormalizer::normalizeList($this->extractList($response));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getEditProduct(string $url): ?array
    {
        $response = $this->client()->get('v1/seller/edit/product/'.rawurlencode($url));
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        $data = $response->data;
        if (isset($data['product']) && is_array($data['product'])) {
            $data['product'] = ProductNormalizer::normalize($data['product']);

            return $data;
        }

        return ProductNormalizer::normalize($data);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function addProduct(array $fields, array $files = []): ApiResponse
    {
        return $this->client()->withTimeout(60)->postMultipart('v1/seller/products', $fields, $files);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function updateProduct(string|int $id, array $fields, array $files = []): ApiResponse
    {
        $fields['_method'] = 'PUT';

        return $this->client()->withTimeout(60)->postMultipart("v1/seller/products/{$id}", $fields, $files);
    }

    public function putInTrash(string|int $id): ApiResponse
    {
        return $this->client()->post("v1/put/in/trash/{$id}");
    }

    public function restoreProduct(string|int $id): ApiResponse
    {
        return $this->client()->post("v1/restore/product/{$id}");
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getOrders(): array
    {
        $response = $this->client()->get('v1/seller/orders');

        return OrderNormalizer::normalizeList($this->extractList($response));
    }

    /**
     * @return array<string, mixed>|null
     */
    public function showOrder(string|int $id): ?array
    {
        $response = $this->client()->get("v1/seller/order/{$id}");
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        return OrderNormalizer::normalize($response->data);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function updateShop(array $fields, array $files = []): ApiResponse
    {
        return $this->client()->withTimeout(45)->postMultipart('v1/update/seller', $fields, $files);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function updateDocs(array $fields, array $files = []): ApiResponse
    {
        return $this->client()->withTimeout(45)->postMultipart('v1/update/docs', $fields, $files);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function updateCategories(array $payload): ApiResponse
    {
        return $this->client()->post('v1/update/categories', $payload);
    }

    /**
     * @param  array<string, mixed>  $fields
     * @param  array<string, UploadedFile|array<int|string, UploadedFile|null>|null>  $files
     */
    public function updateImages(array $fields, array $files = []): ApiResponse
    {
        return $this->client()->withTimeout(45)->postMultipart('v1/update/images', $fields, $files);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function boostShop(array $payload): ApiResponse
    {
        return $this->client()->post('v1/boost/shop', $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function boostProduct(array $payload): ApiResponse
    {
        return $this->client()->post('v1/boost/product', $payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function initCoinPayment(array $payload): ApiResponse
    {
        return $this->client()->post('v1/init/payment/coins', $payload);
    }

    public function verifyCoinPayinStatus(string $transactionRef): ApiResponse
    {
        return $this->api->post('status/payin/coins', [
            'transaction_ref' => $transactionRef,
            'reference' => $transactionRef,
        ]);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getTicketCoin(string $ref): ?array
    {
        $response = $this->client()->get('v1/show/payment/coins/'.rawurlencode($ref));
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        return $response->data;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getShopReviews(string|int $shopId): array
    {
        $response = $this->api->get("list/reviews/shop/{$shopId}");

        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getNotifications(): array
    {
        $response = $this->client()->get('v1/seller/notifications');

        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getRecentNotifications(): array
    {
        $response = $this->client()->get('v1/seller/recents/notifications');

        return $this->extractList($response);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getNotification(string|int $id): ?array
    {
        $response = $this->client()->get("v1/seller/get/notification/{$id}");
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        return $response->data;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getCategoriesByGender(string|int $genderId): array
    {
        $response = $this->api->get("category/gender/{$genderId}");

        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getAllCategories(): array
    {
        $response = $this->api->get('categories');

        return $this->extractList($response);
    }

    /**
     * @param  list<int|string>  $categoryIds
     * @return list<array<string, mixed>>
     */
    public function getSubCategories(array $categoryIds, int|string $genderId): array
    {
        $ids = array_values(array_filter(array_map('intval', $categoryIds), fn (int $id) => $id > 0));
        if (empty($ids) || (int) $genderId <= 0) {
            return [];
        }

        $response = $this->api->get('get/sub-categories/'.implode(',', $ids).'/'.$genderId);
        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        if (isset($response->data['categories']) && is_array($response->data['categories'])) {
            return array_values(array_filter($response->data['categories'], 'is_array'));
        }

        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getAttributeValues(int|string $attributeId = 1): array
    {
        $response = $this->api->get("attributes/value/{$attributeId}");

        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getAttributeByCategory(): array
    {
        $response = $this->api->get('categories/attributes');

        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function getAttributeValueByGroup(int|string $attributeId): array
    {
        if ((int) $attributeId <= 0) {
            return [];
        }

        $response = $this->api->get("attributes/value/by/group/{$attributeId}");

        return $this->extractList($response);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function extractList(ApiResponse $response): array
    {
        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        if (array_is_list($response->data)) {
            return array_values(array_filter($response->data, 'is_array'));
        }

        foreach (['data', 'products', 'orders', 'reviews', 'notifications', 'subscriptions'] as $key) {
            if (isset($response->data[$key]) && is_array($response->data[$key])) {
                return array_values(array_filter($response->data[$key], 'is_array'));
            }
        }

        return [];
    }
}
