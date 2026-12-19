<?php

namespace App\Core\Support;

class OrderNormalizer
{
    /**
     * Normalise une commande issue de GET /api/v1/list/orders ou GET /api/v1/user/show/order/{id}
     * (supporte le format direct et le format encapsulé sous `order` / `order[0]`).
     *
     * @param  array<string, mixed>  $raw
     * @return array<string, mixed>
     */
    public static function normalize(array $raw): array
    {
        $order = $raw;
        $transactionRef = $raw['transaction_ref'] ?? null;
        $paymentPrice = $raw['price'] ?? null;

        if (isset($raw['order']) && is_array($raw['order'])) {
            if (array_is_list($raw['order']) && isset($raw['order'][0]) && is_array($raw['order'][0])) {
                $order = $raw['order'][0];
            } elseif (!array_is_list($raw['order'])) {
                $order = $raw['order'];
            }
        }

        $items = self::extractItems($order);
        $itemsSubtotal = array_reduce(
            $items,
            fn (float $carry, array $item): float => $carry + (float) ($item['total'] ?? 0),
            0.0,
        );
        $totalQuantity = array_reduce(
            $items,
            fn (int $carry, array $item): int => $carry + (int) ($item['quantity'] ?? 0),
            0,
        );

        $shippingFee = (float) ($order['fee_of_shipping'] ?? $order['shipping_fee'] ?? 0);
        $totalAmount = (float) ($paymentPrice ?? $order['total_amount'] ?? $order['total'] ?? ($itemsSubtotal + $shippingFee));

        $statusCode = (string) ($order['status'] ?? '0');
        $statusMeta = self::statusMeta($statusCode);

        $thumbnail = null;
        foreach ($items as $item) {
            if (!empty($item['image'])) {
                $thumbnail = $item['image'];
                break;
            }
        }

        $createdAtRaw = (string) ($order['created_at'] ?? $raw['created_at'] ?? '');
        $createdAtDate = $createdAtRaw !== '' ? substr($createdAtRaw, 0, 10) : '';

        return [
            'id' => (string) ($order['id'] ?? $raw['id'] ?? ''),
            'status' => $statusCode,
            'status_label' => $statusMeta['label'],
            'status_badge' => $statusMeta['badge'],
            'status_step' => $statusMeta['step'],
            'total' => $totalAmount,
            'items_subtotal' => $itemsSubtotal > 0 ? $itemsSubtotal : $totalAmount,
            'shipping_fee' => $shippingFee,
            'total_quantity' => $totalQuantity,
            'has_variations' => self::hasVariations($items),
            'items' => $items,
            'thumbnail' => $thumbnail,
            'transaction_ref' => $transactionRef ?? ($order['transaction_ref'] ?? null),
            'payment_method_label' => (string) ($order['payment_method'] ?? '0') === '1' ? 'Carte bancaire' : 'Mobile Money',
            'customer_name' => (string) ($order['userName'] ?? $order['user_name'] ?? ''),
            'customer_phone' => (string) ($order['userPhone'] ?? $order['phone_number'] ?? ''),
            'delivery_location' => (string) ($order['quarter_delivery'] ?? $order['emplacement'] ?? $order['address'] ?? ''),
            'created_at' => $createdAtDate,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $orders
     * @return list<array<string, mixed>>
     */
    public static function normalizeList(array $orders): array
    {
        return array_values(array_map(
            fn (mixed $order): array => is_array($order) ? self::normalize($order) : [],
            array_filter($orders, 'is_array'),
        ));
    }

    /**
     * @param  array<string, mixed>  $order
     * @return list<array<string, mixed>>
     */
    private static function extractItems(array $order): array
    {
        $items = [];

        if (!empty($order['orderVariations']) && is_array($order['orderVariations'])) {
            foreach ($order['orderVariations'] as $entry) {
                if (!is_array($entry)) {
                    continue;
                }

                $variation = null;
                $size = '';
                $unitPrice = (float) ($entry['variation_price'] ?? 0);

                if (!empty($entry['variation_attribute']['product_variation']) && is_array($entry['variation_attribute']['product_variation'])) {
                    $variation = $entry['variation_attribute']['product_variation'];
                    $size = (string) ($entry['variation_attribute']['value'] ?? '');
                    if ($unitPrice <= 0) {
                        $unitPrice = (float) ($entry['variation_attribute']['price'] ?? 0);
                    }
                } elseif (!empty($entry['product_variation']) && is_array($entry['product_variation'])) {
                    $variation = $entry['product_variation'];
                    if ($unitPrice <= 0) {
                        $unitPrice = (float) ($variation['price'] ?? 0);
                    }
                }

                if (!$variation) {
                    continue;
                }

                $qty = max(1, (int) ($entry['variation_quantity'] ?? 1));
                $rawImg = $variation['images'][0]['path'] ?? $variation['images'][0] ?? null;

                $items[] = [
                    'id' => (string) ($entry['id'] ?? ''),
                    'name' => (string) ($variation['product_name'] ?? 'Produit'),
                    'color' => (string) ($variation['color']['name'] ?? ''),
                    'color_hex' => (string) ($variation['color']['hex'] ?? ''),
                    'size' => $size,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'total' => $qty * $unitPrice,
                    'image' => ProductNormalizer::validImageUrl(is_string($rawImg) ? $rawImg : null),
                    'type' => 'variation',
                ];
            }
        }

        if (!empty($order['order_details']) && is_array($order['order_details'])) {
            foreach ($order['order_details'] as $entry) {
                if (!is_array($entry)) {
                    continue;
                }

                $product = is_array($entry['product'] ?? null) ? $entry['product'] : [];
                $qty = max(1, (int) ($entry['quantity'] ?? 1));
                $unitPrice = (float) ($entry['price'] ?? $product['product_price'] ?? 0);

                $items[] = [
                    'id' => (string) ($entry['id'] ?? ''),
                    'name' => (string) ($product['product_name'] ?? 'Produit'),
                    'color' => '',
                    'color_hex' => '',
                    'size' => '',
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'total' => $qty * $unitPrice,
                    'image' => ProductNormalizer::validImageUrl($product['product_profile'] ?? null),
                    'type' => 'simple',
                ];
            }
        }

        return $items;
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    private static function hasVariations(array $items): bool
    {
        foreach ($items as $item) {
            if (($item['type'] ?? '') === 'variation') {
                return true;
            }
        }

        return false;
    }

    /**
     * @return array{label: string, badge: string, step: int}
     */
    public static function statusMeta(string $status): array
    {
        return match ($status) {
            '0' => ['label' => 'En attente', 'badge' => 'bg-amber-50 text-amber-700 ring-1 ring-amber-200/70', 'step' => 1],
            '1' => ['label' => 'En livraison', 'badge' => 'bg-blue-50 text-blue-700 ring-1 ring-blue-200/70', 'step' => 2],
            '2' => ['label' => 'Livrée', 'badge' => 'bg-emerald-50 text-emerald-700 ring-1 ring-emerald-200/70', 'step' => 3],
            '3', '4' => ['label' => 'Annulée', 'badge' => 'bg-red-50 text-red-700 ring-1 ring-red-200/70', 'step' => 0],
            default => ['label' => 'En cours', 'badge' => 'bg-slate-100 text-slate-700 ring-1 ring-slate-200/70', 'step' => 1],
        };
    }
}
