<?php

namespace Tests\Feature;

use App\Modules\Client\Livewire\ProductCatalog;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ClientCatalogAndShopsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
    }

    public function test_products_catalog_page_renders_products(): void
    {
        Http::fake([
            '*/all/products*' => Http::response([
                'data' => [
                    [
                        'id' => 'uuid-10',
                        'product_name' => 'Sac Cuir Douala',
                        'product_url' => 'sac-cuir-douala',
                        'product_price' => 35000,
                        'product_profile' => 'https://api-akevas.akevas.com/storage/sac.jpg',
                        'shop_name' => 'Atelier Mode',
                    ],
                ],
            ]),
            '*/list/reviews/shop/12' => Http::response(['data' => []]),
            '*/get/sales/12' => Http::response('42'),
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $this->get('http://akevas.test/products?min_price=10000')
            ->assertOk()
            ->assertSee('Filtres')
            ->assertSee('Mode de vente')
            ->assertSee('Sac Cuir Douala')
            ->assertSee('35 000 Fcfa');
    }

    public function test_category_page_renders_category_and_products(): void
    {
        Http::fake([
            '*/category/by-url/chaussures' => Http::response([
                'data' => [
                    'id' => 5,
                    'category_name' => 'Chaussures',
                    'category_url' => 'chaussures',
                    'description' => 'Toutes les paires tendance',
                ],
            ]),
            '*/product/by-category/chaussures*' => Http::response([
                'data' => [
                    [
                        'id' => 'uuid-20',
                        'product_name' => 'Mocassins Classiques',
                        'product_url' => 'mocassins-classiques',
                        'product_price' => 18000,
                        'product_profile' => 'https://api-akevas.akevas.com/storage/moc.jpg',
                    ],
                ],
            ]),
            '*/list/reviews/shop/12' => Http::response(['data' => []]),
            '*/get/sales/12' => Http::response('42'),
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $this->get('http://akevas.test/c/chaussures')
            ->assertOk()
            ->assertSee('Chaussures')
            ->assertSee('Mocassins Classiques')
            ->assertSee('18 000 FCFA');
    }

    public function test_shops_list_and_shop_detail_render_correctly(): void
    {
        Http::fake([
            '*/all/shops' => Http::response([
                'data' => [
                    [
                        'shop_id' => 12,
                        'shop_name' => 'Kamer Tech',
                        'shop_description' => 'Accessoires et smartphones',
                        'town' => 'Yaoundé',
                        'products_count' => 24,
                        'review_average' => 4.9,
                    ],
                ],
            ]),
            '*/shop/12' => Http::response([
                'data' => [
                    'id' => 12,
                    'isSeller' => 1,
                    'created_at' => '2026-07-01T10:00:00.000000Z',
                    'shop' => [
                        'shop_id' => 12,
                        'shop_name' => 'Kamer Tech',
                        'shop_key' => 'Kamer Tech',
                        'shop_description' => 'Accessoires et smartphones',
                        'town' => 'Yaoundé',
                        'quarter' => 'Bastos',
                        'review_average' => 4.9,
                        'reviewCount' => 15,
                        'products' => [
                            [
                                'id' => 'uuid-30',
                                'product_name' => 'Écouteurs Sans Fil',
                                'product_url' => 'ecouteurs-sans-fil',
                                'product_price' => 12000,
                                'product_profile' => 'https://api-akevas.akevas.com/storage/ear.jpg',
                            ],
                        ],
                    ],
                ],
            ]),
            '*/list/reviews/shop/12' => Http::response(['data' => []]),
            '*/get/sales/12' => Http::response('42'),
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $this->get('http://akevas.test/shops')
            ->assertOk()
            ->assertSee('Kamer Tech')
            ->assertSee('Yaoundé');

        $this->get('http://akevas.test/shop/12')
            ->assertOk()
            ->assertSee('Kamer Tech')
            ->assertSee('Bastos')
            ->assertSee('Écouteurs Sans Fil')
            ->assertSee('12 000 Fcfa')
            ->assertSee('Boutique vérifiée');
    }

    public function test_product_catalog_infinite_scroll_loads_next_page(): void
    {
        Http::fake([
            '*/all/products*page=2*' => Http::response([
                'data' => [
                    [
                        'id' => 'uuid-page-2',
                        'product_name' => 'Montre Automatique Page 2',
                        'product_url' => 'montre-page-2',
                        'product_price' => 45000,
                        'product_quantity' => 8,
                        'product_profile' => 'https://api.akevas.com/storage/watch.jpg',
                    ],
                ],
                'meta' => ['current_page' => 2, 'last_page' => 2, 'total' => 2],
            ]),
        ]);

        Livewire::test(ProductCatalog::class, [
            'products' => [
                [
                    'id' => 'uuid-page-1',
                    'product_name' => 'Produit Page 1',
                    'product_url' => 'produit-page-1',
                    'product_price' => 15000,
                    'product_quantity' => 10,
                    'product_profile' => 'https://api.akevas.com/storage/p1.jpg',
                ],
            ],
            'meta' => ['current_page' => 1, 'last_page' => 2, 'total' => 2],
            'filters' => ['mode' => 'normal', 'sort' => 'popular'],
        ])
            ->assertSee('Produit Page 1')
            ->call('loadMore')
            ->assertSet('currentPage', 2)
            ->assertSee('Montre Automatique Page 2')
            ->assertSee('Vous avez parcouru tous les produits disponibles');
    }
}
