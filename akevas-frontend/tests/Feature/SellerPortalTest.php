<?php

namespace Tests\Feature;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use App\Modules\Seller\Livewire\CoinRechargeFlow;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\TestCase;

class SellerPortalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function authenticateSeller(): void
    {
        app(PortalSessionManager::class)->store(
            portal: Portal::Seller,
            accessToken: 'fake-seller-token',
            refreshToken: 'fake-seller-refresh',
            user: [
                'id' => 10,
                'userName' => 'Kamer Style',
                'email' => 'seller@akevas.test',
                'phone_number' => '699112233',
                'role_id' => 2,
            ],
            expiresIn: 3600,
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function sellerPayload(array $overrides = []): array
    {
        return array_replace_recursive([
            'data' => [
                'isSeller' => 1,
                'last_feedbacks_product_verification' => 1,
                'products_count' => 12,
                'orders_count' => 4,
                'total_revenue' => 185000,
                'shop' => [
                    'shop_id' => 55,
                    'shop_name' => 'Kamer Style',
                    'shop_description' => 'Mode urbaine à Douala',
                    'state' => '1',
                    'level' => '3',
                    'coins' => 3000,
                    'town_id' => 1,
                    'quarter_id' => 2,
                    'images' => [],
                    'categories' => [['id' => 3]],
                ],
            ],
        ], $overrides);
    }

    public function test_public_seller_pages_render_correctly(): void
    {
        Http::fake([
            '*/list/subscriptions' => Http::response([
                'data' => [
                    ['id' => 1, 'subscription_name' => 'Pack Starter', 'subscription_price' => 1500, 'subscription_duration' => 15],
                ],
            ], 200),
            '*' => Http::response(['data' => []], 200),
        ]);

        $this->get('http://seller.akevas.test/')
            ->assertOk()
            ->assertSee('DEVENEZ VENDEUR SUR AKEVAS')
            ->assertSee('Guide du vendeur')
            ->assertSee('Devenir vendeur pro')
            ->assertSee('Développez votre business avec Akevas')
            ->assertSee('Commencer maintenant')
            ->assertSee('Vendez sans limites')
            ->assertSee('Logistique simplifiée')
            ->assertSee('Paiements sécurisés')
            ->assertSee('2M+');

        $this->get('http://seller.akevas.test/seller/guide')
            ->assertOk()
            ->assertSee('Guide du vendeur Akevas')
            ->assertSee('Tout ce que vous devez savoir pour réussir sur notre marketplace')
            ->assertSee('Démarrage')
            ->assertSee('Produits')
            ->assertSee('Livraison')
            ->assertSee('Paiements')
            ->assertSee('Performance')
            ->assertSee('Prêt à commencer votre aventure ?');

        $this->get('http://seller.akevas.test/help')
            ->assertOk()
            ->assertSee('Centre d\'aide vendeur');

        $this->get('http://seller.akevas.test/login')
            ->assertOk()
            ->assertSee('Connexion Espace Vendeur');

        $this->get('http://seller.akevas.test/seller-registration')
            ->assertRedirect('http://seller.akevas.test/seller-registration/personal-info');

        $this->get('http://seller.akevas.test/seller-registration/personal-info')
            ->assertOk()
            ->assertSee('Informations Personnelles')
            ->assertSee('Remplissez vos informations personnelles pour commencer')
            ->assertSee('Date de naissance')
            ->assertSee('Nationalité')
            ->assertDontSee('Identification nationales')
            ->assertDontSee('Informations de la Boutique');
    }

    public function test_seller_registration_guards_prevent_skipping_steps(): void
    {
        $this->get('http://seller.akevas.test/seller-registration/identity-info')
            ->assertRedirect('http://seller.akevas.test/seller-registration/personal-info');

        $this->get('http://seller.akevas.test/seller-registration/shop-info')
            ->assertRedirect('http://seller.akevas.test/seller-registration/personal-info');

        $this->get('http://seller.akevas.test/seller-registration/seller-type')
            ->assertRedirect('http://seller.akevas.test/seller-registration/personal-info');

        $this->get('http://seller.akevas.test/seller-registration/address-info')
            ->assertRedirect('http://seller.akevas.test/seller-registration/personal-info');

        $this->get('http://seller.akevas.test/seller-registration/security-info')
            ->assertRedirect('http://seller.akevas.test/seller-registration/personal-info');
    }

    public function test_seller_registration_full_six_step_flow_and_bff_endpoints(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');

        Http::fake([
            '*/check/email-and-phone-number' => Http::response(['exists' => false], 200),
            '*/get/category/by-gender/1' => Http::response([
                'categories' => [['id' => 10, 'category_name' => 'Chaussures']],
            ], 200),
            '*/towns' => Http::response([['id' => 1, 'town_name' => 'Douala']], 200),
            '*/quarters' => Http::response(['data' => [['id' => 2, 'quarter_name' => 'Akwa', 'town_id' => 1]]], 200),
            '*/create/seller' => Http::response(['success' => true], 201),
            '*/login/mobile' => Http::response([
                'data' => [
                    'access_token' => 'new-seller-token',
                    'refresh_token' => 'new-seller-refresh',
                    'expires_in' => 3600,
                    'user' => ['id' => 50, 'userName' => 'Paul Shop', 'role_id' => 2],
                ],
            ], 200),
        ]);

        // Endpoints BFF utilisés par les étapes
        $this->getJson('http://seller.akevas.test/_seller/categories-by-gender/1')
            ->assertOk()
            ->assertJsonPath('categories.0.category_name', 'Chaussures');

        $this->getJson('http://seller.akevas.test/_seller/locations')
            ->assertOk()
            ->assertJsonPath('towns.0.town_name', 'Douala')
            ->assertJsonPath('quarters.0.quarter_name', 'Akwa');

        // Étape 1 : Informations personnelles
        $this->post('http://seller.akevas.test/seller-registration/personal-info', [
            'firstName' => 'Paul',
            'lastName' => 'Mbarga',
            'email' => 'paul@shop.cm',
            'phone_number' => '699123456',
            'birthDate' => '1995-05-10',
            'nationality' => 'Camerounaise',
        ])->assertRedirect('http://seller.akevas.test/seller-registration/identity-info');

        // Impossible de sauter l'étape 2 vers l'étape 3
        $this->get('http://seller.akevas.test/seller-registration/shop-info')
            ->assertRedirect('http://seller.akevas.test/seller-registration/identity-info');

        // Étape 2 : Identification nationale
        $this->get('http://seller.akevas.test/seller-registration/identity-info')
            ->assertOk()
            ->assertSee('Identification nationales');

        $this->post('http://seller.akevas.test/seller-registration/identity-info', [
            'identity_card_in_front' => UploadedFile::fake()->image('front.jpg'),
            'identity_card_in_back' => UploadedFile::fake()->image('back.jpg'),
            'identity_card_with_the_person' => UploadedFile::fake()->image('selfie.jpg'),
        ])->assertRedirect('http://seller.akevas.test/seller-registration/shop-info');

        // Impossible de sauter l'étape 3 vers l'étape 4
        $this->get('http://seller.akevas.test/seller-registration/seller-type')
            ->assertRedirect('http://seller.akevas.test/seller-registration/shop-info');

        // Étape 3 : Informations boutique
        $this->get('http://seller.akevas.test/seller-registration/shop-info')
            ->assertOk()
            ->assertSee('Informations de la Boutique');

        $this->post('http://seller.akevas.test/seller-registration/shop-info', [
            'shop_name' => 'Paul Shop',
            'shop_description' => 'Boutique de chaussures et accessoires',
            'shop_gender' => '1',
            'categories' => ['10'],
            'shop_profile' => UploadedFile::fake()->image('logo.jpg'),
            'images' => [UploadedFile::fake()->image('shop1.jpg')],
        ])->assertRedirect('http://seller.akevas.test/seller-registration/seller-type');

        // Étape 4 : Informations vendeur
        $this->get('http://seller.akevas.test/seller-registration/seller-type')
            ->assertOk()
            ->assertSee('Informations Vendeur');

        $this->post('http://seller.akevas.test/seller-registration/seller-type', [
            'isWholesaler' => '1',
            'product_type' => '0',
        ])->assertRedirect('http://seller.akevas.test/seller-registration/address-info');

        // Étape 5 : Adresse
        $this->get('http://seller.akevas.test/seller-registration/address-info')
            ->assertOk()
            ->assertSee('Douala')
            ->assertSee('Akwa');

        $this->post('http://seller.akevas.test/seller-registration/address-info', [
            'town_id' => '1',
            'quarter_id' => '2',
        ])->assertRedirect('http://seller.akevas.test/seller-registration/security-info');

        // Étape 6 : Sécurité & soumission finale
        $this->get('http://seller.akevas.test/seller-registration/security-info')
            ->assertOk()
            ->assertSee('Sécurisez votre compte');

        $this->post('http://seller.akevas.test/seller-registration/security-info', [
            'password' => 'Secret1234!',
            'password_confirmation' => 'Secret1234!',
            'accept_terms' => '1',
        ])->assertRedirect('http://seller.akevas.test/seller/dashboard');

        Http::assertSent(fn ($req) => str_contains($req->url(), '/create/seller') && $req->method() === 'POST');
    }

    public function test_identity_info_and_shop_info_enable_client_side_image_compression(): void
    {
        \Illuminate\Support\Facades\Storage::fake('local');

        Http::fake([
            '*/check/email-and-phone-number' => Http::response(['exists' => false], 200),
            '*/get/category/by-gender/*' => Http::response(['categories' => []], 200),
        ]);

        $this->post('http://seller.akevas.test/seller-registration/personal-info', [
            'firstName' => 'Paul',
            'lastName' => 'Mbarga',
            'email' => 'paul2@shop.cm',
            'phone_number' => '699123457',
            'birthDate' => '1995-05-10',
            'nationality' => 'Camerounaise',
        ])->assertRedirect('http://seller.akevas.test/seller-registration/identity-info');

        $this->get('http://seller.akevas.test/seller-registration/identity-info')
            ->assertOk()
            ->assertSee('akevasCompressInput', false);

        $this->post('http://seller.akevas.test/seller-registration/identity-info', [
            'identity_card_in_front' => UploadedFile::fake()->image('front.jpg'),
            'identity_card_in_back' => UploadedFile::fake()->image('back.jpg'),
            'identity_card_with_the_person' => UploadedFile::fake()->image('selfie.jpg'),
        ])->assertRedirect('http://seller.akevas.test/seller-registration/shop-info');

        $this->get('http://seller.akevas.test/seller-registration/shop-info')
            ->assertOk()
            ->assertSee('akevasCompressInput', false);
    }

    public function test_seller_dashboard_renders_active_state(): void
    {
        $this->authenticateSeller();

        Http::fake([
            '*/v1/current/seller' => Http::response($this->sellerPayload(), 200),
            '*/v1/seller/orders' => Http::response([
                'data' => [
                    ['id' => 101, 'status' => '0', 'total_amount' => 25000, 'userName' => 'Alice', 'created_at' => '2026-12-19'],
                ],
            ], 200),
            '*/v1/seller/recents/notifications' => Http::response([
                'data' => [
                    ['id' => 9, 'title' => 'Nouvelle commande', 'message' => 'Commande #101 reçue'],
                ],
            ], 200),
        ]);

        $this->get('http://seller.akevas.test/seller/dashboard')
            ->assertOk()
            ->assertSee('Boutique approuvée')
            ->assertSee('185 000')
            ->assertSee('Commande #101')
            ->assertSee('1 produit(s) rejeté(s)');
    }

    public function test_seller_dashboard_handles_not_activated_state(): void
    {
        $this->authenticateSeller();

        Http::fake([
            '*/v1/current/seller' => Http::response($this->sellerPayload([
                'data' => ['isSeller' => 0, 'shop' => ['state' => '0']],
            ]), 200),
        ]);

        $this->get('http://seller.akevas.test/seller/dashboard')
            ->assertOk()
            ->assertSee("Compte en attente d'activation", false);
    }

    public function test_seller_products_listing_trash_rejected_and_creation(): void
    {
        $this->authenticateSeller();

        Http::fake([
            '*/v1/current/seller' => Http::response($this->sellerPayload(), 200),
            '*/v1/seller/products' => function ($request) {
                if ($request->method() === 'POST') {
                    return Http::response(['data' => ['id' => 200]], 201);
                }

                return Http::response([
                    'data' => [
                        ['id' => 1, 'product_url' => 'veste-cuir', 'product_name' => 'Veste Cuir', 'product_price' => 35000, 'product_quantity' => 5],
                    ],
                ], 200);
            },
            '*/v1/trash/products' => Http::response([
                'data' => [
                    ['id' => 2, 'product_url' => 'sac-supprime', 'product_name' => 'Sac Supprimé', 'product_price' => 12000, 'product_quantity' => 0],
                ],
            ], 200),
            '*/v1/reject/products' => Http::response([
                'data' => [
                    ['id' => 3, 'product_url' => 'montre-refusee', 'product_name' => 'Montre Refusée', 'product_price' => 8000, 'product_quantity' => 2, 'feedback' => 'Photo floue'],
                ],
            ], 200),
            '*/all/genders' => Http::response(['data' => [['id' => 1, 'gender_name' => 'Homme']]], 200),
            '*/categories' => Http::response(['data' => [['id' => 3, 'category_name' => 'Vêtements']]], 200),
            '*/v1/put/in/trash/*' => Http::response(['ok' => true], 200),
            '*/v1/restore/product/*' => Http::response(['ok' => true], 200),
        ]);

        $this->get('http://seller.akevas.test/seller/products')
            ->assertOk()
            ->assertSee('Veste Cuir');

        $this->get('http://seller.akevas.test/seller/products?s=1')
            ->assertOk()
            ->assertSee('Sac Supprimé')
            ->assertSee('Restaurer');

        $this->get('http://seller.akevas.test/seller/products?r=1')
            ->assertOk()
            ->assertSee('Montre Refusée')
            ->assertSee('Photo floue');

        $this->get('http://seller.akevas.test/seller/create-product')
            ->assertOk()
            ->assertSee('Publier le produit');

        $this->post('http://seller.akevas.test/seller/create-product', [
            'product_name' => 'Chemise Wax',
            'product_description' => 'Chemise coton wax cousue main',
            'product_price' => 15000,
            'product_quantity' => 10,
            'category_id' => '3',
            'gender_id' => '1',
            'product_profile' => UploadedFile::fake()->image('chemise.jpg'),
        ])->assertRedirect('http://seller.akevas.test/seller/products');

        $this->post('http://seller.akevas.test/seller/products/1/trash')
            ->assertRedirect('http://seller.akevas.test/seller/products');

        $this->post('http://seller.akevas.test/seller/products/2/restore')
            ->assertRedirect('http://seller.akevas.test/seller/products?s=1');
    }

    public function test_seller_orders_and_order_detail(): void
    {
        $this->authenticateSeller();

        Http::fake([
            '*/v1/current/seller' => Http::response($this->sellerPayload(), 200),
            '*/v1/seller/orders' => Http::response([
                'data' => [
                    [
                        'id' => 77,
                        'status' => '1',
                        'total_amount' => 45000,
                        'userName' => 'Paul Mbarga',
                        'quarter_delivery' => 'Akwa, Douala',
                        'created_at' => '2026-12-18',
                        'order_details' => [
                            ['id' => 1, 'quantity' => 2, 'product' => ['product_name' => 'Polo Classic', 'product_price' => 20000]],
                        ],
                    ],
                ],
            ], 200),
            '*/v1/seller/order/77' => Http::response([
                'data' => [
                    'id' => 77,
                    'status' => '1',
                    'total_amount' => 45000,
                    'fee_of_shipping' => 5000,
                    'userName' => 'Paul Mbarga',
                    'phone_number' => '677001122',
                    'quarter_delivery' => 'Akwa, Douala',
                    'created_at' => '2026-12-18',
                    'order_details' => [
                        ['id' => 1, 'quantity' => 2, 'product' => ['product_name' => 'Polo Classic', 'product_price' => 20000]],
                    ],
                ],
            ], 200),
        ]);

        $this->get('http://seller.akevas.test/orders')
            ->assertOk()
            ->assertSee('Commande #77')
            ->assertSee('Paul Mbarga');

        $this->get('http://seller.akevas.test/seller/orders/77')
            ->assertOk()
            ->assertSee('Polo Classic')
            ->assertSee('677001122');
    }

    public function test_coin_recharge_livewire_and_ticket_and_boosts(): void
    {
        $this->authenticateSeller();

        Http::fake([
            '*/v1/current/seller' => Http::response($this->sellerPayload(), 200),
            '*/v1/init/payment/coins' => Http::response([
                'data' => ['transaction_ref' => 'COIN-TX-999'],
            ], 200),
            '*/status/payin/coins' => Http::response([
                'data' => ['status' => 'COMPLETE'],
            ], 200),
            '*/v1/show/payment/coins/COIN-TX-999' => Http::response([
                'data' => ['status' => 'COMPLETE', 'coins' => 5000, 'amount' => 5000, 'operator' => 'cm.orange', 'created_at' => '2026-12-19'],
            ], 200),
            '*/list/subscriptions' => Http::response([
                'data' => [['id' => 1, 'subscription_name' => 'Boost Pro', 'subscription_price' => 2000, 'subscription_duration' => 30]],
            ], 200),
            '*/v1/boost/shop' => Http::response(['data' => ['status' => 1, 'paymentId' => 'BOOST-SHOP-1']], 200),
            '*/product/detail/polo-classic' => Http::response([
                'data' => ['id' => 12, 'product_url' => 'polo-classic', 'product_name' => 'Polo Classic', 'product_price' => 20000],
            ], 200),
            '*/v1/boost/product' => Http::response(['data' => ['status' => 1, 'paymentId' => 'BOOST-PROD-1']], 200),
        ]);

        $this->get('http://seller.akevas.test/recharge')
            ->assertOk()
            ->assertSee('Rechargez votre compte');

        Livewire::test(CoinRechargeFlow::class, ['initialCoins' => 3000])
            ->set('phone', '699112233')
            ->call('initiatePayment')
            ->assertSet('status', 'pending')
            ->assertSet('transactionRef', 'COIN-TX-999')
            ->call('checkStatus')
            ->assertSet('status', 'success');

        $this->get('http://seller.akevas.test/coins/ticket/COIN-TX-999')
            ->assertOk()
            ->assertSee('COIN-TX-999')
            ->assertSee('5 000 coins');

        $this->get('http://seller.akevas.test/seller/pro')
            ->assertOk()
            ->assertSee('Boost Pro');

        $this->post('http://seller.akevas.test/seller/pro/boost', [
            'subscription_id' => '1',
            'coins' => 2000,
        ])->assertRedirect('http://seller.akevas.test/seller/pro');

        $this->get('http://seller.akevas.test/seller/product/boost/polo-classic')
            ->assertOk()
            ->assertSee('Populaire 3 Jours');

        $this->post('http://seller.akevas.test/seller/product/boost', [
            'product_id' => '12',
            'boost_type' => 'boost_3d',
        ])->assertRedirect('http://seller.akevas.test/seller/products');
    }

    public function test_shop_editor_reviews_docs_notifications_account_and_catalogue(): void
    {
        $this->authenticateSeller();

        Http::fake([
            '*/v1/current/seller' => Http::response($this->sellerPayload(), 200),
            '*/list/reviews/shop/55' => Http::response([
                'data' => [['rating' => 5, 'comment' => 'Livraison rapide et article conforme.', 'user_name' => 'Sandrine']],
            ], 200),
            '*/towns' => Http::response(['data' => [['id' => 1, 'town_name' => 'Douala']]], 200),
            '*/quarters' => Http::response(['data' => [['id' => 2, 'quarter_name' => 'Akwa', 'town_id' => 1]]], 200),
            '*/all/genders' => Http::response(['data' => [['id' => 1, 'gender_name' => 'Femme']]], 200),
            '*/categories' => Http::response(['data' => [['id' => 3, 'category_name' => 'Robes']]], 200),
            '*/v1/seller/notifications' => Http::response([
                'data' => [['id' => 'n1', 'title' => 'Bienvenue', 'message' => 'Votre boutique est active.']],
            ], 200),
            '*/v1/seller/get/notification/n1' => Http::response([
                'data' => ['id' => 'n1', 'title' => 'Bienvenue', 'message' => 'Votre boutique est active.'],
            ], 200),
            '*/v1/seller/products' => Http::response([
                'data' => [['id' => 5, 'product_name' => 'Robe Midi', 'product_price' => 18000, 'product_quantity' => 4]],
            ], 200),
            '*/v1/update/seller' => Http::response(['ok' => true], 200),
            '*/v1/update/categories' => Http::response(['ok' => true], 200),
            '*/v1/update/docs' => Http::response(['ok' => true], 200),
        ]);

        $this->get('http://seller.akevas.test/shop-reviews')
            ->assertOk()
            ->assertSee('Livraison rapide et article conforme.')
            ->assertSee('Sandrine');

        $this->get('http://seller.akevas.test/shop/editor')
            ->assertOk()
            ->assertSee('Kamer Style')
            ->assertSee('Douala');

        $this->post('http://seller.akevas.test/shop/editor/general', [
            'shop_name' => 'Kamer Style Plus',
            'shop_description' => 'Nouvelle description',
        ])->assertRedirect('http://seller.akevas.test/shop/editor');

        $this->post('http://seller.akevas.test/shop/editor/categories', [
            'categories' => ['3'],
        ])->assertRedirect('http://seller.akevas.test/shop/editor?tab=categories');

        $this->get('http://seller.akevas.test/seller/update-docs')
            ->assertOk()
            ->assertSee('Mise à jour de vos documents');

        $this->post('http://seller.akevas.test/seller/update-docs', [
            'identity_card_in_front' => UploadedFile::fake()->image('cni-recto.jpg'),
        ])->assertRedirect('http://seller.akevas.test/seller/dashboard');

        $this->get('http://seller.akevas.test/seller/notifications')
            ->assertOk()
            ->assertSee('Bienvenue')
            ->assertSee('Votre boutique est active.');

        $this->get('http://seller.akevas.test/account')
            ->assertOk()
            ->assertSee('Kamer Style');

        $this->get('http://seller.akevas.test/catalogue')
            ->assertOk()
            ->assertSee('Robe Midi');
    }
}
