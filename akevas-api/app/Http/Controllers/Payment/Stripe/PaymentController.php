<?php

namespace App\Http\Controllers\Payment\Stripe;

use Stripe\Charge;
use Stripe\Stripe;
use App\Models\User;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function pay(Request $request)
    {
        $request->validate([
            'stripeToken' => 'required|string',
        ]);

        Stripe::setApiKey(config('services.stripe.secret'));

        try {
            // Recalcul autoritaire côté serveur depuis la base de données
            $calculated = (new \App\Services\Payment\OrderAmountCalculatorService())->calculate($request->all());
            $verifiedAmount = $calculated['total'];

            Charge::create([
                'amount' => (int) round($this->calculateRealNumber($verifiedAmount)),
                'currency' => 'eur',
                'source' => $request->stripeToken,
                'description' => 'Achat d\'un produit',
            ]);

            if (isset($request->productsPayments) && is_array($request->productsPayments)) {
                $order = null;
                foreach ($calculated['items'] as $item) {
                    $order = $this->createOrder(
                        $verifiedAmount,
                        $calculated['shipping'],
                        $item['product_id'],
                        $item['quantity'],
                        $item['line_total'],
                        $request->quarter_delivery
                    );
                }

                return response()->json([
                    'success' => true,
                    'message' => 'Payment successful',
                    'order' => $order,
                ], 200);
            }

            $firstItem = $calculated['items'][0];
            $order = $this->createOrder(
                $verifiedAmount,
                $calculated['shipping'],
                $firstItem['product_id'],
                $firstItem['quantity'],
                $firstItem['line_total'],
                $request->quarter_delivery
            );

            return response()->json([
                'success' => true,
                'message' => 'Payment successful',
                'order' => $order,
            ], 200);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Stripe payment failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Erreur lors du paiement par carte.',
            ], 500);
        }
    }

    function calculateRealNumber($amount) {
        return (($amount)*100);
    }
    private function createOrder($amount,$shipping,$productId,$quantity,$price,$quarter_delivery){

         $order=new Order;
            $order->user_id=Auth::guard("api")->user()->id;
            $order->isPay=1;
            $order->total=$amount;
            $order->fee_of_shipping=$shipping;
            $order->payment_method="0";
            if(isset($quarter_delivery)){
                $order->quarter_delivery=$quarter_delivery;
            }
            if($order->save()){
                $orderDetails=new OrderDetail;
                $orderDetails->order_id=$order->id;
                $orderDetails->product_id=$productId;
                $orderDetails->order_product_quantity=$quantity;
                $orderDetails->unit_price=$price/$quantity;
                if($orderDetails->save()){
                    $this->reduceQuantity($productId,$quantity);
                    return $order;
                }
            }
            return null;
    }

    private function reduceQuantity($productId,$quantity){
        $product=Product::find($productId);
        $product->product_quantity-=$quantity;
        $product->save();
    }

    public function getOrders($quarter_name)
    {
        $delivery = User::where('role_id', 4)
            ->with(['vehicles.quarters' => function($query) use ($quarter_name) {
                $query->where('quarter_name', $quarter_name);
            }])
            ->whereHas('vehicles.quarters', function($query) use ($quarter_name) {
                $query->where('quarter_name', $quarter_name);
            })
            ->get();
        
        return $delivery;
    }
}
