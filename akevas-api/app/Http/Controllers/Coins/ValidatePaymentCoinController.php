<?php

namespace App\Http\Controllers\Coins;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\Payment\Coolpay\VerifyPayinService;
use App\Services\Payment\ValidatePaymentCoinService;

class ValidatePaymentCoinController extends Controller
{
    public function handle(Request $request)
    {
        $validated = $request->validate([
            'reference' => 'required|string|max:191',
        ]);

        $userId = Auth::guard('api')->id();

        // Vérification obligatoire côté serveur auprès de My-CoolPay
        $verification = (new VerifyPayinService())->verifyCoins($validated['reference'])->getData(true);

        if (($verification['status'] ?? null) !== 'SUCCESS') {
            return response()->json([
                'success' => false,
                'message' => 'Paiement non confirmé par My-CoolPay.',
                'status' => $verification['status'] ?? 'unknown',
            ], 422);
        }

        $verifiedAmount = (int) ($verification['amount'] ?? 0);
        if ($verifiedAmount <= 0) {
            return response()->json([
                'success' => false,
                'message' => 'Montant de transaction invalide.',
            ], 422);
        }

        $credited = (new ValidatePaymentCoinService())->handle($validated['reference'], $verifiedAmount, $userId);

        return response()->json([
            'success' => true,
            'credited' => $credited,
            'amount' => $verifiedAmount,
        ]);
    }
}
