@extends('layouts.client')

@section('title', ($shop['shop_name'] ?? $shop['shop_key'] ?? 'Boutique') . ' | Akevas')
@section('meta_description', $shop['shop_description'] ?? 'Découvrez les produits de la boutique ' . ($shop['shop_name'] ?? ''))
@section('og_image', $shop['shop_profile'] ?? asset('images/favicon.png'))

@section('content')
    @php
        $shopDeepLinkId = (string) ($shop['shop_id'] ?? $shop['id'] ?? request()->route('id') ?? '');
    @endphp
    @if ($shopDeepLinkId !== '')
        <x-client.open-in-app-banner :path="'shop/' . $shopDeepLinkId" label="Ouvrir cette boutique dans l'app Akevas" />
    @endif

    @php
        $shopName = $shop['shop_key'] ?? $shop['shop_name'] ?? 'Boutique';
        $isPendingActivation = array_key_exists('isSeller', $shop) && (int) $shop['isSeller'] === 0;
        $shopProfile = \App\Core\Support\ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null) ?? asset('images/favicon.png');

        // Couverture boutique : priorité à images[0].path (comme current-shop-overview.tsx), puis cover, puis shop_profile
        $firstGalleryImg = $shop['images'][0]['path'] ?? $shop['images'][0]['image_path'] ?? null;
        $shopCover = \App\Core\Support\ProductNormalizer::validImageUrl($firstGalleryImg)
            ?? \App\Core\Support\ProductNormalizer::validImageUrl($shop['cover'] ?? null)
            ?? $shopProfile;
        $shopProducts = is_array($shop['products'] ?? null) ? $shop['products'] : [];
        $shopCategories = is_array($shop['categories'] ?? null) ? $shop['categories'] : [];
        $rating = (float) ($shop['review_average'] ?? 0);
        $reviewCount = (int) ($shop['reviewCount'] ?? count($reviews ?? []));
        $productsCount = (int) ($shop['products_count'] ?? count($shopProducts));
        $location = trim(($shop['town'] ?? '') . (!empty($shop['quarter']) ? '-' . $shop['quarter'] : ''), '-');

        $sinceLabel = null;
        if (!empty($shop['created_at'])) {
            try {
                $sinceLabel = \Carbon\Carbon::parse($shop['created_at'])->locale('fr')->translatedFormat('F Y');
            } catch (\Throwable) {
                $sinceLabel = null;
            }
        }

        // Compter le nombre de produits par catégorie de la boutique
        $categoryCounts = [];
        foreach ($shopProducts as $prod) {
            foreach (($prod['product_categories'] ?? []) as $pCat) {
                $cid = $pCat['id'] ?? null;
                if ($cid !== null) {
                    $categoryCounts[$cid] = ($categoryCounts[$cid] ?? 0) + 1;
                }
            }
        }
    @endphp

    @if($isPendingActivation)
        <div class="mx-auto flex max-w-lg flex-col items-center justify-center px-4 py-20 text-center">
            <h1 class="text-xl font-bold text-slate-900">Boutique en attente d'activation</h1>
            <p class="mt-2 text-sm text-slate-500">
                Cette boutique n'est pas encore disponible. Elle est en cours de validation par notre équipe.
            </p>
            <a href="{{ route('client.shops.index') }}" wire:navigate class="mt-6 rounded-xl bg-[#ed7e0f] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#d66a00]">
                Voir les autres boutiques
            </a>
        </div>
    @else
    <div
        class="min-h-screen bg-[#F8F9FC]"
        x-data="{
            tab: 'all',
            viewMode: 'grid',
            showFilters: false,
            selectedCategory: null,
            search: '',
            matches(name, catIds) {
                const okSearch = !this.search || name.toLowerCase().includes(this.search.toLowerCase());
                const okCat = !this.selectedCategory || catIds.includes(this.selectedCategory);
                return okSearch && okCat;
            }
        }"
    >
        {{-- 1. Bannière sombre pleine largeur (fidèle à la capture) --}}
        <section class="relative h-52 w-full overflow-hidden bg-slate-900 sm:h-64">
            <img
                src="{{ $shopCover }}"
                alt="Couverture {{ $shopName }}"
                class="absolute inset-0 h-full w-full object-cover opacity-50"
            >
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/40 to-transparent"></div>

            <div class="relative z-10 mx-auto flex h-full max-w-[1280px] items-end px-4 pb-7 sm:px-6 lg:px-8">
                <div class="flex items-end gap-5">
                    {{-- Avatar carré arrondi de la boutique --}}
                    <img
                        src="{{ $shopProfile }}"
                        alt="{{ $shopName }}"
                        class="h-24 w-24 shrink-0 rounded-2xl border-2 border-white/90 bg-white object-cover shadow-xl sm:h-28 sm:w-28"
                    >

                    {{-- Infos principales --}}
                    <div class="pb-1 text-white">
                        <h1 class="text-2xl font-bold tracking-tight sm:text-3xl">{{ $shopName }}</h1>
                        <div class="mt-2 flex flex-wrap items-center gap-x-5 gap-y-1.5 text-xs text-gray-200 sm:text-sm">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="text-amber-400">☆</span>
                                <span>{{ $rating > 0 ? number_format($rating, 1) : '0' }} ({{ $reviewCount }} avis)</span>
                            </span>

                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-4 w-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m21 7.5-9-5.25L3 7.5m18 0-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                                <span>{{ $productsCount }} produit{{ $productsCount > 1 ? 's' : '' }}</span>
                            </span>

                            @if($location !== '')
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" /></svg>
                                    <span>{{ $location }}</span>
                                </span>
                            @endif

                            @if($sinceLabel)
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                    <span>Depuis {{ $sinceLabel }}</span>
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Corps 2 colonnes (Sidebar À propos/Catégories + Produits/Onglets) --}}
        <div class="mx-auto max-w-[1280px] px-4 py-8 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12">
                {{-- Sidebar Gauche (3 cols) --}}
                <aside class="space-y-5 lg:col-span-3">
                    {{-- Carte À propos de la boutique --}}
                    <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                        <h2 class="text-base font-bold text-slate-900">À propos de la boutique</h2>
                        @if(!empty($shop['shop_description']))
                            <p class="mt-2.5 text-sm leading-relaxed text-slate-600">{{ $shop['shop_description'] }}</p>
                        @endif

                        <dl class="mt-5 divide-y divide-slate-100 border-t border-slate-100 text-sm">
                            <div class="flex items-center justify-between py-3">
                                <dt class="text-slate-500">Ventes totales</dt>
                                <dd class="font-semibold text-slate-900">{{ $salesCount > 0 ? $salesCount : '' }}</dd>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <dt class="text-slate-500">Délai de livraison</dt>
                                <dd class="font-semibold text-slate-900">2-3 jours</dd>
                            </div>
                            <div class="flex items-center justify-between py-3">
                                <dt class="text-slate-500">Satisfaction client</dt>
                                <dd class="font-semibold text-slate-900">98%</dd>
                            </div>
                        </dl>

                        {{-- Badge Boutique vérifiée --}}
                        <div class="mt-4 flex items-center gap-3 rounded-xl bg-slate-50 p-3.5">
                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-orange-50 text-[#ed7e0f]">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-900">Boutique vérifiée</p>
                                <p class="text-[11px] text-slate-500">Vendeur professionnel certifié</p>
                            </div>
                        </div>
                    </div>

                    {{-- Carte Catégories --}}
                    @if(!empty($shopCategories))
                        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-xs">
                            <div class="flex items-center justify-between">
                                <h2 class="text-base font-bold text-slate-900">Catégories</h2>
                                <button
                                    type="button"
                                    x-show="selectedCategory !== null"
                                    x-cloak
                                    @click="selectedCategory = null"
                                    class="text-xs font-semibold text-[#ed7e0f] hover:underline"
                                >
                                    Toutes
                                </button>
                            </div>
                            <ul class="mt-3 space-y-1 text-sm">
                                @foreach($shopCategories as $cat)
                                    @php
                                        $cId = $cat['id'] ?? null;
                                        $cName = $cat['category_name'] ?? $cat['name'] ?? '';
                                        $cCount = $categoryCounts[$cId] ?? 0;
                                    @endphp
                                    <li>
                                        <button
                                            type="button"
                                            @click="tab = 'all'; selectedCategory = (selectedCategory === {{ json_encode($cId) }} ? null : {{ json_encode($cId) }})"
                                            :class="selectedCategory === {{ json_encode($cId) }} ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50'"
                                            class="flex w-full items-center justify-between rounded-lg px-2.5 py-2 text-left transition"
                                        >
                                            <span class="truncate">{{ $cName }}</span>
                                            <span class="text-xs text-slate-400">({{ $cCount }})</span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </aside>

                {{-- Colonne Droite : Onglets + Produits / Avis (9 cols) --}}
                <div class="space-y-5 lg:col-span-9">
                    {{-- Barre d'onglets + Filtres + Switch Grille/Liste --}}
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-200/80 bg-white px-4 py-3 shadow-xs">
                        <div class="flex flex-wrap items-center gap-2 text-sm">
                            <button
                                type="button"
                                @click="tab = 'all'; selectedCategory = null"
                                :class="tab === 'all' ? 'bg-slate-100 font-semibold text-slate-900' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-lg px-4 py-2 transition"
                            >
                                Tous les produits
                            </button>
                            <button
                                type="button"
                                @click="tab = 'categories'"
                                :class="tab === 'categories' ? 'bg-slate-100 font-semibold text-slate-900' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-lg px-4 py-2 transition"
                            >
                                Par catégories
                            </button>
                            <button
                                type="button"
                                @click="tab = 'reviews'"
                                :class="tab === 'reviews' ? 'bg-slate-100 font-semibold text-slate-900' : 'text-slate-600 hover:text-slate-900'"
                                class="rounded-lg px-4 py-2 transition"
                            >
                                Avis
                            </button>
                        </div>

                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                @click="showFilters = !showFilters"
                                class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 1 1-3 0m3 0a1.5 1.5 0 1 0-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m-9.75 0h9.75" /></svg>
                                Filtres
                            </button>

                            <div class="inline-flex items-center rounded-lg border border-slate-200 bg-slate-50 p-0.5">
                                <button
                                    type="button"
                                    @click="viewMode = 'grid'"
                                    :class="viewMode === 'grid' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-400 hover:text-slate-700'"
                                    class="rounded-md p-1.5 transition"
                                    aria-label="Vue grille"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" /></svg>
                                </button>
                                <button
                                    type="button"
                                    @click="viewMode = 'list'"
                                    :class="viewMode === 'list' ? 'bg-white text-slate-900 shadow-xs' : 'text-slate-400 hover:text-slate-700'"
                                    class="rounded-md p-1.5 transition"
                                    aria-label="Vue liste"
                                >
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 6.75h12M8.25 12h12m-12 5.25h12M3.75 6.75h.007v.008H3.75V6.75Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0ZM3.75 12h.007v.008H3.75V12Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm-.375 5.25h.007v.008H3.75v-.008Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" /></svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Barre de filtre rapide repliable --}}
                    <div x-show="showFilters" x-cloak class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-xs">
                        <input
                            type="search"
                            x-model="search"
                            placeholder="Filtrer les produits de {{ $shopName }}..."
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none"
                        >
                    </div>

                    {{-- Onglet 1 : Tous les produits --}}
                    <div x-show="tab === 'all' || tab === 'categories'">
                        @if(empty($shopProducts))
                            <div class="rounded-2xl border border-slate-200/80 bg-white px-6 py-14 text-center">
                                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-slate-100 text-slate-500">
                                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/>
                                    </svg>
                                </div>
                                <h3 class="mt-4 text-base font-semibold text-slate-900">Aucun produit disponible</h3>
                                <p class="mx-auto mt-1.5 max-w-sm text-sm text-slate-500">
                                    Cette boutique n'a pas encore publié d'articles. Revenez bientôt ou parcourez les autres boutiques.
                                </p>
                                <a
                                    href="{{ route('client.shops.index') }}"
                                    class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#ed7e0f] px-5 py-2.5 text-sm font-medium text-white transition hover:bg-[#d97009]"
                                >
                                    <span>Voir les autres boutiques</span>
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/>
                                    </svg>
                                </a>
                            </div>
                        @else
                            <div
                                :class="viewMode === 'grid'
                                    ? 'grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3'
                                    : 'space-y-4'"
                            >
                                @foreach($shopProducts as $product)
                                    @php
                                        $pUrl = $product['product_url'] ?? $product['id'] ?? '';
                                        $pName = $product['product_name'] ?? 'Produit';
                                        $pImg = $product['product_profile'] ?? asset('images/favicon.png');
                                        $pStock = $product['product_quantity'] ?? 0;
                                        $pCatIds = array_values(array_filter(array_map(fn ($c) => $c['id'] ?? null, $product['product_categories'] ?? [])));

                                        // Pastilles couleur
                                        $swatches = [];
                                        $variations = is_array($product['variations'] ?? null) ? $product['variations'] : [];
                                        foreach ($variations as $var) {
                                            $hex = $var['color']['hex'] ?? null;
                                            if ($hex && !isset($swatches[$hex]) && count($swatches) < 5) {
                                                $swatches[$hex] = $var['color']['name'] ?? '';
                                            }
                                        }

                                        // Prix (simple ou min variations)
                                        $displayPrice = (float) ($product['product_price'] ?? 0);
                                        if ($displayPrice <= 0 && !empty($variations)) {
                                            $prices = [];
                                            foreach ($variations as $variation) {
                                                if (!empty($variation['price']) && (float) $variation['price'] > 0) {
                                                    $prices[] = (float) $variation['price'];
                                                }
                                                if (!empty($variation['attributes']) && is_array($variation['attributes'])) {
                                                    foreach ($variation['attributes'] as $attr) {
                                                        if (!empty($attr['price']) && (float) $attr['price'] > 0) {
                                                            $prices[] = (float) $attr['price'];
                                                        }
                                                    }
                                                }
                                            }
                                            if (!empty($prices)) {
                                                $displayPrice = min($prices);
                                            }
                                        }
                                    @endphp

                                    <div
                                        x-show="matches({{ json_encode($pName) }}, {{ json_encode($pCatIds) }})"
                                        :class="viewMode === 'list' ? 'flex items-center gap-5' : 'flex flex-col'"
                                        class="group overflow-hidden rounded-2xl border border-slate-200/70 bg-white p-4 shadow-xs transition hover:shadow-md"
                                    >
                                        {{-- Image produit + pastilles couleur centrées en bas --}}
                                        <a
                                            href="{{ route('client.products.show', ['productUrl' => $pUrl]) }}"
                                            wire:navigate
                                            :class="viewMode === 'list' ? 'h-32 w-32 shrink-0' : 'h-52 w-full'"
                                            class="relative block overflow-hidden rounded-xl bg-white"
                                        >
                                            <img
                                                src="{{ $pImg }}"
                                                alt="{{ $pName }}"
                                                class="h-full w-full object-contain transition duration-300 group-hover:scale-105"
                                                loading="lazy"
                                                decoding="async"
                                            >

                                            @if(!empty($swatches))
                                                <div class="absolute bottom-2.5 left-1/2 flex -translate-x-1/2 items-center gap-1.5 rounded-full bg-white px-3 py-1.5 shadow-md ring-1 ring-slate-100">
                                                    @foreach($swatches as $hex => $cName)
                                                        <span
                                                            title="{{ $cName }}"
                                                            class="h-3.5 w-3.5 rounded-full border border-slate-200"
                                                            style="background-color: {{ $hex }};"
                                                        ></span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </a>

                                        {{-- Détails + Prix + Bouton Ajouter au panier (fidèle à la capture) --}}
                                        <div class="mt-3 flex flex-1 flex-col justify-between">
                                            <div>
                                                <a
                                                    href="{{ route('client.products.show', ['productUrl' => $pUrl]) }}"
                                                    wire:navigate
                                                    class="block truncate text-sm font-semibold text-slate-900 hover:text-[#ed7e0f]"
                                                >
                                                    {{ $pName }}
                                                </a>
                                                <p class="mt-1 text-xs text-slate-500">
                                                    Stock: {{ $pStock !== null ? $pStock : 10 }} disponibles
                                                </p>
                                            </div>

                                            <div class="mt-3.5 flex items-center justify-between gap-2">
                                                <span class="text-sm font-bold text-slate-900 sm:text-base">
                                                    {{ $displayPrice > 0 ? number_format($displayPrice, 0, ',', ' ') . ' Fcfa' : 'Voir prix' }}
                                                </span>
                                                <button
                                                    type="button"
                                                    x-on:click="Livewire.dispatch('quick-add-to-cart', { product: @js($product) })"
                                                    class="shrink-0 rounded-lg bg-[#ed7e0f] px-3.5 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00]"
                                                >
                                                    Ajouter au panier
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Onglet 3 : Avis boutique --}}
                    <div x-show="tab === 'reviews'" x-cloak class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-xs">
                        <h2 class="text-lg font-bold text-slate-900">Avis sur {{ $shopName }} ({{ count($reviews ?? []) }})</h2>
                        <div class="mt-4 space-y-4">
                            @forelse($reviews ?? [] as $review)
                                <div class="rounded-xl bg-slate-50 p-4">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="font-semibold text-slate-900">{{ $review['userName'] ?? $review['user']['userName'] ?? 'Client Akevas' }}</span>
                                        <span class="font-bold text-amber-500">★ {{ (int) ($review['rating'] ?? 5) }}/5</span>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-600">{{ $review['comment'] ?? '' }}</p>
                                </div>
                            @empty
                                <p class="py-6 text-center text-sm text-slate-500">Aucun avis pour cette boutique pour le moment.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
@endsection
