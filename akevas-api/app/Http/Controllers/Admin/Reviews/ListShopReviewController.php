<?php

namespace App\Http\Controllers\Admin\Reviews;

use App\Models\ShopReview;
use App\Http\Controllers\Controller;


class ListShopReviewController extends Controller
{
    public function index()
    {
        

       
            return ShopReview::with('user')->with('shop')->get();
        
        return $reviews;
    }
}
