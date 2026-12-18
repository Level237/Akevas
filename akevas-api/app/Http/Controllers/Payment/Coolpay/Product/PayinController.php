<?php

namespace App\Http\Controllers\Payment\Coolpay\Product;

use Illuminate\Http\Request;
use App\Jobs\PaymentProcessingJob;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Services\Payment\OrderAmountCalculatorService;

class PayinController extends Controller
{
    public function payin(Request $request)
    {
        $request->validate([
            'paymentPhone' => 'required|string|max:30',
        ]);

        try {
            $userId = Auth::guard('api')->id();

            // Recalcul autoritaire du montant côté serveur depuis la base de données
            $calculated = (new OrderAmountCalculatorService())->calculate($request->all());
            $verifiedAmount = $calculated['total'];

            $publicKey = config('services.coolpay.public_key');
            $url = "https://my-coolpay.com/api/{$publicKey}/payin";

            $response = Http::acceptJson()->withBody(
                json_encode([
                    'customer_phone_number' => $request->paymentPhone,
                    'transaction_amount' => $verifiedAmount,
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

            // Remplacer le montant du payload par le montant vérifié côté serveur avant le dispatch
            $sanitizedPayload = array_merge($request->all(), [
                'amount' => $verifiedAmount,
                'payinAmount' => $verifiedAmount,
                'shipping' => $calculated['shipping'],
            ]);

            PaymentProcessingJob::dispatch($sanitizedPayload, $userId, $responseData->transaction_ref);

            return response()->json([
                'status' => $responseData->status,
                'message' => 'Payment initiated',
                'reference' => $responseData->transaction_ref,
                'statusCharge' => $responseData->action,
                'verified_amount' => $verifiedAmount,
            ]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            Log::error('PayinController: payin failed', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => 'Erreur lors de l\'initiation du paiement.'], 500);
        }
    }
}
