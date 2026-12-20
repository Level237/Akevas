<?php

namespace App\Modules\Seller\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class SellerPublicController extends Controller
{
    public function home(): View
    {
        return view('modules.seller.public.home');
    }

    public function guide(): View
    {
        return view('modules.seller.public.guide');
    }

    public function help(): View
    {
        return view('modules.seller.public.help');
    }
}
