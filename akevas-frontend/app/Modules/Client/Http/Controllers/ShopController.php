<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(
        private readonly CatalogApiService $catalog,
    ) {}

    public function index(Request $request): View
    {
        $shops = $this->catalog->getAllShops();
        $search = trim((string) $request->query('q', ''));
        $town = trim((string) $request->query('town', ''));

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $shops = array_values(array_filter(
                $shops,
                fn (array $s): bool => str_contains(mb_strtolower((string) ($s['shop_name'] ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($s['shop_description'] ?? '')), $needle),
            ));
        }

        if ($town !== '') {
            $townLower = mb_strtolower($town);
            $shops = array_values(array_filter(
                $shops,
                fn (array $s): bool => mb_strtolower((string) ($s['town'] ?? '')) === $townLower,
            ));
        }

        return view('modules.client.shops.index', [
            'shops' => $shops,
            'search' => $search,
            'selectedTown' => $town,
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function show(string $id): View
    {
        $bundle = $this->catalog->getShopPageBundle($id);
        if (!$bundle['shop']) {
            abort(404, 'Boutique introuvable.');
        }

        return view('modules.client.shops.show', [
            'shop' => $bundle['shop'],
            'reviews' => $bundle['reviews'],
            'salesCount' => $bundle['salesCount'],
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }
}
