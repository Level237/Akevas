<?php

namespace App\Modules\Client\Livewire;

use App\Core\Services\CartSessionService;
use Illuminate\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class CartBadge extends Component
{
    public int $count = 0;

    public function mount(CartSessionService $cart): void
    {
        $this->count = $cart->totalQuantity();
    }

    #[On('cart-updated')]
    public function refreshCount(CartSessionService $cart): void
    {
        $this->count = $cart->totalQuantity();
    }

    public function render(): View
    {
        return view('modules.client.livewire.cart-badge');
    }
}
