<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CartSessionService;
use App\Core\Support\ProductNormalizer;
use Illuminate\View\View;
use Livewire\Component;

class ProductConfigurator extends Component
{
    /** @var array<string, mixed> */
    public array $product = [];

    public ?int $selectedVariationIndex = null;

    public ?int $selectedAttributeIndex = null;

    public string $activeImage = '';

    public int $quantity = 1;

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    /**
     * @param  array<string, mixed>  $product
     */
    public function mount(array $product): void
    {
        $this->product = $product;
        $this->activeImage = (string) ($product['product_profile'] ?? asset('images/favicon.png'));

        $variations = $this->variations();
        if (!empty($variations)) {
            $this->selectVariation(0);
        } else {
            $this->applyMinimumWholesaleQuantity();
        }
    }

    public function selectVariation(int $index): void
    {
        $variations = $this->variations();
        if (!isset($variations[$index])) {
            return;
        }

        $this->selectedVariationIndex = $index;
        $this->selectedAttributeIndex = null;
        $this->feedbackMessage = null;
        $this->errorMessage = null;

        $variation = $variations[$index];
        if (!empty($variation['images']) && is_array($variation['images'])) {
            $this->activeImage = (string) $variation['images'][0];
        } else {
            $this->activeImage = (string) ($this->product['product_profile'] ?? asset('images/favicon.png'));
        }

        if (empty($variation['isColorOnly']) && !empty($variation['attributes']) && is_array($variation['attributes'])) {
            $this->selectedAttributeIndex = 0;
        }

        $this->quantity = 1;
        $this->applyMinimumWholesaleQuantity();
    }

    public function selectAttribute(int $index): void
    {
        $attributes = $this->activeAttributes();
        if (!isset($attributes[$index])) {
            return;
        }

        $this->selectedAttributeIndex = $index;
        $this->feedbackMessage = null;
        $this->errorMessage = null;
        $this->quantity = 1;
        $this->applyMinimumWholesaleQuantity();
    }

    public function selectImage(string $imageUrl): void
    {
        $this->activeImage = $imageUrl;
    }

    public function increment(): void
    {
        $max = $this->availableStock();
        if ($max !== null && $this->quantity >= $max) {
            return;
        }

        $this->quantity++;
        $this->feedbackMessage = null;
    }

    public function decrement(): void
    {
        $min = $this->minimumQuantity();
        if ($this->quantity > $min) {
            $this->quantity--;
            $this->feedbackMessage = null;
        }
    }

    public function addToCart(CartSessionService $cart): void
    {
        $this->errorMessage = null;
        $this->feedbackMessage = null;

        $stock = $this->availableStock();
        if ($stock !== null && $stock <= 0) {
            $this->errorMessage = 'Cet article est actuellement en rupture de stock.';

            return;
        }

        if ($stock !== null && $this->quantity > $stock) {
            $this->errorMessage = "Stock insuffisant ({$stock} disponible(s)).";

            return;
        }

        $variation = $this->activeVariation();
        $attribute = $this->activeAttribute();
        $hasVariation = $variation !== null;

        $cart->add([
            'product_id' => (string) ($this->product['id'] ?? ''),
            'product_url' => (string) ($this->product['product_url'] ?? ''),
            'product_name' => (string) ($this->product['product_name'] ?? 'Produit'),
            'image' => $this->activeImage,
            'shop_name' => (string) ($this->product['shop_name'] ?? ''),
            'has_variation' => $hasVariation,
            'product_variation_id' => $variation['id'] ?? null,
            'attribute_variation_id' => $attribute['id'] ?? null,
            'color_name' => $variation['color']['name'] ?? null,
            'color_hex' => $variation['color']['hex'] ?? null,
            'attribute_label' => $attribute['label'] ?? $attribute['value'] ?? null,
            'residence' => $this->product['residence'] ?? ($this->product['shop_residence'] ?? null),
            'unit_price' => $this->effectiveUnitPrice(),
            'quantity' => $this->quantity,
        ]);

        $this->dispatch('cart-updated');
        $this->feedbackMessage = 'Produit ajouté au panier !';
    }

    public function buyNow(CartSessionService $cart)
    {
        $this->addToCart($cart);

        if ($this->errorMessage !== null) {
            return null;
        }

        return $this->redirect(route('client.checkout'), navigate: true);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function variations(): array
    {
        return is_array($this->product['variations'] ?? null)
            ? array_values($this->product['variations'])
            : [];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function activeVariation(): ?array
    {
        $variations = $this->variations();
        if ($this->selectedVariationIndex === null || !isset($variations[$this->selectedVariationIndex])) {
            return null;
        }

        return $variations[$this->selectedVariationIndex];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function activeAttributes(): array
    {
        $variation = $this->activeVariation();
        if (!$variation || !empty($variation['isColorOnly']) || !is_array($variation['attributes'] ?? null)) {
            return [];
        }

        return array_values($variation['attributes']);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function activeAttribute(): ?array
    {
        $attributes = $this->activeAttributes();
        if ($this->selectedAttributeIndex === null || !isset($attributes[$this->selectedAttributeIndex])) {
            return null;
        }

        return $attributes[$this->selectedAttributeIndex];
    }

    /**
     * @return list<string>
     */
    public function galleryImages(): array
    {
        $images = [];

        $variation = $this->activeVariation();
        if ($variation && !empty($variation['images']) && is_array($variation['images'])) {
            foreach ($variation['images'] as $img) {
                $valid = ProductNormalizer::validImageUrl(is_array($img) ? ($img['path'] ?? $img['image_path'] ?? null) : $img);
                if ($valid !== null) {
                    $images[] = $valid;
                }
            }
        }

        $profile = ProductNormalizer::validImageUrl($this->product['product_profile'] ?? null);
        if ($profile !== null) {
            $images[] = $profile;
        }

        if (!empty($this->product['product_images']) && is_array($this->product['product_images'])) {
            foreach ($this->product['product_images'] as $img) {
                $valid = ProductNormalizer::validImageUrl(is_array($img) ? ($img['path'] ?? $img['image_path'] ?? $img['url'] ?? null) : $img);
                if ($valid !== null) {
                    $images[] = $valid;
                }
            }
        }

        return array_values(array_unique($images));
    }

    /**
     * @return list<array{min_quantity: int, wholesale_price: float}>
     */
    public function activeWholesaleTiers(): array
    {
        $attribute = $this->activeAttribute();
        $raw = [];

        if ($attribute && !empty($attribute['wholesale_prices']) && is_array($attribute['wholesale_prices'])) {
            $raw = $attribute['wholesale_prices'];
        } elseif (!empty($this->product['productWholeSales']) && is_array($this->product['productWholeSales'])) {
            $raw = $this->product['productWholeSales'];
        }

        $tiers = [];
        foreach ($raw as $tier) {
            if (!is_array($tier)) {
                continue;
            }
            $minQty = (int) ($tier['min_quantity'] ?? 0);
            $price = (float) ($tier['wholesale_price'] ?? 0);
            if ($minQty > 0 && $price > 0) {
                $tiers[] = ['min_quantity' => $minQty, 'wholesale_price' => $price];
            }
        }

        usort($tiers, fn ($a, $b) => $a['min_quantity'] <=> $b['min_quantity']);

        return $tiers;
    }

    public function baseUnitPrice(): float
    {
        $attribute = $this->activeAttribute();
        if ($attribute && isset($attribute['price']) && (float) $attribute['price'] > 0) {
            return (float) $attribute['price'];
        }

        $variation = $this->activeVariation();
        if ($variation && isset($variation['price']) && (float) $variation['price'] > 0) {
            return (float) $variation['price'];
        }

        return (float) ($this->product['product_price'] ?? 0);
    }

    public function effectiveUnitPrice(): float
    {
        $base = $this->baseUnitPrice();
        $tiers = $this->activeWholesaleTiers();

        $matched = null;
        foreach ($tiers as $tier) {
            if ($this->quantity >= $tier['min_quantity']) {
                $matched = $tier['wholesale_price'];
            }
        }

        return $matched ?? $base;
    }

    public function availableStock(): ?int
    {
        $attribute = $this->activeAttribute();
        if ($attribute && array_key_exists('quantity', $attribute) && $attribute['quantity'] !== null) {
            return (int) $attribute['quantity'];
        }

        $variation = $this->activeVariation();
        if ($variation && !empty($variation['isColorOnly']) && array_key_exists('quantity', $variation) && $variation['quantity'] !== null) {
            return (int) $variation['quantity'];
        }

        if (array_key_exists('product_quantity', $this->product) && $this->product['product_quantity'] !== null) {
            return (int) $this->product['product_quantity'];
        }

        return null;
    }

    public function minimumQuantity(): int
    {
        $isOnlyWholesale = !empty($this->product['is_only_wholesale']);
        $tiers = $this->activeWholesaleTiers();

        if ($isOnlyWholesale && !empty($tiers)) {
            return $tiers[0]['min_quantity'];
        }

        return 1;
    }

    private function applyMinimumWholesaleQuantity(): void
    {
        $min = $this->minimumQuantity();
        if ($this->quantity < $min) {
            $this->quantity = $min;
        }
    }

    public function render(): View
    {
        return view('modules.client.livewire.product-configurator', [
            'gallery' => $this->galleryImages(),
            'variations' => $this->variations(),
            'attributes' => $this->activeAttributes(),
            'wholesaleTiers' => $this->activeWholesaleTiers(),
            'unitPrice' => $this->effectiveUnitPrice(),
            'basePrice' => $this->baseUnitPrice(),
            'stock' => $this->availableStock(),
        ]);
    }
}
