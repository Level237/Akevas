<?php
namespace App\Services\Payment\Verify;
use App\Models\Payment;
use Illuminate\Support\Facades\Http;

class HandleVerifyPaymentNotchpay{

    public function verify($ref){

        $payment = Payment::where('transaction_ref', $ref)->first();

        if ($payment) {
            return response()->json([
                'status' => 'success',
                'coins' => $payment->price,
            ]);
        }

         // S’il n’existe pas dans ta base, tu peux vérifier via NotchPay directement (optionnel)
         try {
            $url = "https://api.notchpay.co/payments/".$ref;
                  
        $response = Http::acceptJson()->withHeaders([
                'Authorization' => config('services.notchpay.api_key') ?: env('NOTCHPAY_API_KEY'),
            ])->get($url);
            $responseData = json_decode($response);
            $transaction = $responseData->transaction ?? null;

            if (!$transaction) {
                return response()->json(['status' => 'error', 'message' => 'Transaction introuvable'], 404);
            }

            if ($transaction->status === 'failed' || $transaction->status === 'canceled' || $transaction->status === 'abandoned') {
                return response()->json(['status' => 'failed']);
            }

            if ($transaction->status === 'pending') {
                return response()->json(['status' => 'pending']);
            }

            if ($transaction->status === 'complete') {
                return response()->json([
                    'status' => 'complete',
                    'amount' => $transaction->amount ?? null,
                    'currency' => $transaction->currency ?? null,
                    'merchant_reference' => $transaction->merchant_reference ?? null,
                ]);
            }

            return response()->json(['status' => 'pending']);
        } catch (\Exception $e) {
            return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}