<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CatalogApiService $catalog,
    ) {}

    public function index(): View
    {
        return view('modules.client.checkout.index', [
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function success(Request $request): View
    {
        return view('modules.client.checkout.status', [
            'status' => 'success',
            'ref' => trim((string) ($request->query('ref') ?? $request->query('transaction_ref') ?? '')),
            'message' => 'Votre paiement a été confirmé avec succès.',
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function cancel(): View
    {
        return view('modules.client.checkout.status', [
            'status' => 'cancel',
            'ref' => '',
            'message' => 'Le paiement a été annulé. Aucun montant n\'a été débité.',
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }

    public function error(Request $request): View
    {
        return view('modules.client.checkout.status', [
            'status' => 'error',
            'ref' => trim((string) ($request->query('ref') ?? '')),
            'message' => trim((string) ($request->query('message') ?? 'Une erreur est survenue lors du traitement de votre paiement.')),
            'genders' => $this->catalog->getGenders(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }
}
