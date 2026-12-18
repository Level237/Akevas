<?php

namespace App\Http\Controllers\Delivery;

use App\Models\User;
use App\Models\Order;
use App\Notifications\Customer\OrderCompletedNotification;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class OrderCompletedController extends Controller
{
    public function orderCompleted($order_id, $duration)
    {
        $delivery = Auth::guard('api')->user();

        // Vérifier que cette commande est bien assignée à ce livreur (anti-IDOR)
        if (!$delivery->processOrders()->where('orders.id', $order_id)->exists()) {
            return response()->json(['message' => 'Commande introuvable ou non assignée à ce livreur.'], 403);
        }

        $order = Order::with('user')->find($order_id);

        if (!$order) {
            return response()->json(['message' => 'Commande non trouvée'], 404);
        }

        $order->status = 2; // 2 = Completed
        $order->duration_of_delivery = $duration;
        $order->save();

        if ($order->user && $order->user->expo_push_token) {
            $order->user->notify(new OrderCompletedNotification($order));
        }

        return response()->json([
            'success' => true,
            'message' => 'Order completed successfully',
            'data' => $order,
        ]);
    }

    public function cancelOrder($order_id)
    {
        $delivery = Auth::guard('api')->user();

        if (!$delivery->processOrders()->where('orders.id', $order_id)->exists()) {
            return response()->json(['message' => 'Commande introuvable ou non assignée à ce livreur.'], 403);
        }

        $order = Order::findOrFail($order_id);
        $order->status = '0';
        $order->isTake = 0;
        $order->save();
        $delivery->processOrders()->detach($order_id);

        return response()->json(['message' => 'Order cancelled']);
    }
}
