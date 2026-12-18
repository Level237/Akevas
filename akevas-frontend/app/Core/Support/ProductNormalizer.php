<?php

namespace App\Core\Support;

class ProductNormalizer
{
    /**
     * Normalise un produit issu de akevas-api (image, prix, stock) en gérant les produits variables
     * exactement comme normalizeProduct.ts dans akevas-client.
     *
     * @param  array<string, mixed>  $product
     * @return array<string, mixed>
     */
    public static function normalize(array $product): array
    {
        $variations = is_array($product['variations'] ?? null) ? array_values($product['variations']) : [];
        $firstVariation = $variations[0] ?? null;

        $currentProfile = self::validImageUrl($product['product_profile'] ?? null);
        $price = (float) ($product['product_price'] ?? 0);
        $qty = $product['product_quantity'] ?? null;
        $isVariableMissingBase = $firstVariation !== null && ($currentProfile === null || $price <= 0 || $qty === null);

        // 1. Résolution de l'image principale :
        // Pour un produit variable, prioriser la première image valide de variation (comme normalizeProduct.ts)
        $resolvedImage = null;
        if ($isVariableMissingBase) {
            $resolvedImage = self::firstVariationImage($variations);
        }

        if ($resolvedImage === null) {
            $resolvedImage = $currentProfile ?? self::firstVariationImage($variations) ?? self::firstProductImage($product);
        }

        $product['product_profile'] = $resolvedImage ?? asset('images/favicon.png');

        // 2. Normalisation du prix & stock depuis la première variation si vide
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

        // L'API Laravel retourne parfois ".../storage", ".../storage/" ou ".../storage/null" quand le champ est vide
        if (preg_match('#/storage(?:/(?:null|undefined)?)?$#i', $trimmed)) {
            return null;
        }

        // Si chemin relatif sans domaine, préfixer avec l'URL storage configurée
        if (!str_starts_with($trimmed, 'http://') && !str_starts_with($trimmed, 'https://') && !str_starts_with($trimmed, '/')) {
            return rtrim((string) config('akevas.api.storage_url'), '/').'/'.ltrim($trimmed, '/');
        }

        return $trimmed;
    }

    /**
     * @param  list<array<string, mixed>>  $variations
     */
    private static function firstVariationImage(array $variations): ?string
    {
        foreach ($variations as $var) {
            if (!empty($var['images']) && is_array($var['images'])) {
                foreach ($var['images'] as $img) {
                    $candidate = is_array($img) ? ($img['path'] ?? $img['image_path'] ?? $img['url'] ?? null) : $img;
                    $valid = self::validImageUrl($candidate);
                    if ($valid !== null) {
                        return $valid;
                    }
                }
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $product
     */
    private static function firstProductImage(array $product): ?string
    {
        if (!empty($product['product_images']) && is_array($product['product_images'])) {
            foreach ($product['product_images'] as $img) {
                $candidate = is_array($img) ? ($img['path'] ?? $img['image_path'] ?? $img['url'] ?? null) : $img;
                $valid = self::validImageUrl($candidate);
                if ($valid !== null) {
                    return $valid;
                }
            }
        }

        return null;
    }
}
