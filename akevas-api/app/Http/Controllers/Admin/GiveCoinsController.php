<?php

namespace App\Http\Controllers\Admin;

use App\Models\Shop;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class GiveCoinsController extends Controller
{
    public function giveCoins(Request $request)
    {
        $validated = $request->validate([
            'shopId' => 'required|integer|exists:shops,id',
            'coins' => 'required|integer|min:1|max:1000000',
        ]);

        return DB::transaction(function () use ($validated) {
            $shop = Shop::where('id', $validated['shopId'])->lockForUpdate()->firstOrFail();
            $shop->coins += $validated['coins'];
            $shop->save();

            Payment::create([
                'payment_type' => 'admin_grant',
                'price' => $validated['coins'],
                'payment_of' => 'Attribution admin de coins (admin #' . Auth::guard('api')->id() . ')',
                'user_id' => $shop->user_id,
                'status' => 'completed',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Coins attribués avec succès.',
                'coins' => $shop->coins,
            ]);
        });
    }
}
