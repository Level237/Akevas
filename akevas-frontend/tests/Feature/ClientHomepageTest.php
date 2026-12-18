<?php

namespace Tests\Feature;

use App\Modules\Client\Livewire\SearchBar;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class ClientHomepageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
    }

    public function test_homepage_renders_all_sections_from_akevas_api(): void
    {
        Http::fake([
            '*/all/genders' => Http::response([
                'data' => [
                    ['id' => 1, 'gender_name' => 'Homme'],
                    ['id' => 2, 'gender_name' => 'Femme'],
                ],
            ]),
            '*/get/profile/shop' => Http::response([
                'data' => [
                    ['url' => '10', 'profile' => 'https://api-akevas.akevas.com/storage/shop1.jpg'],
                ],
            ]),
            '*/home/shops' => Http::response([
                'data' => [
                    [
                        'shop_id' => 10,
                        'shop_name' => 'Maison Douala Chic',
                        'shop_profile' => 'https://api-akevas.akevas.com/storage/shop1.jpg',
                        'town' => 'Douala',
                        'products_count' => 18,
                        'review_average' => 4.8,
                    ],
                ],
            ]),
            '*/home/products' => Http::response([
                'data' => [
                    [
                        'id' => 101,
                        'product_name' => 'Sneakers Runner Pro',
                        'product_url' => 'sneakers-runner-pro',
                        'product_price' => 25000,
                        'product_profile' => 'https://api-akevas.akevas.com/storage/p1.jpg',
                        'shop_name' => 'Maison Douala Chic',
                        'isWholeSale' => true,
                        'review_average' => 4.9,
                    ],
                ],
            ]),
            '*/categories/with-parent-id-null' => Http::response([
                'data' => [
                    [
                        'id' => 5,
                        'category_name' => 'Chaussures',
                        'category_url' => 'chaussures',
                        'category_profile' => 'https://api-akevas.akevas.com/storage/cat1.jpg',
                        'description' => 'Toutes les chaussures tendance',
                    ],
                ],
            ]),
        ]);

        $response = $this->get('http://akevas.test/');

        $response->assertOk()
            ->assertSee('Devenez Vendeur')
            ->assertSee('Maison Douala Chic')
            ->assertSee('Douala')
            ->assertSee('Sneakers Runner Pro')
            ->assertSee('25 000 FCFA')
            ->assertSee('Gros dispo')
            ->assertSee('Chaussures');
    }

    public function test_livewire_search_bar_displays_api_results(): void
    {
        Http::fake([
            '*/search/iphone/0' => Http::response([
                'products' => [
                    [
                        'id' => 77,
                        'product_name' => 'iPhone 15 Pro',
                        'product_url' => 'iphone-15-pro',
                        'product_price' => 650000,
                        'product_profile' => 'https://api-akevas.akevas.com/storage/iphone.jpg',
                    ],
                ],
                'shops' => [
                    [
                        'shop_id' => 9,
                        'shop_name' => 'Tech Cameroun',
                        'town' => 'Yaoundé',
                    ],
                ],
            ]),
        ]);

        Livewire::test(SearchBar::class)
            ->set('query', 'iphone')
            ->assertSet('open', true)
            ->assertSee('iPhone 15 Pro')
            ->assertSee('650 000 FCFA')
            ->assertSee('Tech Cameroun');
    }
}
