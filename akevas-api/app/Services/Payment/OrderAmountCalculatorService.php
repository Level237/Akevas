<?php

namespace App\Services\Payment;

use App\Models\Product;
use App\Models\ProductVariation;
use App\Models\VariationAttribute;
use InvalidArgumentException;

class OrderAmountCalculatorService
{
    /**
     * Calcule le montant total autoritaire d'une commande depuis la base de données.
     *
     * @param  array<string, mixed>  $payload
     * @return array{subtotal: float, shipping: float, total: float, items: array<int, array<string, mixed>>}
     */
    public function calculate(array $payload): array
    {
        $shipping = max(0.0, (float) ($payload['shipping'] ?? 0));
        $subtotal = 0.0;
        $verifiedItems = [];

        if (!empty($payload['productsPayments']) && is_array($payload['productsPayments'])) {
            foreach ($payload['productsPayments'] as $item) {
                $computed = $this->calculateLineItem($item);
                $subtotal += $computed['line_total'];
                $verifiedItems[] = $computed;
            }
        } else {
            $computed = $this->calculateLineItem([
                'product_id' => $payload['productId'] ?? $payload['product_id'] ?? null,
                'quantity' => $payload['quantity'] ?? 1,
                'hasVariation' => $payload['hasVariation'] ?? false,
                'productVariationId' => $payload['productVariationId'] ?? null,
                'attributeVariationId' => $payload['attributeVariationId'] ?? null,
            ]);
            $subtotal += $computed['line_total'];
            $verifiedItems[] = $computed;
        }

        if ($subtotal <= 0) {
            throw new InvalidArgumentException('Le montant calculé de la commande est invalide.');
        }

        $total = round($subtotal + $shipping, 2);

        return [
            'subtotal' => round($subtotal, 2),
            'shipping' => round($shipping, 2),
            'total' => $total,
            'items' => $verifiedItems,
        ];
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array{product_id: int|null, quantity: int, unit_price: float, line_total: float}
     */
    private function calculateLineItem(array $item): array
    {
        $quantity = (int) ($item['quantity'] ?? 0);
        if ($quantity <= 0) {
            throw new InvalidArgumentException('La quantité demandée doit être supérieure à 0.');
        }

        $hasVariation = filter_var($item['hasVariation'] ?? false, FILTER_VALIDATE_BOOLEAN);
        $attributeVariationId = $item['attributeVariationId'] ?? null;
        $productVariationId = $item['productVariationId'] ?? null;
        $productId = $item['product_id'] ?? $item['productId'] ?? null;

        if ($hasVariation && !empty($attributeVariationId)) {
            $attr = VariationAttribute::with('wholesalePrices')->findOrFail($attributeVariationId);
            if ($attr->quantity !== null && (int) $attr->quantity < $quantity) {
                throw new InvalidArgumentException('Stock insuffisant pour la variation sélectionnée.');
            }
            $unitPrice = $this->resolveWholesaleOrUnitPrice($attr->wholesalePrices, (float) $attr->price, $quantity);

            return [
                'product_id' => $productId ? (int) $productId : null,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => round($unitPrice * $quantity, 2),
            ];
        }

        if ($hasVariation && !empty($productVariationId)) {
            $variation = ProductVariation::with('product.wholesalePrices')->findOrFail($productVariationId);
            if ($variation->quantity !== null && (int) $variation->quantity < $quantity) {
                throw new InvalidArgumentException('Stock insuffisant pour la couleur sélectionnée.');
            }
            $basePrice = (float) $variation->price;
            $wholesalePrices = $variation->product?->is_wholesale ? $variation->product->wholesalePrices : collect();
            $unitPrice = $this->resolveWholesaleOrUnitPrice($wholesalePrices, $basePrice, $quantity);

            return [
                'product_id' => $variation->product_id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'line_total' => round($unitPrice * $quantity, 2),
            ];
        }

        if (empty($productId)) {
            throw new InvalidArgumentException('Identifiant produit manquant.');
        }

        $product = Product::with('wholesalePrices')->findOrFail($productId);
        if ($product->product_quantity !== null && (int) $product->product_quantity < $quantity) {
            throw new InvalidArgumentException("Stock insuffisant pour le produit {$product->product_name}.");
        }

        $basePrice = (float) $product->product_price;
        $wholesalePrices = $product->is_wholesale ? $product->wholesalePrices : collect();
        $unitPrice = $this->resolveWholesaleOrUnitPrice($wholesalePrices, $basePrice, $quantity);

        return [
            'product_id' => $product->id,
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'line_total' => round($unitPrice * $quantity, 2),
        ];
    }

    private function resolveWholesaleOrUnitPrice($wholesalePrices, float $basePrice, int $quantity): float
    {
        if ($wholesalePrices && $wholesalePrices->isNotEmpty()) {
            $matchedTier = $wholesalePrices
                ->filter(fn ($tier) => (int) $tier->min_quantity <= $quantity && (float) $tier->wholesale_price > 0)
                ->sortByDesc('min_quantity')
                ->first();

            if ($matchedTier) {
                return (float) $matchedTier->wholesale_price;
            }
        }

        return $basePrice;
    }
}
