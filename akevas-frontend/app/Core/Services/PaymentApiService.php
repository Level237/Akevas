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
}
