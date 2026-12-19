<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use App\Core\Api\ApiResponse;
use App\Core\Auth\Portal;

class CustomerApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
    ) {}

    /**
     * @return array<string, mixed>|null
     */
    public function currentUser(): ?array
    {
        $response = $this->api->for(Portal::Client)->get('v1/current/user');
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        return is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
    }

    /**
     * @param  array{userName: string, email: string, phone_number: string}  $payload
     */
    public function updateProfile(array $payload): ApiResponse
    {
        return $this->api->for(Portal::Client)->post('v1/update/user', $payload);
    }

    /**
     * Statistiques du tableau de bord client (GET /api/v1/current/stats).
     *
     * @return array<string, mixed>
     */
    public function stats(): array
    {
        $response = $this->api->for(Portal::Client)->get('v1/current/stats');
        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        return is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function listOrders(): array
    {
        $response = $this->api->for(Portal::Client)->get('v1/list/orders');
        if ($response->failed() || !is_array($response->data)) {
            return [];
        }

        if (array_is_list($response->data)) {
            return $response->data;
        }

        return is_array($response->data['data'] ?? null) ? array_values($response->data['data']) : [];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function showOrder(string|int $orderId): ?array
    {
        $response = $this->api->for(Portal::Client)->get('v1/user/show/order/'.rawurlencode((string) $orderId));
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        return is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
    }
}
