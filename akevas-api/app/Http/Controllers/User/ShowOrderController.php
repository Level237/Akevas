<?php

namespace App\Http\Controllers\User;

use App\Models\Payment;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PaymentResource;

class ShowOrderController extends Controller
{
    public function showOrder($id)
    {
        $userId = Auth::guard('api')->id();
        $payment = Payment::where('order_id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$payment) {
            return response()->json(['message' => 'Commande introuvable ou accès refusé.'], 404);
        }

        return response()->json(PaymentResource::make($payment));
    }
}
