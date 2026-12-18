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
        $filters = [
            'min_price' => $request->query('min_price'),
            'max_price' => $request->query('max_price'),
            'is_wholesale' => $request->boolean('wholesale') ? 1 : null,
            'page' => $request->query('page', 1),
        ];

        $result = $this->catalog->getAllProducts($filters);

        return view('modules.client.catalog.products', [
            'products' => $result['items'],
            'meta' => $result['meta'],
            'filters' => $filters,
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
