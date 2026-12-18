<?php

namespace App\Core\Support;

class ProductNormalizer
{
    /**
     * Normalise un produit issu de akevas-api (image, prix, stock) en gérant les produits variables
     * dont product_profile vaut null ou ".../storage" (vide).
     *
     * @param  array<string, mixed>  $product
     * @return array<string, mixed>
     */
    public static function normalize(array $product): array
    {
        $variations = is_array($product['variations'] ?? null) ? array_values($product['variations']) : [];
        $firstVariation = $variations[0] ?? null;

        // 1. Résolution de l'image principale (ignorer les URLs vides ".../storage" ou ".../storage/")
        $currentProfile = self::validImageUrl($product['product_profile'] ?? null);
        if ($currentProfile === null) {
            $fallback = null;

            // Chercher d'abord dans les images de variations
            foreach ($variations as $var) {
                if (!empty($var['images']) && is_array($var['images'])) {
                    foreach ($var['images'] as $img) {
                        $valid = self::validImageUrl(is_array($img) ? ($img['path'] ?? $img['image_path'] ?? null) : $img);
                        if ($valid !== null) {
                            $fallback = $valid;
                            break 2;
                        }
                    }
                }
            }

            // Sinon dans product_images
            if ($fallback === null && !empty($product['product_images']) && is_array($product['product_images'])) {
                foreach ($product['product_images'] as $img) {
                    $valid = self::validImageUrl(is_array($img) ? ($img['path'] ?? $img['image_path'] ?? $img['url'] ?? null) : $img);
                    if ($valid !== null) {
                        $fallback = $valid;
                        break;
                    }
                }
            }

            $product['product_profile'] = $fallback ?? asset('images/favicon.png');
        } else {
            $product['product_profile'] = $currentProfile;
        }

        // 2. Normalisation du prix & stock depuis la première variation si vide
        $price = (float) ($product['product_price'] ?? 0);
        $qty = $product['product_quantity'] ?? null;

        if ($firstVariation && ($price <= 0 || $qty === null)) {
            $attrs = is_array($firstVariation['attributes'] ?? null) ? array_values($firstVariation['attributes']) : [];
            $firstAttr = $attrs[0] ?? null;

            if ($firstAttr) {
                if ($price <= 0 && !empty($firstAttr['price'])) {
                    $product['product_price'] = $firstAttr['price'];
                }
                if ($qty === null && isset($firstAttr['quantity'])) {
                    $product['product_quantity'] = $firstAttr['quantity'];
                }
            } else {
                if ($price <= 0 && !empty($firstVariation['price'])) {
                    $product['product_price'] = $firstVariation['price'];
                }
                if ($qty === null && isset($firstVariation['quantity'])) {
                    $product['product_quantity'] = $firstVariation['quantity'];
                }
            }
        }

        return $product;
    }

    /**
     * @param  list<array<string, mixed>>  $products
     * @return list<array<string, mixed>>
     */
    public static function normalizeList(array $products): array
    {
        return array_values(array_map(
            fn ($item) => is_array($item) ? self::normalize($item) : $item,
            $products,
        ));
    }

    public static function validImageUrl(mixed $url): ?string
    {
        if (!is_string($url)) {
            return null;
        }

        $trimmed = trim($url);
        if ($trimmed === '') {
            return null;
        }

        // L'API Laravel retourne parfois "https://api.akevas.com/storage" ou ".../storage/" quand le champ est null
        if (preg_match('#/storage/?$#', $trimmed)) {
            return null;
        }

        return $trimmed;
    }
}
