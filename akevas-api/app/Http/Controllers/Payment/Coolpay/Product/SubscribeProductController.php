<?php

namespace App\Http\Controllers\Payment\Coolpay\Product;

use App\Events\MakePaymentEvent;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Subscription;
use App\Services\Payment\Coolpay\InitPaymentService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubscribeProductController extends Controller
{
    public function initPayment(Request $request)
    {
        $validated = $request->validate([
            'subscription_id' => 'required|integer|exists:subscriptions,id',
            'transaction_id' => 'required|string|max:191',
        ]);

        $subscription = Subscription::findOrFail($validated['subscription_id']);
        $productKey = config('services.coolpay.product_ads_public_key');

        return (new InitPaymentService())->initPay(
            (int) $subscription->subscription_price,
            'Abonnement produit',
            $validated['transaction_id'],
            $productKey
        );
    }

    public function initPaymentPending($membership_id, $product_id, $transaction_ref)
    {
        $subscription_type = Subscription::findOrFail($membership_id);
        $paymentExist = Payment::where('transaction_ref', $transaction_ref)->first();

        if (!$paymentExist) {
            $data = [
                'payment_type' => 'Momo',
                'price' => $subscription_type->subscription_price,
                'payment_of' => 'productAds',
                'transaction_ref' => $transaction_ref,
                'transaction_id' => null,
                'subscription_id' => $membership_id,
                'product_id' => $product_id,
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
            ->where('payment_of', 'productAds')
            ->firstOrFail();

        // Vérification obligatoire côté serveur auprès de My-CoolPay
        $productKey = config('services.coolpay.product_ads_public_key');
        $response = \Illuminate\Support\Facades\Http::acceptJson()
            ->get("https://my-coolpay.com/api/{$productKey}/checkStatus/{$validated['transaction_ref']}");
        $verifiedStatus = json_decode($response)->transaction_status ?? null;

        if ($verifiedStatus === 'SUCCESS') {
            $payment->status = '2';
            $payment->save();
            $subscription = Subscription::findOrFail($payment->subscription_id);
            $product = Product::findOrFail($payment->product_id);
            $product->status = 1;
            $product->isSubscribe = 1;
            $product->expire = null;
            $product->subscribe_id = $subscription->id;
            $product->save();

            return response()->json(['success' => true, 'status' => 'SUCCESS']);
        }

        if ($verifiedStatus === 'FAILED' || $verifiedStatus === 'CANCELED') {
            $payment->status = '1';
            $payment->save();
        }

        return response()->json(['success' => false, 'status' => $verifiedStatus ?? 'UNKNOWN'], 422);
    }
}
