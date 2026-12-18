<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CartSessionService;
use Illuminate\View\View;
use Livewire\Component;

class CartPage extends Component
{
    public function increment(string $key, CartSessionService $cart): void
    {
        $items = $cart->all();
        if (!isset($items[$key])) {
            return;
        }

        $cart->updateQuantity($key, ((int) $items[$key]['quantity']) + 1);
        $this->dispatch('cart-updated');
    }

    public function decrement(string $key, CartSessionService $cart): void
    {
        $items = $cart->all();
        if (!isset($items[$key])) {
            return;
        }

        $cart->updateQuantity($key, ((int) $items[$key]['quantity']) - 1);
        $this->dispatch('cart-updated');
    }

    public function remove(string $key, CartSessionService $cart): void
    {
        $cart->remove($key);
        $this->dispatch('cart-updated');
    }

    public function clear(CartSessionService $cart): void
    {
        $cart->clear();
        $this->dispatch('cart-updated');
    }

    public function render(CartSessionService $cart): View
    {
        return view('modules.client.livewire.cart-page', [
            'items' => array_values($cart->all()),
            'totalQuantity' => $cart->totalQuantity(),
            'subtotal' => $cart->subtotal(),
        ]);
    }
}
