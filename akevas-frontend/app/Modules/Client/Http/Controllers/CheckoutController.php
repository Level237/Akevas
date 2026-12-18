<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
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
}
