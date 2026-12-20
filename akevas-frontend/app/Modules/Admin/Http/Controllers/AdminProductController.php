<?php

namespace App\Modules\Admin\Http\Controllers;

use App\Core\Services\AdminApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProductController extends Controller
{
    public function __construct(
        private readonly AdminApiService $admin,
    ) {}

    public function index(): View
    {
        $products = $this->admin->getProducts();

        return view('modules.admin.products.index', [
            'products' => $products,
        ]);
    }

    public function show(string $url): View|RedirectResponse
    {
        $product = $this->admin->getProductDetail($url);
        if ($product === null) {
            return redirect()->route('admin.products.index')
                ->withErrors(['product' => 'Produit introuvable.']);
        }

        return view('modules.admin.products.show', [
            'product' => $product,
        ]);
    }

    public function togglePublish(Request $request, string $id): RedirectResponse
    {
        $action = (string) $request->input('action', 'publish');

        if ($action === 'reject') {
            $validated = $request->validate([
                'message' => ['required', 'string', 'max:1000'],
                'user_id' => ['nullable'],
            ], [
                'message.required' => 'Veuillez expliquer le motif du rejet.',
            ]);

            $response = $this->admin->togglePublishProduct($id, [
                'user_id' => $validated['user_id'] ?? null,
                'message' => $validated['message'],
            ]);

            if ($response->failed()) {
                return back()->withErrors(['product' => $response->firstError() ?? 'Erreur lors du rejet du produit.']);
            }

            return redirect()->route('admin.products.index')
                ->with('success', 'Produit rejeté avec succès.');
        }

        $response = $this->admin->togglePublishProduct($id);
        if ($response->failed()) {
            return back()->withErrors(['product' => $response->firstError() ?? 'Erreur lors de la publication du produit.']);
        }

        return back()->with('success', 'Produit mis à jour avec succès.');
    }
}
