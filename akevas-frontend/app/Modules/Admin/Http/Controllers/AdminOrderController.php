<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class AdminOrderController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
    ) {}

    public function index(): View
    {
        $rawOrders = $this->admin->getOrders();
        $orders = array_values(array_filter(array_map([self::class, 'normalizePaymentOrder'], $rawOrders)));

        return view('modules.admin.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(string $id): View|RedirectResponse
    {
        $raw = $this->admin->getOrderDetail($id);
        if ($raw === null) {
            return redirect()->route('admin.orders.index')
                ->withErrors(['order' => 'Commande introuvable.']);
        }

        $items = self::extractOrderItems($raw);
        $itemsTotal = array_sum(array_map(fn (array $item) => $item['total'], $items));
        $shippingFee = (float) ($raw['fee_of_shipping'] ?? 0);
        $taxRate = 0.03;
        $taxAmount = $itemsTotal * $taxRate;

        return view('modules.admin.orders.show', [
            'order' => $raw,
            'items' => $items,
            'totalItems' => array_sum(array_map(fn (array $item) => $item['quantity'], $items)),
            'hasVariations' => collect($items)->contains(fn (array $item) => $item['type'] === 'variation'),
            'itemsTotal' => $itemsTotal,
            'shippingFee' => $shippingFee,
            'taxRate' => $taxRate,
            'taxAmount' => $taxAmount,
            'totalWithTax' => $itemsTotal + $shippingFee + $taxAmount,
            'deliveryLocation' => (string) ($raw['quarter_delivery'] ?? $raw['emplacement'] ?? $raw['addresse'] ?? 'Adresse non spécifiée'),
        ]);
    }

    /**
     * Normalise un enregistrement payment.order[0] retourné par /v1/admin/orders et /v1/admin/recent/orders.
     *
     * @param  array<string, mixed>  $payment
     * @return array<string, mixed>|null
     */
    public static function normalizePaymentOrder(array $payment): ?array
    {
        $order = is_array($payment['order'][0] ?? null) ? $payment['order'][0] : (isset($payment['id']) && isset($payment['order_details']) ? $payment : null);
        if ($order === null) {
            return null;
        }

        $items = self::extractOrderItems($order);
        $image = '';
        foreach ($items as $item) {
            if ($item['image'] !== '') {
                $image = $item['image'];
                break;
            }
        }

        return [
            'payment_id' => $payment['id'] ?? $order['id'] ?? '',
            'order_id' => $order['id'] ?? '',
            'price' => (float) ($payment['price'] ?? $order['total_amount'] ?? 0),
            'status' => (string) ($order['status'] ?? '0'),
            'is_pay' => (int) ($order['isPay'] ?? 0),
            'user_name' => (string) ($order['userName'] ?? 'Client inconnu'),
            'user_phone' => (string) ($order['userPhone'] ?? $order['phone_number'] ?? 'Téléphone non disponible'),
            'delivery_location' => (string) ($order['quarter_delivery'] ?? $order['emplacement'] ?? $order['addresse'] ?? 'Adresse non spécifiée'),
            'created_at' => (string) ($order['created_at'] ?? ''),
            'items' => $items,
            'total_items' => array_sum(array_map(fn (array $item) => $item['quantity'], $items)),
            'has_variations' => collect($items)->contains(fn (array $item) => $item['type'] === 'variation'),
            'image' => $image,
        ];
    }

    /**
     * @param  array<string, mixed>  $order
     * @return list<array<string, mixed>>
     */
    public static function extractOrderItems(array $order): array
    {
        $items = [];

        foreach ($order['orderVariations'] ?? [] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $variation = $item['variation_attribute']['product_variation']
                ?? $item['product_variation']
                ?? null;

            if (!is_array($variation)) {
                continue;
            }

            $qty = (int) ($item['variation_quantity'] ?? 0);
            $price = (float) ($item['variation_price'] ?? 0);
            $shop = is_array($variation['shop'] ?? null)
                ? $variation['shop']
                : (!empty($variation['shop_id']) ? [
                    'shop_id' => $variation['shop_id'],
                    'shop_name' => $variation['shop_name'] ?? '',
                    'shop_profile' => $variation['shop_profile'] ?? '',
                ] : null);

            $items[] = [
                'id' => $item['id'] ?? '',
                'name' => (string) ($variation['product_name'] ?? 'Produit inconnu'),
                'color' => (string) ($variation['color']['name'] ?? ''),
                'hex' => (string) ($variation['color']['hex'] ?? ''),
                'size' => (string) ($item['variation_attribute']['value'] ?? ''),
                'quantity' => $qty,
                'price' => $price,
                'image' => (string) ($variation['images'][0]['path'] ?? ($variation['images'][0] ?? '')),
                'total' => $qty * $price,
                'type' => 'variation',
                'shop' => $shop,
            ];
        }

        foreach ($order['order_details'] ?? [] as $item) {
            if (!is_array($item)) {
                continue;
            }

            $product = is_array($item['product'] ?? null) ? $item['product'] : [];
            $qty = (int) ($item['quantity'] ?? 0);
            $price = (float) ($item['price'] ?? 0);
            $shop = is_array($product['shop'] ?? null)
                ? $product['shop']
                : (!empty($product['shop_id']) ? [
                    'shop_id' => $product['shop_id'],
                    'shop_name' => $product['shop_name'] ?? '',
                    'shop_profile' => $product['shop_profile'] ?? '',
                ] : null);

            $items[] = [
                'id' => $item['id'] ?? '',
                'name' => (string) ($product['product_name'] ?? 'Produit inconnu'),
                'color' => '',
                'hex' => '',
                'size' => '',
                'quantity' => $qty,
                'price' => $price,
                'image' => (string) ($product['product_profile'] ?? ''),
                'total' => $qty * $price,
                'type' => 'simple',
                'shop' => $shop,
            ];
        }

        return $items;
    }
}
