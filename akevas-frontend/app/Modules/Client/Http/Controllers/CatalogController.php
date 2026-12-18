<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        private readonly CatalogApiService $catalog,
    ) {}

    public function products(Request $request): View
    {
        $selectedCategories = array_values(array_filter((array) $request->query('categories', [])));
        $selectedColors = array_values(array_filter((array) $request->query('colors', [])));
        $sellerMode = $request->query('mode') === 'wholesale' || $request->boolean('wholesale');
        $sort = (string) $request->query('sort', 'popular');

        $apiFilters = [
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'gender' => $request->query('gender'),
            'categories' => !empty($selectedCategories) ? implode(',', $selectedCategories) : null,
            'colors' => !empty($selectedColors) ? implode(',', $selectedColors) : null,
            'seller_mode' => $sellerMode ? 1 : null,
            'page' => $request->query('page', 1),
        ];

        $result = $this->catalog->getAllProducts($apiFilters);
        $products = $result['items'];

        if ($sort === 'price_asc') {
            usort($products, fn ($a, $b) => ((float) ($a['product_price'] ?? 0)) <=> ((float) ($b['product_price'] ?? 0)));
        } elseif ($sort === 'price_desc') {
            usort($products, fn ($a, $b) => ((float) ($b['product_price'] ?? 0)) <=> ((float) ($a['product_price'] ?? 0)));
        }

        return view('modules.client.catalog.products', [
            'products' => $products,
            'meta' => $result['meta'],
            'filters' => [
                'min_price' => $request->query('min_price'),
                'max_price' => $request->query('max_price'),
                'gender' => $request->query('gender'),
                'mode' => $sellerMode ? 'wholesale' : 'normal',
                'categories' => $selectedCategories,
                'colors' => $selectedColors,
                'sort' => $sort,
            ],
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function category(Request $request, string $url): View
    {
        $category = $this->catalog->getCategoryByUrl($url);
        if (!$category) {
            abort(404, 'Catégorie introuvable.');
        }

        $filters = [
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'page' => $request->query('page', 1),
        ];

        $result = $this->catalog->getProductsByCategory($url, $filters);

        return view('modules.client.catalog.category', [
            'category' => $category,
            'products' => $result['items'],
            'meta' => $result['meta'],
            'filters' => $filters,
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function gender(string $id): View
    {
        $genderData = $this->catalog->getGenderWithCategories($id);
        $shops = $this->catalog->getShopsByGender($id);

        return view('modules.client.catalog.gender', [
            'genderId' => $id,
            'genderData' => $genderData,
            'shops' => $shops,
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }
}
