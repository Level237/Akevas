<?php

namespace App\Core\Services;

use App\Core\Api\AkevasApiClient;
use App\Core\Api\ApiResponse;
use App\Core\Auth\Portal;

class PaymentApiService
{
    public function __construct(
        private readonly AkevasApiClient $api,
    ) {}

    /**
     * Initie un paiement Mobile Money via My-CoolPay (montant recalculé côté serveur par akevas-api).
     *
     * @param  array<string, mixed>  $payload
     */
    public function initCoolpayProductPayin(array $payload): ApiResponse
    {
        return $this->api->for(Portal::Client)->post('v1/payin', $payload);
    }

    /**
     * Vérifie le statut d'une transaction My-CoolPay auprès de akevas-api.
     */
    public function checkCoolpayStatus(string $transactionRef): ApiResponse
    {
        return $this->api->post('status/payin', [
            'transaction_ref' => $transactionRef,
        ]);
    }

    /**
     * Récupère les détails d'un paiement / reçu par référence (GET /api/v1/show/payment/{ref}).
     *
     * @return array<string, mixed>|null
     */
    public function showPaymentByReference(string $ref): ?array
    {
        $response = $this->api->for(Portal::Client)->get('v1/show/payment/'.rawurlencode($ref));
        if ($response->failed() || !is_array($response->data)) {
            return null;
        }

        $data = is_array($response->data['data'] ?? null) ? $response->data['data'] : $response->data;
        if (empty($data) || (int) ($data['code'] ?? 200) === 404) {
            return null;
        }

        return $data;
    }
}
