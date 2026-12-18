<?php

namespace App\Http\Controllers\Coins;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Jobs\PaymentProcessingCoinsJob;

class InitPaymentController extends Controller
{
    public function payin(Request $request)
    {
        $validated = $request->validate([
            'paymentPhone' => 'required|string|max:30',
            'payinAmount' => 'required|integer|min:100|max:5000000',
        ]);

        try {
            $userId = Auth::guard('api')->id();
            $publicKey = config('services.coolpay.coins_public_key');
            $url = "https://my-coolpay.com/api/{$publicKey}/payin";

            $response = Http::acceptJson()->withBody(
                json_encode([
                    'customer_phone_number' => $validated['paymentPhone'],
                    'transaction_amount' => $validated['payinAmount'],
                ])
            )->post($url);

            $responseData = json_decode($response);

            if (isset($responseData->message) && $responseData->message == 'Le solde du compte du payeur est insuffisant.') {
                return response()->json([
                    'status' => 'low',
                    'message' => 'Le solde du compte du payeur est insuffisant.',
                ]);
            }

            if (empty($responseData->transaction_ref)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Impossible d\'initier le paiement CoolPay.',
                ], 502);
            }

            PaymentProcessingCoinsJob::dispatch($validated['payinAmount'], $userId, $responseData->transaction_ref);

            return response()->json([
                'status' => $responseData->status,
                'message' => 'Payment initiated',
                'reference' => $responseData->transaction_ref,
                'statusCharge' => $responseData->action,
            ]);
        } catch (\Exception $e) {
            Log::error('Coins InitPaymentController failed: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Erreur lors de l\'initiation du paiement.'], 500);
        }
    }

    public function checkStatusCoins(Request $request)
    {
        $validated = $request->validate([
            'transaction_ref' => 'required|string|max:191',
        ]);

        $publicKey = config('services.coolpay.coins_public_key');
        $url = "https://my-coolpay.com/api/{$publicKey}/checkStatus/{$validated['transaction_ref']}";

        $response = Http::acceptJson()->get($url);
        $responseData = json_decode($response);

        return response()->json(['status' => $responseData->transaction_status ?? 'UNKNOWN']);
    }
}