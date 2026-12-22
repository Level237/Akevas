<?php

namespace Tests\Feature;

use App\Modules\Client\Livewire\CategoryMenuDrawer;
use App\Modules\Client\Livewire\MobileSearchModal;
use App\Modules\Client\Livewire\ProductCatalog;
use App\Modules\Client\Livewire\ShopSearchModal;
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
            '*/all/shops*' => Http::response([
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
            ->assertSee('Marketplace')
            ->assertSee('Kamer Tech')
            ->assertSee('Yaoundé')
            ->assertSee('Voir la boutique');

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
            ->assertSee('Montre Automatique Page 2');
    }

    public function test_gender_page_renders_collection_shops_products_and_categories(): void
    {
        Http::fake([
            '*/current/gender/2' => Http::response([
                'data' => [
                    'id' => 2,
                    'gender_name' => 'Femme',
                    'gender_profile' => 'https://api.akevas.com/storage/genders/femme.jpg',
                    'gender_description' => 'Découvrez notre collection exclusive pour femmes - Du style pour tous les jours',
                    'shops' => [
                        [
                            'shop_id' => 91,
                            'shop_name' => 'mkbo-l1vru',
                            'shop_profile' => 'https://api.akevas.com/storage/shops/mkbo.jpg',
                            'categories' => [['category_name' => 'Vêtements']],
                            'products_count' => 14,
                            'review_average' => 4.8,
                        ],
                    ],
                    'products' => [
                        [
                            'id' => 'uuid-femme-1',
                            'product_name' => 'Robe Wax Chic',
                            'product_url' => 'robe-wax-chic',
                            'product_price' => 22000,
                            'product_quantity' => 5,
                            'product_profile' => 'https://api.akevas.com/storage/products/robe.jpg',
                        ],
                    ],
                    'categories' => [
                        [
                            'id' => 10,
                            'category_name' => 'Robes & Tenues',
                            'category_url' => 'robes-tenues',
                            'category_profile' => 'https://api.akevas.com/storage/categories/robes.jpg',
                        ],
                    ],
                ],
            ]),
            '*/all/genders' => Http::response(['data' => [
                ['id' => 2, 'gender_name' => 'Femme'],
                ['id' => 1, 'gender_name' => 'Homme'],
                ['id' => 3, 'gender_name' => 'Enfant'],
            ]]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $this->get('http://akevas.test/home?gender=femme')
            ->assertOk()
            ->assertSee('Collection Femme')
            ->assertSee('Découvrez notre collection exclusive pour femmes')
            ->assertSee('Boutiques Femme')
            ->assertSee('mkbo-l1vru')
            ->assertSee('Produits Femme')
            ->assertSee('Robe Wax Chic')
            ->assertSee('Découvrez nos catégories Femme')
            ->assertSee('Robes & Tenues');

        $this->get('http://akevas.test/gender/2')
            ->assertRedirect('http://akevas.test/home?gender=femme');
    }

    public function test_category_menu_drawer_loads_categories_by_gender_tabs(): void
    {
        Http::fake([
            '*/current/gender/categories/1' => Http::response([
                'data' => [
                    'id' => 1,
                    'gender_name' => 'Homme',
                    'categories' => [
                        [
                            'id' => 1,
                            'category_name' => 'Vêtements',
                            'category_url' => 'vetements',
                            'category_profile' => 'https://api.akevas.com/storage/cat-vetements.jpg',
                        ],
                    ],
                ],
            ]),
            '*/current/gender/categories/2' => Http::response([
                'data' => [
                    'id' => 2,
                    'gender_name' => 'Femme',
                    'categories' => [
                        [
                            'id' => 2,
                            'category_name' => 'Bijoux',
                            'category_url' => 'bijoux',
                            'category_profile' => 'https://api.akevas.com/storage/cat-bijoux.jpg',
                        ],
                    ],
                ],
            ]),
        ]);

        Livewire::test(CategoryMenuDrawer::class)
            ->call('ensureLoaded')
            ->assertSet('open', true)
            ->assertSet('activeGenderId', 1)
            ->assertSee('Vêtements')
            ->call('selectGender', 2)
            ->assertSet('activeGenderId', 2)
            ->assertSee('Bijoux');
    }

    public function test_mobile_search_modal_searches_api_and_stores_recent_searches(): void
    {
        Http::fake([
            '*/search/sac/0' => Http::response([
                'shops' => [
                    [
                        'shop_id' => 44,
                        'shop_name' => 'Sac Express',
                        'shop_description' => 'Maroquinerie premium',
                        'shop_profile' => 'https://api.akevas.com/storage/shop-sac.jpg',
                    ],
                ],
                'products' => [
                    [
                        'id' => 'uuid-sac-1',
                        'product_name' => 'Sac à main cuir',
                        'product_url' => 'sac-a-main-cuir',
                        'product_price' => 19500,
                        'product_profile' => 'https://api.akevas.com/storage/sac-cuir.jpg',
                    ],
                ],
            ]),
        ]);

        Livewire::test(MobileSearchModal::class)
            ->dispatch('open-mobile-search')
            ->assertSet('open', true)
            ->assertSee('Recherches récentes')
            ->set('query', 'sac')
            ->assertSee('Sac Express')
            ->assertSee('Sac à main cuir')
            ->assertSee('19 500 FCFA')
            ->call('clearQuery')
            ->assertSee('sac');
    }

    public function test_shop_search_modal_searches_shops_from_api(): void
    {
        Http::fake([
            '*/search/mode/0' => Http::response([
                'shops' => [
                    [
                        'shop_id' => 77,
                        'shop_key' => 'mode-douala',
                        'shop_name' => 'Mode Douala',
                        'shop_description' => 'Prêt-à-porter tendance',
                        'shop_profile' => 'https://api.akevas.com/storage/mode.jpg',
                        'products_count' => 18,
                    ],
                ],
                'products' => [],
            ]),
        ]);

        Livewire::test(ShopSearchModal::class)
            ->call('openModal')
            ->assertSet('open', true)
            ->assertSee('Recherchez parmi nos boutiques')
            ->set('query', 'mode')
            ->assertSee('mode-douala')
            ->assertSee('Prêt-à-porter tendance')
            ->assertSee('18 produits');
    }

    public function test_category_children_endpoint_returns_grouped_subcategories(): void
    {
        Http::fake([
            '*/category/gender/1*' => Http::response([
                'Homme' => [
                    ['id' => 11, 'category_name' => 'Chemises', 'category_url' => 'chemises-homme'],
                ],
                'Femme' => [
                    ['id' => 12, 'category_name' => 'Robes', 'category_url' => 'robes-femme'],
                ],
            ]),
        ]);

        $this->getJson('http://akevas.test/_categories/1/children')
            ->assertOk()
            ->assertJsonPath('groups.Homme.0.category_name', 'Chemises')
            ->assertJsonPath('groups.Femme.0.category_name', 'Robes');
    }

    public function test_support_and_legal_pages_render_correctly(): void
    {
        Http::fake([
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $this->get('http://akevas.test/contact')
            ->assertOk()
            ->assertSee('Contactez le support')
            ->assertSee('support@akevas.com');

        $this->post('http://akevas.test/contact', [
            'name' => 'Paul Mbarga',
            'email' => 'paul@exemple.com',
            'subject' => 'Question commande',
            'message' => 'Bonjour, je souhaite vérifier le statut de ma commande.',
        ])->assertRedirect('http://akevas.test/contact');

        $this->get('http://akevas.test/legal-terms')
            ->assertOk()
            ->assertSee('Termes légaux')
            ->assertSee('TEMER BTP SARL');

        $this->get('http://akevas.test/privacy-policy')
            ->assertOk()
            ->assertSee('Politique de confidentialité');

        $this->get('http://akevas.test/terms-of-use')
            ->assertOk()
            ->assertSee('Conditions d\'utilisation', false);
    }

    public function test_mobile_deep_link_well_known_endpoints_and_shop_app_banner(): void
    {
        config()->set('akevas.mobile.android_package', 'com.level.akevas');
        config()->set('akevas.mobile.android_sha256_fingerprints', ['AA:BB:CC:11:22:33']);
        config()->set('akevas.mobile.ios_team_id', 'TEAM123456');
        config()->set('akevas.mobile.ios_bundle_id', 'com.level.akevas');

        $this->get('http://akevas.test/.well-known/assetlinks.json')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('0.target.namespace', 'android_app')
            ->assertJsonPath('0.target.package_name', 'com.level.akevas')
            ->assertJsonPath('0.target.sha256_cert_fingerprints.0', 'AA:BB:CC:11:22:33');

        $this->get('http://akevas.test/.well-known/apple-app-site-association')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonPath('applinks.details.0.appID', 'TEAM123456.com.level.akevas')
            ->assertJsonPath('applinks.details.0.paths.0', '/shop/*')
            ->assertJsonPath('applinks.details.0.paths.1', '/produit/*');

        Http::fake([
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
            '*/shop/962ecc77-66ef-452e-91ee-7c76c9fed345' => Http::response([
                'data' => [
                    'shop' => [
                        'shop_id' => '962ecc77-66ef-452e-91ee-7c76c9fed345',
                        'shop_name' => 'Akevas Luxury',
                        'shop_key' => 'akev-12345',
                        'products' => [],
                    ],
                ],
            ]),
            '*/list/reviews/shop/*' => Http::response(['data' => []]),
        ]);

        $this->get('http://akevas.test/shop/962ecc77-66ef-452e-91ee-7c76c9fed345')
            ->assertOk()
            ->assertSee('akevas://shop/962ecc77-66ef-452e-91ee-7c76c9fed345', false)
            ->assertSee('Akevas Mobile');
    }
}
