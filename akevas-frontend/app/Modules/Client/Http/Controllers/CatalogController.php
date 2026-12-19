<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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

    public function categoryChildren(Request $request, string $id): JsonResponse
    {
        $rawGender = $request->query('gender');
        $genderId = is_numeric($rawGender) ? (int) $rawGender : null;

        $groups = $this->catalog->getCategoryChildren($id, $genderId);

        return response()->json(['groups' => $groups]);
    }

    public function genderHome(Request $request): View|RedirectResponse
    {
        $rawGender = trim((string) ($request->query('gender') ?? $request->query('g') ?? ''));
        if ($rawGender === '') {
            return redirect()->route('client.home');
        }

        $genders = $this->catalog->getGenders();
        $resolvedId = $this->resolveGenderId($rawGender, $genders);
        $genderData = $this->catalog->getCurrentGender($resolvedId);

        if (!$genderData) {
            abort(404, 'Univers introuvable.');
        }

        return view('modules.client.catalog.gender', [
            'genderId' => (string) ($genderData['id'] ?? $resolvedId),
            'genderSlug' => Str::slug((string) ($genderData['gender_name'] ?? $rawGender)),
            'genderData' => $genderData,
            'shops' => $genderData['shops'] ?? [],
            'products' => $genderData['products'] ?? [],
            'genderCategories' => $genderData['categories'] ?? [],
            'genders' => $genders,
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function gender(string $id): RedirectResponse
    {
        $genders = $this->catalog->getGenders();
        $idToSlug = [
            '1' => 'homme',
            '2' => 'femme',
            '3' => 'enfant',
        ];

        $slug = $idToSlug[$id] ?? null;
        if ($slug === null) {
            foreach ($genders as $g) {
                if ((string) ($g['id'] ?? '') === $id && !empty($g['gender_name'])) {
                    $slug = Str::slug((string) $g['gender_name']);
                    break;
                }
            }
        }

        return redirect()->route('client.gender.home', [
            'gender' => $slug ?? Str::slug($id),
        ]);
    }

    /**
     * @param  list<array<string, mixed>>  $genders
     */
    private function resolveGenderId(string $rawGender, array $genders): string
    {
        if (ctype_digit($rawGender)) {
            return $rawGender;
        }

        $needle = Str::slug($rawGender);

        foreach ($genders as $g) {
            $name = (string) ($g['gender_name'] ?? $g['name'] ?? '');
            if ($name !== '' && Str::slug($name) === $needle && isset($g['id'])) {
                return (string) $g['id'];
            }
        }

        $fallbackMap = [
            'homme' => '1',
            'femme' => '2',
            'enfant' => '3',
        ];

        return $fallbackMap[$needle] ?? $rawGender;
    }
}
