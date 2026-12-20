<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SellerProductController extends Controller
{
    public function __construct(
        private readonly SellerApiService $sellers,
        private readonly CatalogApiService $catalog,
    ) {}

    public function index(Request $request): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $isSeller = (int) ($sellerData['isSeller'] ?? 1);
        $rejectedCount = (int) ($sellerData['last_feedbacks_product_verification'] ?? 0);

        $isTrash = $request->query('s') === '1';
        $isRejected = $request->query('r') === '1';
        $search = trim((string) $request->query('q', ''));
        $statusFilter = trim((string) $request->query('status', 'all'));

        $products = [];
        if ($isSeller !== 0) {
            if ($isTrash) {
                $products = $this->sellers->getTrashProducts();
            } elseif ($isRejected) {
                $products = $this->sellers->getRejectedProducts();
            } else {
                $products = $this->sellers->getProducts();
            }
        }

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $products = array_values(array_filter($products, function (array $product) use ($needle): bool {
                $name = mb_strtolower((string) ($product['product_name'] ?? ''));

                return str_contains($name, $needle);
            }));
        }

        if ($statusFilter !== 'all' && !$isTrash && !$isRejected) {
            $products = array_values(array_filter($products, function (array $product) use ($statusFilter): bool {
                $qty = (int) ($product['product_quantity'] ?? 0);
                $state = (string) ($product['status'] ?? $product['state'] ?? '1');

                return match ($statusFilter) {
                    'out_of_stock' => $qty <= 0,
                    'draft' => $state === '0',
                    'active' => $state !== '0' && $qty > 0,
                    default => true,
                };
            }));
        }

        return view('modules.seller.products.index', [
            'sellerData' => $sellerData,
            'isSeller' => $isSeller,
            'rejectedCount' => $rejectedCount,
            'products' => $products,
            'isTrash' => $isTrash,
            'isRejected' => $isRejected,
            'search' => $search,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function create(): View
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $genders = $this->catalog->getGenders();
        $categories = $this->sellers->getAllCategories();

        return view('modules.seller.products.form', [
            'mode' => 'create',
            'sellerData' => $sellerData,
            'isSeller' => (int) ($sellerData['isSeller'] ?? 1),
            'product' => null,
            'genders' => $genders,
            'categories' => $categories,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:200'],
            'product_description' => ['required', 'string', 'max:5000'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'product_quantity' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'string'],
            'gender_id' => ['nullable', 'string'],
            'sale_mode' => ['nullable', 'string'],
            'wholesale_price' => ['nullable', 'numeric', 'min:0'],
            'min_wholesale_qty' => ['nullable', 'integer', 'min:1'],
            'product_profile' => ['nullable', 'image', 'max:5120'],
            'images.*' => ['nullable', 'image', 'max:5120'],
        ], [
            'product_name.required' => 'Le nom du produit est requis.',
            'product_description.required' => 'La description du produit est requise.',
            'product_price.required' => 'Le prix du produit est requis.',
            'product_quantity.required' => 'La quantité en stock est requise.',
        ]);

        $fields = [
            'product_name' => $validated['product_name'],
            'product_description' => $validated['product_description'],
            'product_price' => $validated['product_price'],
            'product_quantity' => $validated['product_quantity'],
            'category_id' => $validated['category_id'] ?? null,
            'gender_id' => $validated['gender_id'] ?? null,
            'sale_mode' => $validated['sale_mode'] ?? 'normal',
            'wholesale_price' => $validated['wholesale_price'] ?? null,
            'min_wholesale_qty' => $validated['min_wholesale_qty'] ?? null,
        ];

        $files = array_filter([
            'product_profile' => $request->file('product_profile'),
            'images' => $request->file('images'),
        ]);

        $response = $this->sellers->addProduct($fields, $files);
        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['product' => $response->firstError() ?? 'Erreur lors de la création du produit.']);
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Produit créé avec succès. Il sera examiné avant publication.');
    }

    public function edit(string $url): View|RedirectResponse
    {
        $sellerData = $this->sellers->currentSeller() ?? [];
        $raw = $this->sellers->getEditProduct($url);
        if ($raw === null) {
            return redirect()->route('seller.products.index')
                ->withErrors(['product' => 'Produit introuvable.']);
        }

        $product = is_array($raw['product'] ?? null) ? $raw['product'] : $raw;
        $genders = $this->catalog->getGenders();
        $categories = $this->sellers->getAllCategories();

        return view('modules.seller.products.form', [
            'mode' => 'edit',
            'sellerData' => $sellerData,
            'isSeller' => (int) ($sellerData['isSeller'] ?? 1),
            'product' => $product,
            'genders' => $genders,
            'categories' => $categories,
        ]);
    }

    public function update(Request $request, string $id): RedirectResponse
    {
        $validated = $request->validate([
            'product_name' => ['required', 'string', 'max:200'],
            'product_description' => ['required', 'string', 'max:5000'],
            'product_price' => ['required', 'numeric', 'min:0'],
            'product_quantity' => ['required', 'integer', 'min:0'],
            'category_id' => ['nullable', 'string'],
            'gender_id' => ['nullable', 'string'],
            'sale_mode' => ['nullable', 'string'],
            'wholesale_price' => ['nullable', 'numeric', 'min:0'],
            'min_wholesale_qty' => ['nullable', 'integer', 'min:1'],
            'product_profile' => ['nullable', 'image', 'max:5120'],
            'images.*' => ['nullable', 'image', 'max:5120'],
        ]);

        $fields = [
            'product_name' => $validated['product_name'],
            'product_description' => $validated['product_description'],
            'product_price' => $validated['product_price'],
            'product_quantity' => $validated['product_quantity'],
            'category_id' => $validated['category_id'] ?? null,
            'gender_id' => $validated['gender_id'] ?? null,
            'sale_mode' => $validated['sale_mode'] ?? 'normal',
            'wholesale_price' => $validated['wholesale_price'] ?? null,
            'min_wholesale_qty' => $validated['min_wholesale_qty'] ?? null,
        ];

        $files = array_filter([
            'product_profile' => $request->file('product_profile'),
            'images' => $request->file('images'),
        ]);

        $response = $this->sellers->updateProduct($id, $fields, $files);
        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['product' => $response->firstError() ?? 'Erreur lors de la mise à jour du produit.']);
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Produit mis à jour avec succès.');
    }

    public function trash(string $id): RedirectResponse
    {
        $response = $this->sellers->putInTrash($id);
        if ($response->failed()) {
            return back()->withErrors(['product' => $response->firstError() ?? 'Impossible de déplacer le produit dans la corbeille.']);
        }

        return redirect()->route('seller.products.index')
            ->with('success', 'Produit déplacé dans la corbeille.');
    }

    public function restore(string $id): RedirectResponse
    {
        $response = $this->sellers->restoreProduct($id);
        if ($response->failed()) {
            return back()->withErrors(['product' => $response->firstError() ?? 'Impossible de restaurer ce produit.']);
        }

        return redirect()->route('seller.products.index', ['s' => 1])
            ->with('success', 'Produit restauré avec succès.');
    }
}
