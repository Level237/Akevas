<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(
        private readonly CatalogApiService $catalog,
    ) {}

    public function show(string $productUrl): View
    {
        $product = $this->catalog->getProductDetail($productUrl);

        if (!$product) {
            abort(404, 'Produit introuvable.');
        }

        $productId = (string) ($product['id'] ?? '');
        $similarProducts = $productId !== '' ? $this->catalog->getSimilarProducts($productId) : [];

        return view('modules.client.product.show', [
            'product' => $product,
            'similarProducts' => $similarProducts,
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function storeReview(Request $request, string $productId): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $response = $this->catalog->postProductReview(
            productId: $productId,
            rating: (int) $validated['rating'],
            comment: $validated['comment'],
        );

        if ($response->failed()) {
            return back()->with('review_error', $response->firstError() ?? 'Impossible d\'envoyer votre avis.');
        }

        return back()->with('review_success', 'Merci ! Votre avis a été soumis et sera publié après validation.');
    }
}
