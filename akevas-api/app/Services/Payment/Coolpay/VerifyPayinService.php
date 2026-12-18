<?php

namespace App\Services\Payment\Coolpay;

use Illuminate\Support\Facades\Http;

class VerifyPayinService
{
    public function verify(string $transaction_ref)
    {
        $publicKey = config('services.coolpay.public_key');
        $url = "https://my-coolpay.com/api/{$publicKey}/checkStatus/{$transaction_ref}";

        $response = Http::acceptJson()->get($url);
        $responseData = json_decode($response);

        return response()->json([
            'status' => $responseData->transaction_status ?? null,
            'amount' => $responseData->transaction_amount ?? null,
        ]);
    }

    public function verifyCoins(string $transaction_ref)
    {
        $publicKey = config('services.coolpay.coins_public_key');
        $url = "https://my-coolpay.com/api/{$publicKey}/checkStatus/{$transaction_ref}";

        $response = Http::acceptJson()->get($url);
        $responseData = json_decode($response);

        return response()->json([
            'status' => $responseData->transaction_status ?? null,
            'amount' => $responseData->transaction_amount ?? null,
        ]);
    }
}