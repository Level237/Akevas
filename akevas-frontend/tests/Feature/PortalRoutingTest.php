<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PortalRoutingTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_client_home_is_publicly_accessible_on_client_domain(): void
    {
        Http::fake([
            '*' => Http::response(['data' => []], 200),
        ]);

        $response = $this->get('http://akevas.test/');

        $response->assertOk();
        $response->assertSee('Boutiques en vedette');
        $response->assertSee('Produits Premium');
    }

    public function test_protected_portals_redirect_guests_to_their_own_subdomain_login(): void
    {
        $this->get('http://ops.akevas.test/')
            ->assertRedirect('http://ops.akevas.test/login')
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertHeader('X-Frame-Options', 'DENY');

        // La page d'accueil vendeur est désormais publique ; le tableau de bord est protégé
        $this->get('http://seller.akevas.test/')
            ->assertOk()
            ->assertSee('Développez votre business avec Akevas');

        $this->get('http://seller.akevas.test/seller/dashboard')
            ->assertRedirect('http://seller.akevas.test/login');

        $this->get('http://delivery.akevas.test/')
            ->assertRedirect('http://delivery.akevas.test/login');
    }

    public function test_seller_login_stores_encrypted_bff_session_and_isolates_from_admin(): void
    {
        Http::fake([
            '*/login/mobile' => Http::response([
                'success' => true,
                'data' => [
                    'access_token' => 'fake-seller-jwt-token',
                    'refresh_token' => 'fake-seller-refresh-token',
                    'expires_in' => 3600,
                    'user' => [
                        'id' => 42,
                        'name' => 'Boutique Test',
                        'phone_number' => '699000001',
                        'role_id' => 2,
                    ],
                ],
            ], 200),
            '*/v1/current/seller' => Http::response([
                'data' => [
                    'isSeller' => 1,
                    'shop' => [
                        'shop_id' => 7,
                        'shop_name' => 'Boutique Test',
                        'state' => '1',
                        'level' => '3',
                        'coins' => 2500,
                        'images' => [],
                    ],
                ],
            ], 200),
            '*/v1/seller/orders' => Http::response(['data' => []], 200),
            '*/v1/seller/recents/notifications' => Http::response(['data' => []], 200),
        ]);

        // Connexion vendeur sur seller.akevas.test
        $this->post('http://seller.akevas.test/login', [
            'phone_number' => '699000001',
            'password' => 'secret1234',
        ])->assertRedirect('http://seller.akevas.test/seller/dashboard');

        // Accès autorisé au dashboard vendeur
        $this->get('http://seller.akevas.test/seller/dashboard')
            ->assertOk()
            ->assertSee('Statistiques de votre boutique')
            ->assertSee('Boutique Test');

        // Isolation stricte : la session vendeur ne donne PAS accès à ops.akevas.test
        $this->get('http://ops.akevas.test/')
            ->assertRedirect('http://ops.akevas.test/login');
    }
}
