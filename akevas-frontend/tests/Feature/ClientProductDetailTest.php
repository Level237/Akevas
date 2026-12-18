<?php

namespace Tests\Feature;

use App\Core\Services\CartSessionService;
use App\Modules\Client\Livewire\ProductConfigurator;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ClientProductDetailTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
    }

    /**
     * @return array<string, mixed>
     */
    private function sampleVariableProduct(): array
    {
        return [
            'id' => 'uuid-prod-1',
            'product_name' => 'Sneakers Runner Pro',
            'product_url' => 'sneakers-runner-pro',
            'product_description' => 'Chaussures légères pour le quotidien.',
            'product_profile' => 'https://api-akevas.akevas.com/storage/p1.jpg',
            'product_price' => 25000,
            'product_quantity' => 20,
            'shop_id' => 10,
            'shop_name' => 'Maison Douala Chic',
            'residence' => 'Douala',
            'review_average' => 4.7,
            'reviewCount' => 3,
            'isWholeSale' => true,
            'is_only_wholesale' => false,
            'whatsapp_number' => '237699000001',
            'product_categories' => [
                ['id' => 5, 'category_name' => 'Chaussures', 'category_url' => 'chaussures'],
            ],
            'reviews' => [
                ['userName' => 'Paul', 'rating' => 5, 'comment' => 'Très confortable !'],
            ],
            'variations' => [
                [
                    'id' => 11,
                    'color' => ['id' => 1, 'name' => 'Noir', 'hex' => '#111111'],
                    'images' => ['https://api-akevas.akevas.com/storage/noir.jpg'],
                    'isColorOnly' => false,
                    'attributes' => [
                        [
                            'id' => 201,
                            'name' => 'Pointure',
                            'value' => '42',
                            'label' => '42',
                            'quantity' => 10,
                            'price' => 25000,
                            'wholesale_prices' => [
                                ['min_quantity' => 3, 'wholesale_price' => 20000],
                            ],
                        ],
                        [
                            'id' => 202,
                            'name' => 'Pointure',
                            'value' => '43',
                            'label' => '43',
                            'quantity' => 5,
                            'price' => 26000,
                            'wholesale_prices' => [],
                        ],
                    ],
                ],
            ],
        ];
    }

    public function test_product_detail_page_renders_ssr_with_seo_and_similar_products(): void
    {
        $product = $this->sampleVariableProduct();

        Http::fake([
            '*/product/detail/sneakers-runner-pro' => Http::response(['data' => $product]),
            '*/similar/products/uuid-prod-1' => Http::response([
                'data' => [
                    [
                        'id' => 'uuid-prod-2',
                        'product_name' => 'Baskets Urban Air',
                        'product_url' => 'baskets-urban-air',
                        'product_price' => 22000,
                        'product_profile' => 'https://api-akevas.akevas.com/storage/p2.jpg',
                    ],
                ],
            ]),
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $this->get('http://akevas.test/produit/sneakers-runner-pro')
            ->assertOk()
            ->assertSee('Sneakers Runner Pro')
            ->assertSee('Maison Douala Chic')
            ->assertSee('25 000 FCFA')
            ->assertSee('Dès 3 pcs')
            ->assertSee('Très confortable !')
            ->assertSee('Baskets Urban Air');
    }

    public function test_missing_product_returns_404(): void
    {
        Http::fake([
            '*/product/detail/inexistant' => Http::response(['message' => 'Not found'], 404),
        ]);

        $this->get('http://akevas.test/produit/inexistant')->assertNotFound();
    }

    public function test_product_configurator_applies_wholesale_tier_and_adds_to_cart(): void
    {
        $product = $this->sampleVariableProduct();

        Livewire::test(ProductConfigurator::class, ['product' => $product])
            ->assertSet('quantity', 1)
            ->assertSee('25 000 FCFA')
            ->call('increment')
            ->call('increment')
            ->assertSet('quantity', 3)
            ->assertSee('20 000 FCFA')
            ->assertSee('Tarif gros appliqué')
            ->call('addToCart')
            ->assertDispatched('cart-updated')
            ->assertSee('Produit ajouté au panier !');

        $cart = app(CartSessionService::class);
        $this->assertSame(3, $cart->totalQuantity());
        $this->assertSame(60000.0, $cart->subtotal());
    }
}
