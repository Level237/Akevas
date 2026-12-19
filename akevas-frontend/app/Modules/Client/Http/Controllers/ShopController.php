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
        $page = max(1, (int) $request->query('page', 1));
        $paginated = $this->catalog->getPaginatedShops($page);
        $shops = $paginated['items'];
        $meta = $paginated['meta'];

        $search = trim((string) $request->query('q', ''));
        $selectedCategory = trim((string) $request->query('category', ''));
        $sort = (string) $request->query('sort', 'allShops');
        $premiumOnly = $request->boolean('premium');

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $shops = array_values(array_filter(
                $shops,
                fn (array $s): bool => str_contains(mb_strtolower((string) ($s['shop_name'] ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($s['shop_key'] ?? '')), $needle)
                    || str_contains(mb_strtolower((string) ($s['shop_description'] ?? '')), $needle),
            ));
        }

        if ($selectedCategory !== '') {
            $catLower = mb_strtolower($selectedCategory);
            $shops = array_values(array_filter(
                $shops,
                function (array $s) use ($catLower): bool {
                    foreach ((array) ($s['categories'] ?? []) as $cat) {
                        $name = mb_strtolower((string) ($cat['category_name'] ?? $cat['name'] ?? ''));
                        $id = (string) ($cat['id'] ?? '');
                        if ($name === $catLower || $id === $catLower) {
                            return true;
                        }
                    }

                    return false;
                },
            ));
        }

        if ($sort === 'rating') {
            usort($shops, fn (array $a, array $b): int => ((float) ($b['review_average'] ?? 0)) <=> ((float) ($a['review_average'] ?? 0)));
        } elseif ($sort === 'newest') {
            usort($shops, fn (array $a, array $b): int => strcmp((string) ($b['created_at'] ?? ''), (string) ($a['created_at'] ?? '')));
        }

        return view('modules.client.shops.index', [
            'shops' => $shops,
            'meta' => $meta,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'sort' => $sort,
            'premiumOnly' => $premiumOnly,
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
