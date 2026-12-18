<?php

namespace App\Http\Controllers\Coins;

use App\Models\Shop;
use App\Models\User;
use NotchPay\NotchPay;
use App\Models\Payment;
use Illuminate\Http\Request;


use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Services\Payment\ValidatePaymentProductService;
use App\Services\Payment\Verify\HandleVerifyPaymentNotchpay;


class HandleWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        $webhookSecret = config('services.notchpay.webhook_secret') ?: env('NOTCHPAY_WEBHOOK_SECRET');
        $signature = $request->header('x-notch-signature');

        if ($webhookSecret) {
            $computed = hash_hmac('sha256', $request->getContent(), $webhookSecret);
            if (!$signature || !hash_equals($computed, $signature)) {
                Log::warning('Webhook NotchPay signature invalide', ['ip' => $request->ip()]);
                return response()->json(['error' => 'Invalid signature'], 403);
            }
        }

        NotchPay::setApiKey(config('services.notchpay.api_key') ?: env('NOTCHPAY_API_KEY'));
        $payload = $request->input('data', []);
        $reference = $payload['reference'] ?? null;
        $type = $payload['type'] ?? null;
        $merchant_reference = $payload['merchant_reference'] ?? null;

        if (!$reference || !$merchant_reference) {
            return response()->json(['error' => 'Invalid payload'], 422);
        }

        try {
            $paymentStatus = (new HandleVerifyPaymentNotchpay())->verify($reference)->getData(true);
            $responseStatus = $paymentStatus['status'] ?? null;

            if ($type === 'coins' && $responseStatus === 'complete') {
                $verifiedAmount = (int) ($paymentStatus['amount'] ?? 0);
                $userId = (int) explode('-', $merchant_reference)[0];
                $user = User::find($userId);

                if (!$user || $verifiedAmount <= 0) {
                    return response()->json(['error' => 'User or amount invalid'], 404);
                }

                (new \App\Services\Payment\ValidatePaymentCoinService())->handle($reference, $verifiedAmount, $user->id);
            } elseif ($type === 'product') {
                $hasVariation = $payload['hasVariation'] ?? false;
                $productVariationId = $payload['productVariationId'] ?? null;
                $attributeVariationId = $payload['attributeVariationId'] ?? null;
                $productsPayments = $payload['productsPayments'] ?? null;
                $shipping = $payload['shippingData'] ?? 0;
                $quarter_delivery = $payload['quarter_delivery'] ?? null;
                $address = $payload['address'] ?? null;
                $quantity = $payload['quantity'] ?? 1;
                $price = $paymentStatus['amount'] ?? ($payload['amount'] ?? 0);
                $productId = $payload['productId'] ?? null;

                (new ValidatePaymentProductService())->validatePaymentProduct(
                    $responseStatus,
                    $reference,
                    $merchant_reference,
                    $productsPayments,
                    $hasVariation,
                    $productVariationId,
                    $attributeVariationId,
                    $quantity,
                    $price,
                    $quarter_delivery,
                    $address,
                    $shipping,
                    $productId
                );
            }

            return response()->json(['message' => 'OK']);
        } catch (\Exception $e) {
            Log::error('Webhook NotchPay failed', ['error' => $e->getMessage()]);
            return response()->json(['error' => 'server error'], 500);
        }
    }
}
