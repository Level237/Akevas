<?php

namespace App\Http\Controllers\Shops;

use App\Http\Controllers\Controller;
use App\Http\Resources\ShopResource;
use App\Models\Shop;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Cache;

class ShopListController extends Controller
{

public function getShopsByGender($genderId)
    {
        $cacheKey = "shops.gender.{$genderId}";
        $shops = Cache::remember($cacheKey, now()->addHours(2), function () use ($genderId) {
            return Shop::where('state', 1)
                ->where('shop_gender', $genderId)
                ->inRandomOrder()
                ->take(7)
                ->get();
        });

        return ShopResource::collection($shops);

    }
    public function index()
    {
            $cacheKey = 'shops.home.featured_pool';

    // 1. On met en cache un grand vivier de boutiques (ex: les 50 dernières) pendant 2h.
    // (1 requête SQL toutes les 2 heures)
    $shopsPool = Cache::remember($cacheKey, now()->addHours(2), function () {
        return Shop::where('state', 1)
            ->latest() // On prend les plus récentes, ou les mieux notées
            ->take(50)
            ->get();
    });

    // 2. HORS DU CACHE : À chaque chargement de page (0 requête SQL)
    // On mélange la collection en mémoire RAM via PHP, et on en prend 7.
    $shops = $shopsPool->shuffle()->take(7);

        return ShopResource::collection($shops);
    }

    public function all(Request $request)
    {
        $page = max(1, (int) $request->get('page', 1));
        $perPage = 8;

        $townId = $request->filled('town_id') ? (int) $request->input('town_id') : null;
        $townName = $request->filled('town') ? trim((string) $request->input('town')) : null;
        $categoryId = $request->filled('category_id') ? (int) $request->input('category_id') : null;
        $gender = $request->filled('gender') ? (int) $request->input('gender') : null;

        $cacheKey = 'shops.all.' . md5(json_encode([
            'page' => $page,
            'per_page' => $perPage,
            'town_id' => $townId,
            'town' => $townName,
            'category_id' => $categoryId,
            'gender' => $gender,
        ]));

        $paginatedShops = Cache::remember($cacheKey, now()->addMinutes(10), function () use (
            $perPage,
            $page,
            $townId,
            $townName,
            $categoryId,
            $gender
        ) {
            $query = Shop::where('state', 1)
                ->with(['town', 'quarter', 'categories', 'user'])
                ->orderByDesc('isSubscribe')
                ->orderByDesc('created_at');

            if ($townId !== null && $townId > 0) {
                $query->where('town_id', $townId);
            } elseif ($townName !== null && $townName !== '') {
                $query->whereHas('town', function ($q) use ($townName) {
                    $q->where('town_name', $townName);
                });
            }

            if ($categoryId !== null && $categoryId > 0) {
                $query->whereHas('categories', function ($q) use ($categoryId) {
                    $q->where('categories.id', $categoryId);
                });
            }

            if ($gender !== null && in_array($gender, [1, 2, 3], true)) {
                $query->where('shop_gender', $gender);
            }

            return $query->paginate($perPage, ['*'], 'page', $page);
        });

        return ShopResource::collection($paginatedShops);
    }

    public function adsShops($id)
    {
        $cacheKey = "shops.ads.subscribe.{$id}";

        $shops = Cache::remember($cacheKey, now()->addHours(2), function () use ($id) {
            return Shop::where('state', 1)
                ->where('subscribe_id', $id)
                ->where('status', 1) // Conservé selon ton code original
                //->with(['user:id,name,profile']) // 🚨 Évite le N+1
                ->inRandomOrder()
                ->get();
        });

        return ShopResource::collection($shops);
    }
}