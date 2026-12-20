<?php

namespace Tests\Feature;

use App\Core\Auth\Portal;
use App\Core\Auth\PortalSessionManager;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AdminPortalTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function authenticateAdmin(): void
    {
        app(PortalSessionManager::class)->store(
            portal: Portal::Admin,
            accessToken: 'fake-admin-token',
            refreshToken: 'fake-admin-refresh',
            user: [
                'id' => 1,
                'userName' => 'Super Admin',
                'email' => 'ops@akevas.test',
                'phone_number' => '699000000',
                'role_id' => 1,
            ],
            expiresIn: 3600,
        );
    }

    public function test_admin_login_page_and_security_headers_on_ops_subdomain(): void
    {
        $this->get('http://ops.akevas.test/login')
            ->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow, noarchive')
            ->assertHeader('X-Frame-Options', 'DENY')
            ->assertHeader('Referrer-Policy', 'no-referrer')
            ->assertSee('Connexion')
            ->assertSee('admin.jpg', false)
            ->assertSee('+237');
    }

    public function test_admin_dashboard_loads_all_stats_and_recent_lists(): void
    {
        $this->authenticateAdmin();

        Http::fake([
            '*/v1/admin/active/stats' => Http::response(['revenues' => 950000, 'activeOrders' => 14, 'totalProducts' => 128], 200),
            '*/v1/admin/active/seller/stats' => Http::response(['totalSellers' => 40, 'activeSellers' => 32, 'activeProducts' => 110], 200),
            '*/v1/admin/active/delivery/stats' => Http::response(['totalDeliveries' => 18, 'activeDeliveries' => 12, 'activeOrders' => 9], 200),
            '*/v1/recent/sellers' => Http::response(['data' => [['id' => 2, 'firstName' => 'Aline', 'email' => 'aline@shop.cm', 'created_at' => '2026-12-19', 'shop' => ['shop_id' => 9, 'shop_name' => 'Aline Mode']]]], 200),
            '*/v1/recent/deliveries' => Http::response(['data' => [['id' => 3, 'firstName' => 'Marc', 'lastName' => 'Eyenga', 'email' => 'marc@liv.cm', 'created_at' => '2026-12-19']]], 200),
            '*/v1/recent/products' => Http::response(['data' => [['id' => 5, 'product_url' => 'sac-cuir', 'product_name' => 'Sac Cuir', 'product_price' => 25000, 'created_at' => '2026-12-19']]], 200),
            '*/v1/admin/recent/orders' => Http::response([
                ['id' => 88, 'price' => 30000, 'order' => [['id' => 501, 'status' => '1', 'isPay' => 1, 'order_details' => [['id' => 1, 'quantity' => 1, 'price' => 30000, 'product' => ['product_name' => 'Montre Gold']]]]]],
            ], 200),
        ]);

        $this->get('http://ops.akevas.test/admin/dashboard')
            ->assertOk()
            ->assertSee('Akevas Dashboard')
            ->assertSee('950 000 XAF')
            ->assertSee('Aline Mode')
            ->assertSee('Marc Eyenga')
            ->assertSee('Sac Cuir')
            ->assertSee('Commande #501')
            ->assertSee('Seller Statistics')
            ->assertSee('Deliverer Statistics');
    }

    public function test_admin_shops_list_detail_approve_reject_coins_and_create(): void
    {
        $this->authenticateAdmin();

        Http::fake([
            '*/v1/sellers' => Http::response([
                'data' => [
                    ['id' => 10, 'firstName' => 'Claire', 'created_at' => '2026-12-19', 'shop' => ['shop_id' => 77, 'shop_name' => 'Claire Chic', 'state' => '0', 'products_count' => 4, 'coins' => 500]],
                ],
            ], 200),
            '*/v1/sellers/77' => Http::response([
                'data' => ['id' => 10, 'firstName' => 'Claire', 'email' => 'claire@shop.cm', 'phone_number' => '699111222', 'shop' => ['shop_id' => 77, 'shop_name' => 'Claire Chic', 'shop_key' => 'claire-chic', 'state' => '0', 'town' => 'Douala', 'quarter' => 'Akwa']],
            ], 200),
            '*/v1/shop/confirm/77' => Http::response(['ok' => true], 200),
            '*/v1/give/coins' => Http::response(['ok' => true], 200),
            '*/towns' => Http::response([['id' => 1, 'town_name' => 'Douala']], 200),
            '*/quarters' => Http::response(['data' => [['id' => 2, 'quarter_name' => 'Akwa', 'town_id' => 1]]], 200),
            '*/v1/admin/all/categories' => Http::response(['categories' => [['id' => 3, 'category_name' => 'Mode']]], 200),
            '*/v1/add/shop' => Http::response(['ok' => true], 201),
        ]);

        $this->get('http://ops.akevas.test/admin/shops')
            ->assertOk()
            ->assertSee('Claire Chic')
            ->assertSee('Non approuvé');

        $this->get('http://ops.akevas.test/admin/shops/77')
            ->assertOk()
            ->assertSee('Claire Chic')
            ->assertSee('Approuver')
            ->assertSee('Rejeter');

        $this->post('http://ops.akevas.test/admin/shops/77/confirm', ['action' => 'approve'])
            ->assertRedirect('http://ops.akevas.test/admin/shops');

        Http::assertSent(fn ($req) => str_contains($req->url(), '/v1/shop/confirm/77')
            && $req['state'] === '1'
            && $req['shop_level'] === '2'
            && $req['isSeller'] === true);

        $this->post('http://ops.akevas.test/admin/shops/77/confirm', [
            'action' => 'reject',
            'user_id' => 10,
            'message' => 'CNI floue',
        ])->assertRedirect('http://ops.akevas.test/admin/shops');

        $this->post('http://ops.akevas.test/admin/shops/coins', [
            'shop_id' => '77',
            'coins' => 1000,
        ])->assertRedirect('http://ops.akevas.test/admin/shops');

        Http::assertSent(fn ($req) => str_contains($req->url(), '/v1/give/coins')
            && $req['shopId'] === '77'
            && (int) $req['coins'] === 1000);

        $this->get('http://ops.akevas.test/admin/shop/new')
            ->assertOk()
            ->assertSee('Ajouter une nouvelle boutique')
            ->assertSee('Douala');

        $this->post('http://ops.akevas.test/admin/shop/new', [
            'firstName' => 'Paul',
            'lastName' => 'Biya',
            'email' => 'paul@boutique.cm',
            'phone_number' => '677000111',
            'birthDate' => '1990-01-01',
            'nationality' => 'Camerounaise',
            'password' => 'Secret123!',
            'shop_name' => 'Paul Store',
            'town_id' => '1',
            'quarter_id' => '2',
            'product_type' => 'Mode',
            'shop_gender' => 'homme',
            'shop_profile' => UploadedFile::fake()->image('logo.jpg'),
        ])->assertRedirect('http://ops.akevas.test/admin/shops');
    }

    public function test_admin_products_deliveries_and_orders_workflows(): void
    {
        $this->authenticateAdmin();

        Http::fake([
            '*/v1/admin/products' => Http::response(['data' => [['id' => 11, 'product_url' => 'robe-wax', 'product_name' => 'Robe Wax', 'product_price' => 15000, 'product_quantity' => 6, 'status' => 0, 'isRejet' => 0]]], 200),
            '*/product/detail/robe-wax' => Http::response(['data' => ['id' => 11, 'user_id' => 10, 'product_url' => 'robe-wax', 'product_name' => 'Robe Wax', 'product_price' => 15000, 'product_quantity' => 6, 'status' => 0, 'isWholeSale' => true, 'productWholeSales' => [['min_quantity' => 5, 'wholesale_price' => 12000]]]], 200),
            '*/v1/published/product/11' => Http::response(['ok' => true], 200),
            '*/v1/admin/deliveries' => Http::response(['data' => [['id' => 21, 'firstName' => 'Eric', 'lastName' => 'Nana', 'email' => 'eric@liv.cm', 'phone_number' => '699222333', 'isDelivery' => 0]]], 200),
            '*/v1/admin/deliveries/21' => Http::response(['data' => ['id' => 21, 'firstName' => 'Eric', 'lastName' => 'Nana', 'email' => 'eric@liv.cm', 'phone_number' => '699222333', 'isDelivery' => 0, 'vehicle' => ['vehicle_model' => 'Bajaj', 'quarters' => [['quarter_name' => 'Bonapriso']]]]], 200),
            '*/v1/delivery/confirm/21' => Http::response(['ok' => true], 200),
            '*/v1/admin/orders' => Http::response([
                ['id' => 99, 'price' => 22000, 'order' => [['id' => 700, 'status' => '1', 'isPay' => 1, 'userName' => 'Sonia', 'quarter_delivery' => 'Akwa', 'order_details' => [['id' => 1, 'quantity' => 2, 'price' => 10000, 'product' => ['product_name' => 'Chemise']]]]]],
            ], 200),
            '*/v1/admin/order/700' => Http::response([
                'id' => 700, 'status' => '1', 'isPay' => 1, 'userName' => 'Sonia', 'fee_of_shipping' => 2000, 'quarter_delivery' => 'Akwa',
                'order_details' => [['id' => 1, 'quantity' => 2, 'price' => 10000, 'product' => ['product_name' => 'Chemise']]],
            ], 200),
        ]);

        $this->get('http://ops.akevas.test/admin/products')->assertOk()->assertSee('Robe Wax');
        $this->get('http://ops.akevas.test/admin/products/robe-wax')->assertOk()->assertSee('Publier le produit')->assertSee('Vente en Gros');
        $this->post('http://ops.akevas.test/admin/products/11/publish', ['action' => 'publish'])->assertRedirect();
        $this->post('http://ops.akevas.test/admin/products/11/publish', ['action' => 'reject', 'user_id' => 10, 'message' => 'Qualité insuffisante'])->assertRedirect('http://ops.akevas.test/admin/products');

        $this->get('http://ops.akevas.test/admin/delivery')->assertOk()->assertSee('Eric Nana');
        $this->get('http://ops.akevas.test/admin/delivery/21')->assertOk()->assertSee('Bajaj')->assertSee('Bonapriso');
        $this->post('http://ops.akevas.test/admin/delivery/21/confirm', ['action' => 'approve'])->assertRedirect('http://ops.akevas.test/admin/delivery');

        $this->get('http://ops.akevas.test/admin/orders')->assertOk()->assertSee('Sonia')->assertSee('22 000 XAF');
        $this->get('http://ops.akevas.test/admin/order/700')->assertOk()->assertSee('Commande #700')->assertSee('22 600 XAF');
    }

    public function test_admin_categories_moderation_locations_and_account(): void
    {
        $this->authenticateAdmin();

        Http::fake([
            '*/v1/admin/all/categories' => Http::response(['categories' => [['id' => 5, 'category_name' => 'Chaussures', 'products_count' => 12, 'category_url' => 'chaussures']]], 200),
            '*/v1/admin/category/5' => Http::response(['category' => ['id' => 5, 'category_name' => 'Chaussures']], 200),
            '*/all/genders' => Http::response([['id' => 1, 'gender_name' => 'Homme']], 200),
            '*/categories/with-parent-id-null' => Http::response(['data' => [['id' => 1, 'category_name' => 'Mode']]], 200),
            '*/v1/admin/add/category' => Http::response(['ok' => true], 201),
            '*/v1/update/category/5' => Http::response(['ok' => true], 200),
            '*/v1/admin/customers' => Http::response([['id' => 12, 'userName' => 'Joelle', 'email' => 'joelle@mail.cm', 'phone_number' => '677999888']], 200),
            '*/v1/admin/reviews' => Http::response([['id' => 31, 'rating' => 5, 'comment' => 'Super', 'is_approved' => 0, 'user' => ['userName' => 'Paul'], 'product' => ['product_name' => 'Polo', 'product_url' => 'polo']]], 200),
            '*/v1/decline/or/validate/31/1' => Http::response(['ok' => true], 200),
            '*/v1/admin/list/shop/reviews' => Http::response([['id' => 41, 'rating' => 4, 'comment' => 'Rapide', 'is_approved' => 1, 'user' => ['userName' => 'Luc'], 'shop' => ['id' => 9, 'shop_name' => 'Aline Mode']]], 200),
            '*/v1/decline/or/validate/shop/review/41/0' => Http::response(['ok' => true], 200),
            '*/v1/admin/list/feedbacks' => Http::response([['id' => 51, 'role' => 2, 'status' => 0, 'message' => 'Aide KYC', 'user' => ['id' => 10, 'firstName' => 'Claire'], 'shop' => ['id' => 77]]], 200),
            '*/v1/admin/towns' => Http::response([['id' => 1, 'town_name' => 'Douala']], 200),
            '*/v1/admin/towns/1' => Http::response(['id' => 1, 'town_name' => 'Douala'], 200),
            '*/v1/update/town/1' => Http::response(['ok' => true], 200),
            '*/v1/admin/quarters' => Http::response(['data' => [['id' => 2, 'quarter_name' => 'Akwa', 'town_name' => 'Douala', 'town_id' => 1]]], 200),
            '*/v1/admin/quarters/2' => Http::response(['id' => 2, 'quarter_name' => 'Akwa', 'town_id' => 1], 200),
            '*/v1/current/user' => Http::response(['userName' => 'Super Admin', 'email' => 'ops@akevas.test', 'phone_number' => '699000000'], 200),
            '*/v1/update/user' => Http::response(['ok' => true], 200),
        ]);

        $this->get('http://ops.akevas.test/admin/categories')->assertOk()->assertSee('Chaussures');
        $this->get('http://ops.akevas.test/admin/category/new')->assertOk()->assertSee('Créer une nouvelle catégorie');
        $this->post('http://ops.akevas.test/admin/category/new', ['category_name' => 'Sacs', 'gender_id' => ['1']])->assertRedirect('http://ops.akevas.test/admin/categories');
        $this->get('http://ops.akevas.test/admin/categories/5/edit')->assertOk()->assertSee('Chaussures');
        $this->post('http://ops.akevas.test/admin/categories/5/edit', ['category_name' => 'Chaussures Pro', 'gender_id' => '1'])->assertRedirect('http://ops.akevas.test/admin/categories');
        $this->delete('http://ops.akevas.test/admin/categories/5')->assertRedirect('http://ops.akevas.test/admin/categories');

        $this->get('http://ops.akevas.test/admin/customers')->assertOk()->assertSee('Joelle');
        $this->get('http://ops.akevas.test/admin/reviews/products')->assertOk()->assertSee('Super');
        $this->post('http://ops.akevas.test/admin/reviews/products/31/1')->assertRedirect('http://ops.akevas.test/admin/reviews/products');
        $this->get('http://ops.akevas.test/admin/reviews/shops')->assertOk()->assertSee('Rapide');
        $this->post('http://ops.akevas.test/admin/reviews/shops/41/0')->assertRedirect('http://ops.akevas.test/admin/reviews/shops');
        $this->get('http://ops.akevas.test/admin/feedbacks')->assertOk()->assertSee('Aide KYC');

        $this->get('http://ops.akevas.test/admin/cities')->assertOk()->assertSee('Douala');
        $this->post('http://ops.akevas.test/admin/city/add', ['town_name' => 'Yaoundé'])->assertRedirect('http://ops.akevas.test/admin/cities');
        $this->get('http://ops.akevas.test/admin/city/1')->assertOk()->assertSee('Douala');
        $this->post('http://ops.akevas.test/admin/city/1', ['town_name' => 'Douala II'])->assertRedirect('http://ops.akevas.test/admin/cities');
        $this->delete('http://ops.akevas.test/admin/city/1')->assertRedirect('http://ops.akevas.test/admin/cities');

        $this->get('http://ops.akevas.test/admin/quarters')->assertOk()->assertSee('Akwa');
        $this->post('http://ops.akevas.test/admin/quarter/add', ['quarter_name' => 'Bonamoussadi', 'town_id' => 1])->assertRedirect('http://ops.akevas.test/admin/quarters');
        $this->get('http://ops.akevas.test/admin/quarter/2')->assertOk()->assertSee('Akwa');
        $this->post('http://ops.akevas.test/admin/quarter/2', ['quarter_name' => 'Akwa Nord', 'town_id' => 1])->assertRedirect('http://ops.akevas.test/admin/quarters');
        $this->delete('http://ops.akevas.test/admin/quarter/2')->assertRedirect('http://ops.akevas.test/admin/quarters');

        $this->get('http://ops.akevas.test/admin/account')->assertOk()->assertSee('Super Admin')->assertSee('Administrateur');
        $this->post('http://ops.akevas.test/admin/account', [
            'userName' => 'Ops Lead',
            'email' => 'ops@akevas.test',
            'phone_number' => '699000000',
        ])->assertRedirect('http://ops.akevas.test/admin/account');
    }
}
