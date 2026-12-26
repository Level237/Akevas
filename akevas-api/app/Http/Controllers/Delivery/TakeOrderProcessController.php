<?php

namespace App\Http\Controllers\Delivery;

use Carbon\Carbon;
use App\Models\Order;
use App\Notifications\Customer\OrderTakenNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TakeOrderProcessController extends Controller
{
    public function takeOrder($order_id)
    {
        $delivery = Auth::guard('api')->user();

        return DB::transaction(function () use ($delivery, $order_id) {
            $order = Order::where('id', $order_id)->lockForUpdate()->first();

            if (!$order) {
                return response()->json(['message' => 'Commande introuvable.'], 404);
            }

            if ((int) $order->isTake === 1) {
                return response()->json(['message' => 'Cette commande a déjà été prise par un autre livreur.'], 409);
            }

            $order->status = '1';
            $order->isTake = 1;
            $order->save();

            $delivery->processOrders()->syncWithoutDetaching([
                $order->id => ['isAccepted' => true, 'created_at' => Carbon::now()],
            ]);

            $order->load('user');
            if ($order->user) {
                try {
                    $order->user->notify(new OrderTakenNotification($order));
                } catch (\Throwable $e) {
                    Log::warning('OrderTakenNotification failed: ' . $e->getMessage());
                }
            }

            return response()->json(['message' => 'Order accepted']);
        });
    }
}
