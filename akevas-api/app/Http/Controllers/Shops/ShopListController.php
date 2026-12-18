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
        $page = $request->get('page', 1);
    $perPage = 6;

    // 1. On cache TOUTES les boutiques actives pendant 30 min (1 seule requête SQL)
    $allShops = Cache::remember('shops.all.pool', now()->addMinutes(30), function () {
        return Shop::where('state', 1)
            // ->with(['user:id,name,profile', 'town:id,town_name'])
            ->get();
    });

    // 2. HORS DU CACHE : On mélange la collection complète
    // (Utilise une graine/seed liée à la session si tu veux éviter les doublons entre page 1 et 2 pour un même utilisateur)
    $shuffledPool = $allShops->shuffle();

    // 3. Découpage manuel de la page demandée
    $currentPageItems = $shuffledPool->slice(($page - 1) * $perPage, $perPage)->values();

    // 4. Reconstitution de l'objet Paginator pour ShopResource
    $paginatedShops = new LengthAwarePaginator(
        $currentPageItems,
        $shuffledPool->count(),
        $perPage,
        $page,
        ['path' => $request->url(), 'query' => $request->query()]
    );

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