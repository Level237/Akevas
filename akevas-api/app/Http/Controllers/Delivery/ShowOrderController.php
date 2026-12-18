<?php

namespace App\Http\Controllers\Delivery;

use App\Models\Order;
use App\Models\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Resources\PaymentResource;

class ShowOrderController extends Controller
{
    public function showOrder($id)
    {
        $delivery = Auth::guard('api')->user();
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Commande introuvable.'], 404);
        }

        // Un livreur ne peut voir que les commandes disponibles (non prises) ou celles qui lui sont assignées
        $isAssignedToMe = $delivery->processOrders()->where('orders.id', $order->id)->exists();
        if ((int) $order->isTake === 1 && !$isAssignedToMe) {
            return response()->json(['message' => 'Accès refusé à cette commande.'], 403);
        }

        $payment = Payment::where('order_id', $order->id)->first();
        if (!$payment) {
            return response()->json(['message' => 'Paiement introuvable.'], 404);
        }

        return response()->json(PaymentResource::make($payment));
    }
}
