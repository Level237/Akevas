<?php

namespace App\Services\Payment;

use App\Models\Shop;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class ValidatePaymentCoinService
{
    public function handle(string $reference, int|float $amount, int $userId): bool
    {
        if ($amount <= 0) {
            return false;
        }

        return DB::transaction(function () use ($reference, $amount, $userId) {
            if (Payment::where('transaction_ref', $reference)->lockForUpdate()->exists()) {
                return false;
            }

            $shop = Shop::where('user_id', $userId)->lockForUpdate()->first();
            if (!$shop) {
                return false;
            }

            Payment::create([
                'payment_type' => 'coins',
                'price' => $amount,
                'transaction_ref' => $reference,
                'payment_of' => 'coins',
                'user_id' => $userId,
            ]);

            $shop->coins += $amount;
            $shop->save();

            return true;
        });
    }
}