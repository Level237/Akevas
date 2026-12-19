@extends('layouts.client')

@section('title', 'Marketplace — Toutes les boutiques | Akevas')
@section('meta_description', 'Découvrez nos meilleures boutiques et trouvez des produits uniques qui correspondent à votre style sur Akevas Marketplace.')

@section('content')
    @php
        $currentPage = (int) ($meta['current_page'] ?? 1);
        $lastPage = (int) ($meta['last_page'] ?? 1);
        $activeFilterCount = ($selectedCategory !== '' ? 1 : 0)
            + ($sort !== 'allShops' ? 1 : 0)
            + ($premiumOnly ? 1 : 0)
            + ($search !== '' ? 1 : 0);
    @endphp

    <div x-data="{ mobileFiltersOpen: false }">
        {{-- 1. Hero Marketplace sombre (calqué sur ShopsPage.tsx) --}}
        <section class="relative flex min-h-[380px] w-full items-center overflow-hidden bg-black py-14 sm:min-h-[460px] lg:min-h-[520px]">
            <div class="absolute inset-0 z-0">
                <img
                    src="{{ asset('images/dress.jpg') }}"
                    alt="Marketplace Akevas"
                    class="h-full w-full object-cover object-center opacity-35 brightness-50"
                    decoding="async"
                    fetchpriority="high"
                >
                <div class="absolute inset-0 bg-gradient-to-r from-black via-black/80 to-black/30"></div>
            </div>

            <div class="relative z-10 mx-auto w-full max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <h1 class="bg-gradient-to-r from-white via-white to-orange-300 bg-clip-text text-4xl font-bold tracking-tight text-transparent sm:text-5xl md:text-6xl">
                    Marketplace
                </h1>
                <p class="mx-auto mt-4 max-w-2xl text-sm leading-relaxed text-gray-300 sm:text-lg">
                    Découvrez nos meilleures boutiques et trouvez des produits uniques qui correspondent à votre style
                </p>

                {{-- Barre de recherche dans le Hero (ouvre le modal ShopSearchModal) --}}
                <div class="mx-auto mt-8 max-w-2xl">
                    <button
                        type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-shop-search'))"
                        class="flex w-full items-center gap-3 rounded-2xl border border-white/20 bg-white/10 px-5 py-3.5 text-left text-sm text-gray-400 backdrop-blur-md transition hover:border-[#ed7e0f]/50 focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/40 sm:px-6 sm:py-4"
                    >
                        <svg class="h-5 w-5 shrink-0 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <span>Rechercher une boutique...</span>
                    </button>
                </div>

                {{-- Statistiques --}}
                <div class="mt-8 flex flex-wrap items-center justify-center gap-8 sm:gap-10">
                    <div class="flex items-center gap-3 text-left">
                        <div class="rounded-xl bg-white/10 p-3 text-orange-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-lg font-bold text-white sm:text-2xl">2000+</div>
                            <div class="text-xs text-gray-400 sm:text-sm">Boutiques</div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 text-left">
                        <div class="rounded-xl bg-white/10 p-3 text-orange-400">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18 9 11.25l4.306 4.306a11.95 11.95 0 0 1 5.814-5.518l2.74-1.22m0 0-5.94-2.281m5.94 2.28-2.28 5.941" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-lg font-bold text-white sm:text-2xl">50k+</div>
                            <div class="text-xs text-gray-400 sm:text-sm">Produits</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- 2. Contenu principal : Filtres gauche + Grille boutiques droite --}}
        <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
            {{-- Bouton Filtres mobile --}}
            <div class="mb-5 flex items-center justify-between lg:hidden">
                <button
                    type="button"
                    @click="mobileFiltersOpen = true"
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-xs"
                >
                    <svg class="h-4 w-4 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 0 1-.659 1.591l-5.432 5.432a2.25 2.25 0 0 0-.659 1.591v2.927a2.25 2.25 0 0 1-1.244 2.013L9.75 21v-6.568a2.25 2.25 0 0 0-.659-1.591L3.659 7.409A2.25 2.25 0 0 1 3 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0 1 12 3Z" />
                    </svg>
                    <span>Filtres</span>
                    @if($activeFilterCount > 0)
                        <span class="rounded-full bg-orange-100 px-2 py-0.5 text-xs font-semibold text-[#ed7e0f]">
                            {{ $activeFilterCount }}
                        </span>
                    @endif
                </button>
            </div>

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-4">
                {{-- Sidebar Filtres Desktop --}}
                <aside class="hidden lg:block">
                    <div class="sticky top-28 rounded-2xl border border-slate-100 bg-white p-6 shadow-xs">
                        <div class="mb-6 flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-slate-900">Filtres</h2>
                            @if($activeFilterCount > 0)
                                <a href="{{ route('client.shops.index') }}" wire:navigate class="text-xs font-medium text-[#ed7e0f] hover:underline">
                                    Réinitialiser
                                </a>
                            @endif
                        </div>

                        <form method="GET" action="{{ route('client.shops.index') }}" class="space-y-6">
                            @if($search !== '')
                                <input type="hidden" name="q" value="{{ $search }}">
                            @endif

                            {{-- Catégories --}}
                            <div>
                                <label for="shop-filter-category" class="block text-sm font-medium text-slate-900">Catégories</label>
                                <p class="mt-0.5 text-xs text-slate-500">Sélectionner une catégorie</p>
                                <select
                                    id="shop-filter-category"
                                    name="category"
                                    onchange="this.form.submit()"
                                    class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700 focus:border-[#ed7e0f] focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]/20"
                                >
                                    <option value="">Toutes catégories</option>
                                    @foreach($categories as $cat)
                                        @php $catName = (string) ($cat['category_name'] ?? $cat['name'] ?? ''); @endphp
                                        <option value="{{ $catName }}" @selected(mb_strtolower($selectedCategory) === mb_strtolower($catName))>
                                            {{ $catName }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- Trier par --}}
                            <div>
                                <p class="text-sm font-medium text-slate-900">Trier par</p>
                                <div class="mt-2.5 grid grid-cols-2 gap-2">
                                    @foreach([
                                        'allShops' => 'Toutes',
                                        'rating' => 'Notées',
                                        'followers' => 'Suivis',
                                        'newest' => 'Récents',
                                    ] as $sortKey => $sortLabel)
                                        <a
                                            href="{{ route('client.shops.index', array_filter(['q' => $search ?: null, 'category' => $selectedCategory ?: null, 'sort' => $sortKey !== 'allShops' ? $sortKey : null, 'premium' => $premiumOnly ? 1 : null])) }}"
                                            wire:navigate
                                            class="flex items-center justify-center rounded-lg border px-3 py-2 text-xs font-medium transition {{ $sort === $sortKey ? 'border-[#ed7e0f] bg-[#ed7e0f] text-white' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
                                        >
                                            {{ $sortLabel }}
                                        </a>
                                    @endforeach
                                </div>
                            </div>

                            {{-- Premium --}}
                            <div>
                                <p class="text-sm font-medium text-slate-900">Premium</p>
                                <label class="mt-2.5 flex cursor-pointer items-center justify-between rounded-lg border px-3 py-2.5 text-xs transition {{ $premiumOnly ? 'border-orange-300 bg-orange-50 text-slate-900' : 'border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}">
                                    <span class="font-medium">Boutiques Premium</span>
                                    <input
                                        type="checkbox"
                                        name="premium"
                                        value="1"
                                        @checked($premiumOnly)
                                        onchange="this.form.submit()"
                                        class="h-4 w-4 rounded border-slate-300 text-[#ed7e0f] focus:ring-[#ed7e0f]"
                                    >
                                </label>
                            </div>
                        </form>
                    </div>
                </aside>

                {{-- Grille des boutiques --}}
                <div class="lg:col-span-3">
                    @if(empty($shops))
                        <div class="rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-xs">
                            <p class="text-sm font-medium text-slate-700">Aucune boutique trouvée.</p>
                            @if($activeFilterCount > 0)
                                <a
                                    href="{{ route('client.shops.index') }}"
                                    wire:navigate
                                    class="mt-4 inline-flex items-center rounded-lg bg-[#ed7e0f] px-4 py-2 text-xs font-semibold text-white hover:bg-[#d66a00]"
                                >
                                    Réinitialiser les filtres
                                </a>
                            @endif
                        </div>
                    @else
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach($shops as $shop)
                                @php
                                    $shopId = $shop['shop_id'] ?? $shop['id'] ?? '';
                                    $shopTitle = $shop['shop_key'] ?? $shop['shop_name'] ?? 'Boutique';
                                    $shopProfile = \App\Core\Support\ProductNormalizer::validImageUrl($shop['shop_profile'] ?? null) ?? asset('images/favicon.png');
                                    $coverImg = \App\Core\Support\ProductNormalizer::validImageUrl($shop['images'][0]['path'] ?? null) ?? $shopProfile;
                                    $rating = (float) ($shop['review_average'] ?? 0);
                                    $town = trim((string) ($shop['town'] ?? ''));
                                    $quarter = trim((string) ($shop['quarter'] ?? ''));
                                    $location = trim(implode(' - ', array_filter([$town, $quarter])));
                                    $shopCategories = is_array($shop['categories'] ?? null) ? array_slice($shop['categories'], 0, 3) : [];
                                @endphp

                                <article class="group flex flex-col overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-xs transition hover:shadow-md">
                                    {{-- Image de couverture + Logo superposé --}}
                                    <div class="relative h-48 bg-slate-100">
                                        <a href="{{ route('client.shops.show', ['id' => $shopId]) }}" wire:navigate class="block h-full w-full overflow-hidden">
                                            <img
                                                src="{{ $coverImg }}"
                                                alt="{{ $shopTitle }}"
                                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                                loading="lazy"
                                                decoding="async"
                                            >
                                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/25 to-transparent"></div>
                                        </a>

                                        <div class="absolute -bottom-6 left-5 z-10 h-16 w-16 overflow-hidden rounded-xl border-4 border-white bg-white shadow-md">
                                            <img
                                                src="{{ $shopProfile }}"
                                                alt="{{ $shopTitle }}"
                                                class="h-full w-full object-cover"
                                                loading="lazy"
                                                decoding="async"
                                            >
                                        </div>
                                    </div>

                                    {{-- Contenu --}}
                                    <div class="flex flex-1 flex-col p-5 pt-8">
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0">
                                                <h3 class="truncate text-base font-semibold text-slate-900">
                                                    <a href="{{ route('client.shops.show', ['id' => $shopId]) }}" wire:navigate class="hover:text-[#ed7e0f]">
                                                        {{ $shopTitle }}
                                                    </a>
                                                </h3>
                                                @if($location !== '')
                                                    <p class="mt-1 flex items-center gap-1 truncate text-xs text-slate-500">
                                                        <svg class="h-3.5 w-3.5 shrink-0 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                                        </svg>
                                                        <span class="truncate">{{ $location }}</span>
                                                    </p>
                                                @endif
                                            </div>

                                            <div class="flex shrink-0 items-center gap-1 text-amber-400">
                                                <svg class="h-4 w-4 fill-current" viewBox="0 0 20 20">
                                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                                </svg>
                                                <span class="text-sm font-semibold text-slate-900">{{ number_format($rating, 1) }}</span>
                                            </div>
                                        </div>

                                        @if(!empty($shopCategories))
                                            <div class="mt-3.5 flex flex-wrap gap-1.5">
                                                @foreach($shopCategories as $cat)
                                                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600">
                                                        {{ $cat['category_name'] ?? $cat['name'] ?? '' }}
                                                    </span>
                                                @endforeach
                                            </div>
                                        @endif

                                        <div class="mt-auto pt-5">
                                            <a
                                                href="{{ route('client.shops.show', ['id' => $shopId]) }}"
                                                wire:navigate
                                                class="flex w-full items-center justify-center rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d66a00]"
                                            >
                                                Voir la boutique
                                            </a>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        {{-- Pagination API --}}
                        @if($lastPage > 1)
                            <div class="mt-8 flex items-center justify-center gap-2">
                                @if($currentPage > 1)
                                    <a
                                        href="{{ route('client.shops.index', array_filter(['page' => $currentPage - 1, 'q' => $search ?: null, 'category' => $selectedCategory ?: null, 'sort' => $sort !== 'allShops' ? $sort : null, 'premium' => $premiumOnly ? 1 : null])) }}"
                                        wire:navigate
                                        class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Précédent
                                    </a>
                                @endif

                                @for($p = max(1, $currentPage - 2); $p <= min($lastPage, $currentPage + 2); $p++)
                                    <a
                                        href="{{ route('client.shops.index', array_filter(['page' => $p, 'q' => $search ?: null, 'category' => $selectedCategory ?: null, 'sort' => $sort !== 'allShops' ? $sort : null, 'premium' => $premiumOnly ? 1 : null])) }}"
                                        wire:navigate
                                        class="rounded-lg px-3.5 py-2 text-xs font-semibold {{ $p === $currentPage ? 'bg-[#ed7e0f] text-white' : 'border border-slate-200 bg-white text-slate-700 hover:bg-slate-50' }}"
                                    >
                                        {{ $p }}
                                    </a>
                                @endfor

                                @if($currentPage < $lastPage)
                                    <a
                                        href="{{ route('client.shops.index', array_filter(['page' => $currentPage + 1, 'q' => $search ?: null, 'category' => $selectedCategory ?: null, 'sort' => $sort !== 'allShops' ? $sort : null, 'premium' => $premiumOnly ? 1 : null])) }}"
                                        wire:navigate
                                        class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50"
                                    >
                                        Suivant
                                    </a>
                                @endif
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>

        {{-- Drawer Filtres Mobile --}}
        <div x-show="mobileFiltersOpen" x-cloak class="fixed inset-0 z-50 flex lg:hidden">
            <div @click="mobileFiltersOpen = false" class="fixed inset-0 bg-black/45"></div>
            <div class="relative z-10 flex h-full w-80 max-w-[85vw] flex-col bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <span class="text-base font-bold text-slate-900">Filtres</span>
                    <button type="button" @click="mobileFiltersOpen = false" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100" aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto p-5">
                    <form method="GET" action="{{ route('client.shops.index') }}" class="space-y-6">
                        @if($search !== '')
                            <input type="hidden" name="q" value="{{ $search }}">
                        @endif
                        <div>
                            <label class="block text-sm font-medium text-slate-900">Catégories</label>
                            <select name="category" class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                                <option value="">Toutes catégories</option>
                                @foreach($categories as $cat)
                                    @php $catName = (string) ($cat['category_name'] ?? $cat['name'] ?? ''); @endphp
                                    <option value="{{ $catName }}" @selected(mb_strtolower($selectedCategory) === mb_strtolower($catName))>
                                        {{ $catName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-900">Trier par</label>
                            <select name="sort" class="mt-2 w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm text-slate-700">
                                <option value="allShops" @selected($sort === 'allShops')>Toutes</option>
                                <option value="rating" @selected($sort === 'rating')>Mieux notées</option>
                                <option value="newest" @selected($sort === 'newest')>Plus récentes</option>
                            </select>
                        </div>

                        <label class="flex items-center justify-between rounded-lg border border-slate-200 px-3 py-2.5 text-sm">
                            <span>Boutiques Premium</span>
                            <input type="checkbox" name="premium" value="1" @checked($premiumOnly) class="h-4 w-4 rounded border-slate-300 text-[#ed7e0f]">
                        </label>

                        <div class="flex gap-2 pt-2">
                            <a href="{{ route('client.shops.index') }}" class="flex-1 rounded-lg border border-slate-200 py-2.5 text-center text-sm font-medium text-slate-700">
                                Réinitialiser
                            </a>
                            <button type="submit" class="flex-1 rounded-lg bg-[#ed7e0f] py-2.5 text-sm font-semibold text-white">
                                Appliquer
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- Modal de recherche de boutique (calqué sur ShopSearch.tsx) --}}
        @livewire(\App\Modules\Client\Livewire\ShopSearchModal::class)
    </div>
@endsection
