<?php

namespace App\Core\Services;

use Illuminate\Support\Facades\Session;

class CartSessionService
{
    private const SESSION_KEY = 'akevas_cart';

    /**
     * @return array<string, array<string, mixed>>
     */
    public function all(): array
    {
        $items = Session::get(self::SESSION_KEY, []);

        return is_array($items) ? $items : [];
    }

    public function totalQuantity(): int
    {
        return array_reduce(
            $this->all(),
            fn (int $carry, array $item): int => $carry + (int) ($item['quantity'] ?? 0),
            0,
        );
    }

    public function subtotal(): float
    {
        return array_reduce(
            $this->all(),
            fn (float $carry, array $item): float => $carry + ((float) ($item['unit_price'] ?? 0) * (int) ($item['quantity'] ?? 0)),
            0.0,
        );
    }

    /**
     * @param  array<string, mixed>  $item
     */
    public function add(array $item): void
    {
        $cart = $this->all();
        $key = $this->makeKey(
            (string) ($item['product_id'] ?? ''),
            $item['product_variation_id'] ?? null,
            $item['attribute_variation_id'] ?? null,
        );

        $quantity = max(1, (int) ($item['quantity'] ?? 1));

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] = (int) $cart[$key]['quantity'] + $quantity;
            $cart[$key]['unit_price'] = (float) ($item['unit_price'] ?? $cart[$key]['unit_price']);
        } else {
            $cart[$key] = [
                'key' => $key,
                'product_id' => (string) ($item['product_id'] ?? ''),
                'product_url' => (string) ($item['product_url'] ?? ''),
                'product_name' => (string) ($item['product_name'] ?? ''),
                'image' => (string) ($item['image'] ?? ''),
                'shop_name' => (string) ($item['shop_name'] ?? ''),
                'has_variation' => (bool) ($item['has_variation'] ?? false),
                'product_variation_id' => $item['product_variation_id'] ?? null,
                'attribute_variation_id' => $item['attribute_variation_id'] ?? null,
                'color_name' => $item['color_name'] ?? null,
                'color_hex' => $item['color_hex'] ?? null,
                'attribute_label' => $item['attribute_label'] ?? null,
                'residence' => $item['residence'] ?? null,
                'unit_price' => (float) ($item['unit_price'] ?? 0),
                'quantity' => $quantity,
            ];
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function updateQuantity(string $key, int $quantity): void
    {
        $cart = $this->all();
        if (!isset($cart[$key])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$key]);
        } else {
            $cart[$key]['quantity'] = $quantity;
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function remove(string $key): void
    {
        $cart = $this->all();
        unset($cart[$key]);
        Session::put(self::SESSION_KEY, $cart);
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    private function makeKey(string $productId, mixed $variationId, mixed $attributeId): string
    {
        return implode('|', [
            $productId,
            $variationId !== null ? (string) $variationId : '0',
            $attributeId !== null ? (string) $attributeId : '0',
        ]);
    }
}
