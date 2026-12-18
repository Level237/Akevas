<?php

namespace Tests\Feature;

use App\Core\Services\CartSessionService;
use App\Modules\Client\Livewire\CartPage;
use App\Modules\Client\Livewire\CheckoutFlow;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ClientCartAndCheckoutTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
    }

    public function test_cart_page_allows_updating_and_removing_items(): void
    {
        $cart = app(CartSessionService::class);
        $cart->add([
            'product_id' => 'uuid-1',
            'product_url' => 'sneakers-pro',
            'product_name' => 'Sneakers Pro',
            'image' => 'https://api-akevas.akevas.com/storage/p1.jpg',
            'shop_name' => 'Douala Shop',
            'has_variation' => false,
            'unit_price' => 15000,
            'quantity' => 1,
        ]);

        Livewire::test(CartPage::class)
            ->assertSee('Sneakers Pro')
            ->assertSee('15 000 FCFA')
            ->call('increment', 'uuid-1|0|0')
            ->assertDispatched('cart-updated')
            ->assertSee('30 000 FCFA')
            ->call('remove', 'uuid-1|0|0')
            ->assertSee('Votre panier est vide');
    }

    public function test_checkout_redirects_unauthenticated_guests_to_client_login(): void
    {
        $this->get('http://akevas.test/checkout')
            ->assertRedirect('http://akevas.test/login');
    }

    public function test_checkout_flow_initiates_coolpay_payin_and_clears_cart_on_success(): void
    {
        $cart = app(CartSessionService::class);
        $cart->add([
            'product_id' => 'uuid-1',
            'product_url' => 'sneakers-pro',
            'product_name' => 'Sneakers Pro',
            'image' => 'https://api-akevas.akevas.com/storage/p1.jpg',
            'shop_name' => 'Douala Shop',
            'has_variation' => false,
            'unit_price' => 15000,
            'quantity' => 2,
        ]);

        Http::fake([
            '*/quarters' => Http::response([
                'data' => [
                    ['id' => 1, 'quarter_name' => 'Bonapriso'],
                ],
            ]),
            '*/v1/payin' => Http::response([
                'status' => 'success',
                'reference' => 'COOLPAY-REF-999',
                'verified_amount' => 31000,
            ]),
            '*/status/payin' => Http::response([
                'status' => 'SUCCESS',
            ]),
        ]);

        Livewire::test(CheckoutFlow::class)
            ->set('quarterDelivery', 'Bonapriso')
            ->set('address', 'Carrefour Total Bonapriso')
            ->set('paymentPhone', '699000001')
            ->call('submitPayment')
            ->assertSet('paymentStatus', 'PENDING')
            ->assertSet('transactionRef', 'COOLPAY-REF-999')
            ->assertSet('verifiedAmount', 31000.0)
            ->call('pollPaymentStatus')
            ->assertSet('paymentStatus', 'SUCCESS')
            ->assertDispatched('cart-updated')
            ->assertSee('Commande confirmée !')
            ->assertSee('COOLPAY-REF-999');

        $this->assertSame(0, app(CartSessionService::class)->totalQuantity());
    }
}
