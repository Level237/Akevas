<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ClientAccountAndAuthTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Cache::flush();
    }

    public function test_client_can_register_and_access_account_and_orders(): void
    {
        Http::fake([
            '*/register' => Http::response(['access_token' => 'init-token'], 200),
            '*/login/mobile' => Http::response([
                'success' => true,
                'data' => [
                    'access_token' => 'client-jwt-token',
                    'refresh_token' => 'client-refresh-token',
                    'expires_in' => 3600,
                    'user' => [
                        'id' => 99,
                        'name' => 'Jean Client',
                        'phone_number' => '699111222',
                        'email' => 'jean@akevas.com',
                        'role_id' => 3,
                    ],
                ],
            ], 200),
            '*/v1/current/user' => Http::response([
                'id' => 99,
                'userName' => 'Jean Client',
                'phone_number' => '699111222',
                'email' => 'jean@akevas.com',
            ]),
            '*/v1/current/stats' => Http::response([
                'total_orders' => 3,
                'total_amount' => 75000,
                'orders_in_progress' => 1,
            ]),
            '*/v1/list/orders' => Http::response([
                'data' => [
                    [
                        'id' => 501,
                        'total' => 31000,
                        'status' => '1',
                        'quarter_delivery' => 'Bonapriso',
                        'created_at' => '2026-12-18',
                    ],
                ],
            ]),
            '*/v1/user/show/order/501' => Http::response([
                'data' => [
                    'transaction_ref' => 'TX-501',
                    'price' => 31000,
                    'order' => [[
                        'id' => 501,
                        'status' => '1',
                        'userName' => 'Jean Client',
                        'userPhone' => '699111222',
                        'quarter_delivery' => 'Bonapriso',
                        'fee_of_shipping' => 1000,
                        'payment_method' => '0',
                        'created_at' => '2026-12-18T10:00:00Z',
                        'order_details' => [[
                            'id' => 1,
                            'quantity' => 2,
                            'price' => 15000,
                            'product' => [
                                'product_name' => 'Sneakers Pro',
                                'product_price' => 15000,
                                'product_profile' => 'https://api.akevas.com/storage/p1.jpg',
                            ],
                        ]],
                    ]],
                ],
            ]),
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $this->post('http://akevas.test/register', [
            'userName' => 'Jean Client',
            'email' => 'jean@akevas.com',
            'phone_number' => '699111222',
            'residence' => 'Douala',
            'password' => 'secret1234',
            'password_confirmation' => 'secret1234',
        ])->assertRedirect('http://akevas.test/account');

        $this->get('http://akevas.test/account')
            ->assertOk()
            ->assertSee('Jean Client')
            ->assertSee('75 000 FCFA')
            ->assertSee('Commande #501')
            ->assertSee('31 000 FCFA');

        $this->get('http://akevas.test/orders')
            ->assertOk()
            ->assertSee('Bonapriso')
            ->assertSee('En livraison');

        $this->get('http://akevas.test/orders/501')
            ->assertOk()
            ->assertSee('TX-501')
            ->assertSee('Sneakers Pro')
            ->assertSee('Bonapriso');

        $this->get('http://akevas.test/profile')
            ->assertOk()
            ->assertSee('Jean Client')
            ->assertSee('Enregistrer les modifications');
    }

    public function test_forgot_password_otp_and_reset_flow_works(): void
    {
        Http::fake([
            '*/password/forgot' => Http::response(['status' => 200]),
            '*/password/verify' => Http::response(['success' => true, 'temp_token' => 'temp-reset-tok']),
            '*/password/reset' => Http::response(['status' => 200]),
        ]);

        $this->post('http://akevas.test/forgot-password', [
            'email' => 'jean@akevas.com',
        ])->assertRedirect('http://akevas.test/verify-otp');

        $this->post('http://akevas.test/verify-otp', [
            'email' => 'jean@akevas.com',
            'otp' => '123456',
        ])->assertRedirect('http://akevas.test/reset-password');

        $this->post('http://akevas.test/reset-password', [
            'password' => 'newpass1234',
            'password_confirmation' => 'newpass1234',
        ])->assertRedirect('http://akevas.test/login');
    }

    public function test_register_page_renders_api_town_and_quarter_selects_and_geo_endpoint(): void
    {
        Http::fake([
            '*/towns' => Http::response([
                ['id' => 1, 'town_name' => 'Douala'],
                ['id' => 2, 'town_name' => 'Yaoundé'],
            ], 200),
            '*/quarters' => Http::response([
                'data' => [
                    ['id' => 10, 'quarter_name' => 'Bonapriso', 'town_id' => 1, 'town_name' => 'Douala'],
                    ['id' => 11, 'quarter_name' => 'Bastos', 'town_id' => 2, 'town_name' => 'Yaoundé'],
                ],
            ], 200),
        ]);

        $response = $this->get('http://akevas.test/register');

        $response->assertOk();
        $response->assertSee('<select', false);
        $response->assertSee('id="town_id"', false);
        $response->assertSee('id="residence"', false);
        $response->assertSee('Douala');
        $response->assertSee('Bonapriso');
        $response->assertDontSee('name="town_id"'."\n".'                                        type="text"', false);
        $response->assertDontSee('name="residence"'."\n".'                                        type="text"', false);

        $geoResponse = $this->getJson('http://akevas.test/_geo/locations');

        $geoResponse->assertOk()
            ->assertJsonCount(2, 'towns')
            ->assertJsonCount(2, 'quarters')
            ->assertJsonPath('towns.0.town_name', 'Douala')
            ->assertJsonPath('quarters.0.quarter_name', 'Bonapriso');
    }

    public function test_register_page_keeps_selects_even_when_geo_api_fails(): void
    {
        Http::fake([
            '*/towns' => Http::response(['message' => 'Unavailable'], 503),
            '*/quarters' => Http::response(['message' => 'Unavailable'], 503),
        ]);

        $response = $this->get('http://akevas.test/register');

        $response->assertOk();
        $response->assertSee('<select', false);
        $response->assertSee('id="town_id"', false);
        $response->assertSee('id="residence"', false);
        $content = $response->getContent();
        $this->assertDoesNotMatchRegularExpression('/<input[^>]*name="(town_id|residence)"/i', $content);
    }

    public function test_authenticated_header_and_dashboard_show_user_avatar_and_font_awesome_icons(): void
    {
        app(\App\Core\Auth\PortalSessionManager::class)->store(
            portal: \App\Core\Auth\Portal::Client,
            accessToken: 'client-jwt-token',
            refreshToken: 'client-refresh-token',
            user: [
                'id' => 99,
                'userName' => 'Jean Client',
                'name' => 'Jean Client',
                'phone_number' => '699111222',
                'email' => 'jean@akevas.com',
                'role_id' => 3,
                'profile' => 'https://api.akevas.com/storage/avatars/jean.jpg',
            ],
            expiresIn: 3600,
        );

        Http::fake([
            '*/v1/current/user' => Http::response([
                'id' => 99,
                'userName' => 'Jean Client',
                'phone_number' => '699111222',
                'email' => 'jean@akevas.com',
                'profile' => 'https://api.akevas.com/storage/avatars/jean.jpg',
            ]),
            '*/v1/current/stats' => Http::response([
                'total_orders' => 2,
                'total_amount' => 45000,
                'orders_in_progress' => 1,
            ]),
            '*/v1/list/orders' => Http::response(['data' => []]),
            '*/all/genders' => Http::response(['data' => []]),
            '*/categories/with-parent-id-null' => Http::response(['data' => []]),
        ]);

        $response = $this->get('http://akevas.test/account');

        $response->assertOk()
            ->assertSee('font-awesome/6.7.2/css/all.min.css', false)
            ->assertSee('https://api.akevas.com/storage/avatars/jean.jpg', false)
            ->assertSee('JC')
            ->assertSee('fa-solid fa-gauge-high', false)
            ->assertSee('fa-solid fa-box', false)
            ->assertSee('fa-solid fa-cart-shopping', false)
            ->assertSee('fa-solid fa-wallet', false)
            ->assertSee('fa-solid fa-truck-fast', false);
    }
}
