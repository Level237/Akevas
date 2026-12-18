<?php

namespace App\Http\Controllers\Payment\Coolpay\Shop;

use App\Events\MakePaymentEvent;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Shop;
use App\Models\Subscription;
use App\Services\Payment\Coolpay\InitPaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscribeShopController extends Controller
{
    public function initPayment(Request $request)
    {
        $validated = $request->validate([
            'subscription_id' => 'required|integer|exists:subscriptions,id',
            'transaction_id' => 'required|string|max:191',
        ]);

        $subscription = Subscription::findOrFail($validated['subscription_id']);
        $shopKey = config('services.coolpay.shop_public_key');

        return (new InitPaymentService())->initPay(
            (int) $subscription->subscription_price,
            'Abonnement boutique',
            $validated['transaction_id'],
            $shopKey
        );
    }

    public function initPaymentPending($membership_id, $shop_id, $transaction_ref)
    {
        $subscription_type = Subscription::findOrFail($membership_id);
        $shop = Shop::where('id', $shop_id)->where('user_id', Auth::guard('api')->id())->firstOrFail();
        $paymentExist = Payment::where('transaction_ref', $transaction_ref)->first();

        if (!$paymentExist) {
            $data = [
                'payment_type' => 'Momo',
                'price' => $subscription_type->subscription_price,
                'payment_of' => 'shopAds',
                'transaction_ref' => $transaction_ref,
                'transaction_id' => null,
                'subscription_id' => $membership_id,
                'shop_id' => $shop->id,
                'status' => '1',
                'user_id' => Auth::guard('api')->id(),
            ];
            event(new MakePaymentEvent($data));
            return response()->json(['message' => 'payment Pending']);
        }

        return response()->json(['message' => 'payment already registered']);
    }

    public function paymentCallBack(Request $request)
    {
        $validated = $request->validate([
            'transaction_ref' => 'required|string|max:191',
        ]);

        $payment = Payment::where('transaction_ref', $validated['transaction_ref'])
            ->where('payment_of', 'shopAds')
            ->firstOrFail();

        // Vérification obligatoire côté serveur auprès de My-CoolPay
        $shopKey = config('services.coolpay.shop_public_key');
        $response = \Illuminate\Support\Facades\Http::acceptJson()
            ->get("https://my-coolpay.com/api/{$shopKey}/checkStatus/{$validated['transaction_ref']}");
        $verifiedStatus = json_decode($response)->transaction_status ?? null;

        if ($verifiedStatus === 'SUCCESS') {
            $payment->status = '2';
            $payment->save();
            $subscription = Subscription::findOrFail($payment->subscription_id);
            $shop = Shop::findOrFail($payment->shop_id);
            $shop->status = 1;
            $shop->isSubscribe = 1;
            $shop->expire = null;
            $shop->subscribe_id = $subscription->id;
            $shop->save();

            return response()->json(['success' => true, 'status' => 'SUCCESS']);
        }

        if ($verifiedStatus === 'FAILED' || $verifiedStatus === 'CANCELED') {
            $payment->status = '1';
            $payment->save();
        }

        return response()->json(['success' => false, 'status' => $verifiedStatus ?? 'UNKNOWN'], 422);
    }
}
