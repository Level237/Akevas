<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CartSessionService;
use App\Core\Support\ProductNormalizer;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class QuickAddToCartModal extends Component
{
    public bool $open = false;

    /** @var array<string, mixed>|null */
    public ?array $product = null;

    public ?int $selectedVariationIndex = null;

    public ?int $selectedAttributeIndex = null;

    public string $activeImage = '';

    public ?string $toastMessage = null;

    /**
     * Déclenché par n'importe quel bouton "Ajouter au panier" d'une carte produit.
     * - Produit simple -> ajout immédiat au panier + toast.
     * - Produit varié  -> ouvre la modale de sélection de variation.
     *
     * @param  array<string, mixed>  $product
     */
    #[On('quick-add-to-cart')]
    public function handleQuickAdd(array $product, CartSessionService $cart): void
    {
        $normalized = ProductNormalizer::normalize($product);
        $variations = is_array($normalized['variations'] ?? null) ? array_values($normalized['variations']) : [];

        if (empty($variations)) {
            $cart->add([
                'product_id' => (string) ($normalized['id'] ?? ''),
                'product_url' => (string) ($normalized['product_url'] ?? ''),
                'product_name' => (string) ($normalized['product_name'] ?? 'Produit'),
                'image' => (string) ($normalized['product_profile'] ?? ''),
                'shop_name' => (string) ($normalized['shop_name'] ?? ''),
                'has_variation' => false,
                'product_variation_id' => null,
                'attribute_variation_id' => null,
                'residence' => $normalized['residence'] ?? ($normalized['shop_residence'] ?? null),
                'unit_price' => (float) ($normalized['product_price'] ?? 0),
                'quantity' => 1,
            ]);

            $this->dispatch('cart-updated');
            $this->toastMessage = 'Produit ajouté au panier !';

            return;
        }

        $this->product = $normalized;
        $this->selectedVariationIndex = null;
        $this->selectedAttributeIndex = null;
        $this->selectVariation(0);
        $this->open = true;
    }

    public function selectVariation(int $index): void
    {
        $variations = $this->variations();
        if (!isset($variations[$index])) {
            return;
        }

        $this->selectedVariationIndex = $index;
        $this->selectedAttributeIndex = null;

        $variation = $variations[$index];
        $img = ProductNormalizer::validImageUrl($variation['images'][0] ?? null);
        $this->activeImage = $img ?? (string) ($this->product['product_profile'] ?? asset('images/favicon.png'));

        if (empty($variation['isColorOnly']) && !empty($variation['attributes']) && is_array($variation['attributes'])) {
            $this->selectedAttributeIndex = 0;
        }
    }

    public function selectAttribute(int $index): void
    {
        $attributes = $this->activeAttributes();
        if (!isset($attributes[$index])) {
            return;
        }

        $this->selectedAttributeIndex = $index;
    }

    public function confirmAdd(CartSessionService $cart): void
    {
        if (!$this->product) {
            return;
        }

        $variation = $this->activeVariation();
        $attribute = $this->activeAttribute();

        $cart->add([
            'product_id' => (string) ($this->product['id'] ?? ''),
            'product_url' => (string) ($this->product['product_url'] ?? ''),
            'product_name' => (string) ($this->product['product_name'] ?? 'Produit'),
            'image' => $this->activeImage,
            'shop_name' => (string) ($this->product['shop_name'] ?? ''),
            'has_variation' => true,
            'product_variation_id' => $variation['id'] ?? null,
            'attribute_variation_id' => $attribute['id'] ?? null,
            'color_name' => $variation['color']['name'] ?? null,
            'color_hex' => $variation['color']['hex'] ?? null,
            'attribute_label' => $attribute['label'] ?? $attribute['value'] ?? null,
            'residence' => $this->product['residence'] ?? ($this->product['shop_residence'] ?? null),
            'unit_price' => $this->currentPrice(),
            'quantity' => 1,
        ]);

        $this->dispatch('cart-updated');
        $this->open = false;
        $this->toastMessage = 'Produit ajouté au panier !';
    }

    public function close(): void
    {
        $this->open = false;
    }

    public function dismissToast(): void
    {
        $this->toastMessage = null;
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

    public function currentPrice(): float
    {
        $attr = $this->activeAttribute();
        if ($attr && !empty($attr['price'])) {
            return (float) $attr['price'];
        }

        $var = $this->activeVariation();
        if ($var && !empty($var['price'])) {
            return (float) $var['price'];
        }

        return (float) ($this->product['product_price'] ?? 0);
    }

    public function currentStock(): ?int
    {
        $attr = $this->activeAttribute();
        if ($attr && array_key_exists('quantity', $attr) && $attr['quantity'] !== null) {
            return (int) $attr['quantity'];
        }

        $var = $this->activeVariation();
        if ($var && array_key_exists('quantity', $var) && $var['quantity'] !== null) {
            return (int) $var['quantity'];
        }

        return isset($this->product['product_quantity']) ? (int) $this->product['product_quantity'] : null;
    }

    public function render(): View
    {
        return view('modules.client.livewire.quick-add-to-cart-modal', [
            'variations' => $this->variations(),
            'activeVariation' => $this->activeVariation(),
            'attributes' => $this->activeAttributes(),
            'activeAttribute' => $this->activeAttribute(),
            'price' => $this->currentPrice(),
            'stock' => $this->currentStock(),
        ]);
    }
}
