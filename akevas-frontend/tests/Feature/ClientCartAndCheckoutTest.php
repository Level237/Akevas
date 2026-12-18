<?php

namespace Tests\Feature;

use App\Core\Services\CartSessionService;
use App\Modules\Client\Livewire\CartPage;
use App\Modules\Client\Livewire\CheckoutFlow;
use App\Modules\Client\Livewire\QuickAddToCartModal;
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

    public function test_quick_add_modal_opens_for_variable_product_and_adds_selected_variation(): void
    {
        $variableProduct = [
            'id' => 'uuid-bag-1',
            'product_name' => 'Ensemble de 3 sacs à main',
            'product_url' => 'ensemble-3-sacs',
            'product_profile' => 'https://api.akevas.com/storage',
            'variations' => [
                [
                    'id' => 50,
                    'color' => ['id' => 1, 'name' => 'rouge', 'hex' => '#ef4444'],
                    'images' => ['https://api.akevas.com/storage/bag-red.jpg'],
                    'isColorOnly' => true,
                    'quantity' => 10,
                    'price' => 25000,
                ],
                [
                    'id' => 51,
                    'color' => ['id' => 2, 'name' => 'noir', 'hex' => '#000000'],
                    'images' => ['https://api.akevas.com/storage/bag-black.jpg'],
                    'isColorOnly' => true,
                    'quantity' => 7,
                    'price' => 26000,
                ],
            ],
        ];

        Livewire::test(QuickAddToCartModal::class)
            ->dispatch('quick-add-to-cart', product: $variableProduct)
            ->assertSet('open', true)
            ->assertSee('Ensemble de 3 sacs à main')
            ->assertSee('Couleur sélectionnée:')
            ->assertSee('rouge')
            ->call('selectVariation', 1)
            ->assertSee('noir')
            ->assertSee('26 000 FCFA')
            ->call('confirmAdd')
            ->assertSet('open', false)
            ->assertDispatched('cart-updated')
            ->assertSee('Produit ajouté au panier !');

        $cart = app(CartSessionService::class);
        $this->assertSame(1, $cart->totalQuantity());
        $this->assertSame(26000.0, $cart->subtotal());
    }
}
