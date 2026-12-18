<?php

namespace App\Modules\Client\Http\Controllers;

use App\Core\Services\CatalogApiService;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly CatalogApiService $catalog,
    ) {}

    public function index(): View
    {
        return view('modules.client.home', [
            'genders' => $this->catalog->getGenders(),
            'profileShops' => $this->catalog->getProfileShops(),
            'shops' => $this->catalog->getHomeShops(),
            'products' => $this->catalog->getHomeProducts(),
            'categories' => $this->catalog->getRootCategories(),
        ]);
    }
}
