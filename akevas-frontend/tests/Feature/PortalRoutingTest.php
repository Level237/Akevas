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
        $this->get('http://admin.akevas.test/')
            ->assertRedirect('http://admin.akevas.test/login');

        $this->get('http://seller.akevas.test/')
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
        ]);

        // Connexion vendeur sur seller.akevas.test
        $this->post('http://seller.akevas.test/login', [
            'phone_number' => '699000001',
            'password' => 'secret1234',
        ])->assertRedirect('http://seller.akevas.test');

        // Accès autorisé au dashboard vendeur
        $this->get('http://seller.akevas.test/')
            ->assertOk()
            ->assertSee('Portail Vendeur')
            ->assertSee('Boutique Test');

        // Isolation stricte : la session vendeur ne donne PAS accès à admin.akevas.test
        $this->get('http://admin.akevas.test/')
            ->assertRedirect('http://admin.akevas.test/login');
    }
}
