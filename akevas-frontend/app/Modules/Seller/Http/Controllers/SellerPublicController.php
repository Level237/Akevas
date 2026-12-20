<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Core\Services\SellerApiService;
use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SellerPublicController extends Controller
{
    public function __construct(
        private readonly SellerApiService $sellers,
    ) {}

    public function home(): View
    {
        return view('modules.seller.public.home');
    }

    public function guide(): View
    {
        $subscriptions = $this->sellers->getSubscriptions();

        return view('modules.seller.public.guide', [
            'subscriptions' => $subscriptions,
        ]);
    }

    public function help(): View
    {
        return view('modules.seller.public.help');
    }
}
