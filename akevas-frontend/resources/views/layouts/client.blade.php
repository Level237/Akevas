@extends('layouts.base')

@section('layout')
    @php
        $sellerBaseUrl = 'https://' . config('akevas.domains.seller');
        $deliveryBaseUrl = 'https://' . config('akevas.domains.delivery');

        $navGenders = !empty($genders ?? [])
            ? $genders
            : [
                ['id' => 2, 'gender_name' => 'FEMME'],
                ['id' => 1, 'gender_name' => 'HOMME'],
                ['id' => 3, 'gender_name' => 'ENFANT'],
            ];

        $navCategories = !empty($categories ?? [])
            ? array_slice($categories, 0, 8)
            : [
                ['category_url' => 'vetements', 'category_name' => 'Vêtements'],
                ['category_url' => 'bijoux', 'category_name' => 'Bijoux'],
                ['category_url' => 'chaussures', 'category_name' => 'Chaussures'],
                ['category_url' => 'parfums', 'category_name' => 'Parfums'],
                ['category_url' => 'meches', 'category_name' => 'Mèches'],
                ['category_url' => 'soins-et-beaute', 'category_name' => 'Soins et beauté'],
                ['category_url' => 'sport', 'category_name' => 'Sport'],
                ['category_url' => 'accessoires', 'category_name' => 'Accessoires'],
            ];
    @endphp

    <div class="flex min-h-screen flex-col bg-[#F8F9FC]">
        {{-- 1. TopBar bordeaux (masquée si utilisateur connecté) --}}
        @if(!$portalAuthenticated)
            <div class="bg-[#6e0a13] px-3.5 py-2.5 text-white sm:px-4">
                <div class="mx-auto flex max-w-[1440px] items-center justify-between gap-3 text-left md:justify-center md:text-center">
                    <span class="text-[11px] font-bold uppercase leading-tight tracking-wide sm:text-sm">
                        DEVENEZ VENDEUR SUR AKEVAS
                    </span>
                    <a
                        href="{{ $sellerBaseUrl }}"
                        class="inline-flex shrink-0 items-center rounded-md bg-[#ed7e0f] px-3.5 py-2 text-xs font-bold text-white shadow-sm transition hover:bg-[#d66a00] sm:px-4 sm:py-1.5 sm:text-sm"
                    >
                        Créer votre boutique
                    </a>
                </div>
            </div>
        @endif

        {{-- 2. Header principal --}}
        <header class="sticky top-0 z-40 bg-white shadow-[0_1px_0_0_rgba(15,23,42,0.06)]">
            {{-- Header Mobile (< md) : Hamburger gauche | Logo centré | Loupe, Compte, Panier droite --}}
            <div class="relative flex h-[64px] items-center justify-between px-4 md:hidden">
                <button
                    type="button"
                    onclick="window.dispatchEvent(new CustomEvent('open-category-menu'))"
                    class="inline-flex items-center justify-center rounded-lg p-1.5 text-slate-900 transition hover:bg-slate-100"
                    aria-label="Menu"
                >
                    <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                </button>

                <a
                    href="{{ route('client.home') }}"
                    wire:navigate
                    class="absolute left-1/2 flex -translate-x-1/2 items-center"
                    aria-label="Akevas Accueil"
                >
                    <x-brand.logo size="sm" />
                </a>

                <div class="flex items-center gap-1.5">
                    <button
                        type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-mobile-search'))"
                        class="inline-flex items-center justify-center rounded-full p-2 text-slate-800 transition hover:bg-slate-100 hover:text-[#ed7e0f]"
                        aria-label="Rechercher"
                    >
                        <i class="fa-solid fa-magnifying-glass text-base" aria-hidden="true"></i>
                    </button>

                    <a
                        href="{{ $portalAuthenticated ? route('client.account') : route('client.login') }}"
                        class="inline-flex items-center justify-center rounded-full {{ $portalAuthenticated ? 'p-1' : 'p-2 text-slate-800 hover:text-[#ed7e0f]' }} transition hover:bg-slate-100"
                        aria-label="{{ $portalAuthenticated ? 'Mon compte' : 'Connexion' }}"
                    >
                        @if($portalAuthenticated)
                            <x-user.avatar :user="$portalUser" size="xs" />
                        @else
                            <i class="fa-regular fa-user text-lg" aria-hidden="true"></i>
                        @endif
                    </a>

                    @livewire(\App\Modules\Client\Livewire\CartBadge::class)
                </div>
            </div>

            {{-- Header Desktop (>= md) : Logo | Barre de recherche | FEMME HOMME ENFANT | Compte | Panier --}}
            <div class="mx-auto hidden h-[72px] max-w-[1440px] items-center justify-between gap-6 px-4 sm:px-6 md:flex lg:px-8">
                {{-- Logo Akevas (composant SVG + wordmark net) --}}
                <a href="{{ route('client.home') }}" wire:navigate class="flex shrink-0 items-center" aria-label="Akevas Accueil">
                    <x-brand.logo size="md" />
                </a>

                {{-- Barre de recherche centrale (desktop) --}}
                <div class="hidden max-w-[480px] flex-1 md:block">
                    @livewire(\App\Modules\Client\Livewire\SearchBar::class)
                </div>

                {{-- Liens Genres + Icônes Compte & Panier --}}
                <div class="flex items-center gap-5">
                    <nav class="hidden items-center gap-5 lg:flex" aria-label="Genres">
                        @foreach($navGenders as $gender)
                            @php
                                $navGenderName = (string) ($gender['gender_name'] ?? $gender['name'] ?? '');
                                $navGenderSlug = \Illuminate\Support\Str::slug($navGenderName);
                                $currentQueryGender = \Illuminate\Support\Str::slug((string) (request()->query('gender') ?? request()->query('g') ?? ''));
                                $isActiveGender = request()->routeIs('client.gender.home') && $currentQueryGender !== '' && $currentQueryGender === $navGenderSlug;
                            @endphp
                            <a
                                href="{{ route('client.gender.home', ['gender' => $navGenderSlug]) }}"
                                wire:navigate
                                class="text-xs font-semibold uppercase tracking-wider transition hover:text-[#ed7e0f] {{ $isActiveGender ? 'text-[#ed7e0f]' : 'text-slate-800' }}"
                            >
                                {{ $navGenderName }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="flex items-center gap-3">
                        {{-- Icône Compte / Avatar & Menu utilisateur --}}
                        @if($portalAuthenticated)
                            @php
                                $headerUserName = trim((string) ($portalUser['userName'] ?? $portalUser['name'] ?? 'Mon compte'));
                                $headerUserSub = trim((string) ($portalUser['email'] ?? $portalUser['phone_number'] ?? ''));
                            @endphp
                            <div class="relative" x-data="{ userMenu: false }" @click.outside="userMenu = false">
                                <button
                                    type="button"
                                    @click="userMenu = !userMenu"
                                    class="inline-flex items-center gap-1.5 rounded-full p-1 pr-2 text-slate-800 transition hover:bg-slate-100"
                                    aria-label="Mon compte"
                                >
                                    <x-user.avatar :user="$portalUser" size="sm" />
                                    <i class="fa-solid fa-chevron-down text-[10px] text-slate-400 transition-transform" :class="userMenu ? 'rotate-180' : ''" aria-hidden="true"></i>
                                </button>
                                <div
                                    x-show="userMenu"
                                    x-cloak
                                    x-transition:enter="transition ease-out duration-150"
                                    x-transition:enter-start="opacity-0 translate-y-1"
                                    x-transition:enter-end="opacity-100 translate-y-0"
                                    class="absolute right-0 z-50 mt-2 w-64 rounded-xl border border-slate-200 bg-white py-2 shadow-xl"
                                >
                                    <div class="flex items-center gap-3 border-b border-slate-100 px-4 py-3">
                                        <x-user.avatar :user="$portalUser" size="sm" />
                                        <div class="min-w-0 flex-1">
                                            <p class="truncate text-sm font-semibold text-slate-900">{{ $headerUserName }}</p>
                                            @if($headerUserSub !== '')
                                                <p class="truncate text-xs text-slate-500">{{ $headerUserSub }}</p>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="border-b border-slate-100 px-3 py-2.5">
                                        <a
                                            href="{{ route('client.account') }}"
                                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#ed7e0f] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#d66a00]"
                                        >
                                            <i class="fa-solid fa-gauge-high" aria-hidden="true"></i>
                                            <span>Tableau de bord</span>
                                        </a>
                                    </div>

                                    <div class="space-y-0.5 px-2 py-1.5 text-sm text-slate-700">
                                        <a href="{{ route('client.orders') }}" class="flex items-center gap-3 rounded-lg px-2.5 py-2 hover:bg-slate-50 hover:text-slate-900">
                                            <i class="fa-solid fa-box w-4 text-center text-slate-400" aria-hidden="true"></i>
                                            <span>Mes commandes</span>
                                        </a>
                                        <a href="{{ route('client.cart') }}" class="flex items-center gap-3 rounded-lg px-2.5 py-2 hover:bg-slate-50 hover:text-slate-900">
                                            <i class="fa-solid fa-cart-shopping w-4 text-center text-slate-400" aria-hidden="true"></i>
                                            <span>Mon panier</span>
                                        </a>
                                        <a href="{{ route('client.profile') }}" class="flex items-center gap-3 rounded-lg px-2.5 py-2 hover:bg-slate-50 hover:text-slate-900">
                                            <i class="fa-solid fa-user w-4 text-center text-slate-400" aria-hidden="true"></i>
                                            <span>Mon profil</span>
                                        </a>
                                        <a href="{{ url('/contact') }}" class="flex items-center gap-3 rounded-lg px-2.5 py-2 hover:bg-slate-50 hover:text-slate-900">
                                            <i class="fa-solid fa-headset w-4 text-center text-slate-400" aria-hidden="true"></i>
                                            <span>Contactez le support</span>
                                        </a>
                                    </div>

                                    <form method="POST" action="{{ route('client.logout') }}" class="border-t border-slate-100 px-2 pt-1.5">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-3 rounded-lg px-2.5 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                            <i class="fa-solid fa-right-from-bracket w-4 text-center" aria-hidden="true"></i>
                                            <span>Déconnexion</span>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @else
                            <a
                                href="{{ route('client.login') }}"
                                class="inline-flex items-center justify-center rounded-full p-2 text-slate-800 transition hover:bg-slate-100 hover:text-[#ed7e0f]"
                                aria-label="Connexion"
                            >
                                <i class="fa-regular fa-user text-lg" aria-hidden="true"></i>
                            </a>
                        @endif

                        {{-- Icône Panier Livewire avec badge dynamique --}}
                        @livewire(\App\Modules\Client\Livewire\CartBadge::class)
                    </div>
                </div>
            </div>

            {{-- Ligne 2 Desktop : Hamburger orange à gauche + Catégories centrées avec MegaMenu au survol --}}
            @php
                $activeQueryGenderSlug = \Illuminate\Support\Str::slug((string) (request()->query('gender') ?? request()->query('g') ?? ''));
                $megaGenderMap = ['homme' => 1, 'femme' => 2, 'enfant' => 3];
                $megaGenderId = $megaGenderMap[$activeQueryGenderSlug] ?? null;

                $megaCategoriesPayload = array_map(static function (array $cat): array {
                    return [
                        'id' => $cat['id'] ?? null,
                        'name' => (string) ($cat['category_name'] ?? $cat['name'] ?? ''),
                        'url' => (string) ($cat['category_url'] ?? $cat['id'] ?? ''),
                        'image' => \App\Core\Support\ProductNormalizer::validImageUrl($cat['category_profile'] ?? $cat['image'] ?? null) ?? '',
                    ];
                }, $navCategories);
            @endphp
            <div
                class="relative hidden border-t border-slate-100 md:block"
                x-data="{
                    categories: @js($megaCategoriesPayload),
                    genderId: @js($megaGenderId),
                    activeCat: null,
                    loading: false,
                    cache: {},
                    closeTimer: null,
                    openCategory(cat) {
                        clearTimeout(this.closeTimer);
                        this.activeCat = cat;
                        if (!cat || !cat.id) return;
                        const cacheKey = `${cat.id}_${this.genderId ?? 'all'}`;
                        if (this.cache[cacheKey] !== undefined) {
                            this.loading = false;
                            return;
                        }
                        this.loading = true;
                        const qs = this.genderId ? `?gender=${this.genderId}` : '';
                        fetch(`/_categories/${encodeURIComponent(cat.id)}/children${qs}`, {
                            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                        })
                        .then(r => r.ok ? r.json() : { groups: {} })
                        .then(payload => {
                            this.cache[cacheKey] = this.normalizeGroups(payload.groups || {});
                        })
                        .catch(() => {
                            this.cache[cacheKey] = [];
                        })
                        .finally(() => {
                            if (this.activeCat && this.activeCat.id === cat.id) {
                                this.loading = false;
                            }
                        });
                    },
                    scheduleClose() {
                        clearTimeout(this.closeTimer);
                        this.closeTimer = setTimeout(() => {
                            this.activeCat = null;
                        }, 130);
                    },
                    cancelClose() {
                        clearTimeout(this.closeTimer);
                    },
                    currentColumns() {
                        if (!this.activeCat || !this.activeCat.id) return [];
                        const cacheKey = `${this.activeCat.id}_${this.genderId ?? 'all'}`;
                        return this.cache[cacheKey] || [];
                    },
                    normalizeGroups(groups) {
                        if (!groups || typeof groups !== 'object') return [];
                        const cols = [];
                        for (const [key, items] of Object.entries(groups)) {
                            if (!Array.isArray(items) || items.length === 0) continue;
                            if (key === 'sans_genre') {
                                for (const parentCat of items) {
                                    if (Array.isArray(parentCat.children) && parentCat.children.length > 0) {
                                        cols.push({
                                            title: parentCat.category_name || parentCat.name || '',
                                            links: parentCat.children.map(c => ({
                                                label: c.category_name || c.name || '',
                                                url: `/c/${c.category_url || c.id || ''}`,
                                            })),
                                        });
                                    }
                                }
                            } else {
                                cols.push({
                                    title: key,
                                    links: items.map(item => ({
                                        label: item.category_name || item.name || '',
                                        url: `/c/${item.category_url || item.id || ''}`,
                                    })),
                                });
                            }
                        }
                        return cols;
                    }
                }"
                @mouseleave="scheduleClose()"
                @keydown.escape.window="activeCat = null"
            >
                <div class="mx-auto flex h-11 max-w-[1440px] items-center justify-between px-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        onclick="window.dispatchEvent(new CustomEvent('open-category-menu'))"
                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-[#ed7e0f] transition hover:bg-orange-50"
                        aria-label="Toutes les catégories"
                    >
                        <i class="fa-solid fa-bars text-base" aria-hidden="true"></i>
                    </button>

                    <nav class="no-scrollbar flex flex-1 items-center justify-center gap-6 overflow-x-auto px-6" aria-label="Catégories">
                        <template x-for="cat in categories" :key="cat.url || cat.name">
                            <a
                                :href="`/c/${cat.url}`"
                                wire:navigate
                                @mouseenter="openCategory(cat)"
                                @focus="openCategory(cat)"
                                @click="activeCat = null"
                                class="inline-flex h-11 shrink-0 items-center gap-1.5 text-[13px] font-medium transition"
                                :class="activeCat && activeCat.url === cat.url ? 'text-[#ed7e0f]' : 'text-slate-700 hover:text-[#ed7e0f]'"
                            >
                                <span x-text="cat.name"></span>
                                <i
                                    class="fa-solid fa-chevron-down text-[10px] transition-transform duration-200"
                                    :class="activeCat && activeCat.url === cat.url ? 'rotate-180 text-[#ed7e0f]' : 'text-slate-400'"
                                    aria-hidden="true"
                                ></i>
                            </a>
                        </template>
                    </nav>

                    <div class="w-8 shrink-0"></div>
                </div>

                {{-- Panneau déroulant MegaMenu plein cadre sous le header --}}
                <div
                    x-show="activeCat !== null"
                    x-cloak
                    @mouseenter="cancelClose()"
                    @mouseleave="scheduleClose()"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="absolute inset-x-0 top-full z-50 border-t border-slate-100 bg-white shadow-xl"
                >
                    <div class="mx-auto max-w-[1440px] px-6 py-7 lg:px-8">
                        {{-- Skeleton de chargement --}}
                        <div x-show="loading" class="grid grid-cols-4 gap-8">
                            <div class="col-span-3 grid grid-cols-3 gap-8">
                                <div class="space-y-3">
                                    <div class="h-4 w-24 animate-pulse rounded bg-slate-200"></div>
                                    <div class="h-3.5 w-32 animate-pulse rounded bg-slate-100"></div>
                                    <div class="h-3.5 w-28 animate-pulse rounded bg-slate-100"></div>
                                    <div class="h-3.5 w-36 animate-pulse rounded bg-slate-100"></div>
                                </div>
                                <div class="space-y-3">
                                    <div class="h-4 w-24 animate-pulse rounded bg-slate-200"></div>
                                    <div class="h-3.5 w-32 animate-pulse rounded bg-slate-100"></div>
                                    <div class="h-3.5 w-28 animate-pulse rounded bg-slate-100"></div>
                                    <div class="h-3.5 w-36 animate-pulse rounded bg-slate-100"></div>
                                </div>
                                <div class="space-y-3">
                                    <div class="h-4 w-24 animate-pulse rounded bg-slate-200"></div>
                                    <div class="h-3.5 w-32 animate-pulse rounded bg-slate-100"></div>
                                    <div class="h-3.5 w-28 animate-pulse rounded bg-slate-100"></div>
                                    <div class="h-3.5 w-36 animate-pulse rounded bg-slate-100"></div>
                                </div>
                            </div>
                            <div class="col-span-1">
                                <div class="h-[200px] w-full animate-pulse rounded-xl bg-slate-200"></div>
                            </div>
                        </div>

                        {{-- Contenu réel des sous-catégories --}}
                        <div x-show="!loading" class="grid grid-cols-4 gap-8">
                            <div class="col-span-3">
                                <div x-show="currentColumns().length > 0" class="grid grid-cols-3 gap-x-8 gap-y-6">
                                    <template x-for="col in currentColumns()" :key="col.title">
                                        <div>
                                            <h3 class="mb-3 border-b border-slate-100 pb-2 text-xs font-bold uppercase tracking-wider text-slate-900" x-text="col.title"></h3>
                                            <ul class="space-y-2">
                                                <template x-for="link in col.links" :key="link.url + link.label">
                                                    <li>
                                                        <a
                                                            :href="link.url"
                                                            wire:navigate
                                                            @click="activeCat = null"
                                                            class="block text-sm text-slate-600 transition hover:text-[#ed7e0f]"
                                                            x-text="link.label"
                                                        ></a>
                                                    </li>
                                                </template>
                                            </ul>
                                        </div>
                                    </template>
                                </div>

                                <div x-show="currentColumns().length === 0" class="flex h-full flex-col justify-center py-4">
                                    <p class="text-sm font-medium text-slate-900" x-text="activeCat ? `Tout voir dans ${activeCat.name}` : ''"></p>
                                    <p class="mt-1 text-xs text-slate-500">Parcourez tous les articles disponibles dans cette catégorie.</p>
                                    <a
                                        :href="activeCat ? `/c/${activeCat.url}` : '#'"
                                        wire:navigate
                                        @click="activeCat = null"
                                        class="mt-4 inline-flex w-fit items-center gap-1.5 text-sm font-semibold text-[#ed7e0f] hover:underline"
                                    >
                                        <span>Voir la catégorie</span>
                                        <i class="fa-solid fa-arrow-right text-xs" aria-hidden="true"></i>
                                    </a>
                                </div>
                            </div>

                            {{-- Carte visuelle de la catégorie active --}}
                            <div class="col-span-1">
                                <a
                                    :href="activeCat ? `/c/${activeCat.url}` : '#'"
                                    wire:navigate
                                    @click="activeCat = null"
                                    class="group relative block h-[210px] overflow-hidden rounded-xl bg-slate-900"
                                >
                                    <template x-if="activeCat && activeCat.image">
                                        <img
                                            :src="activeCat.image"
                                            :alt="activeCat.name"
                                            class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                        >
                                    </template>
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/30 to-transparent"></div>
                                    <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                        <p class="text-lg font-bold leading-snug" x-text="activeCat ? `Collection ${activeCat.name}` : ''"></p>
                                        <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-white px-4 py-1.5 text-xs font-semibold text-slate-900 transition group-hover:bg-[#ed7e0f] group-hover:text-white">
                                            <span>Découvrir</span>
                                            <i class="fa-solid fa-chevron-right text-[10px]" aria-hidden="true"></i>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Menu latéral Catégories par genre (consomme GET /api/current/gender/{id}) --}}
        @livewire(\App\Modules\Client\Livewire\CategoryMenuDrawer::class)

        {{-- Recherche plein écran mobile (calquée sur search.tsx) --}}
        @livewire(\App\Modules\Client\Livewire\MobileSearchModal::class)

        {{-- Contenu principal --}}
        <main class="flex-1 pb-20 md:pb-0">
            @yield('content')
        </main>

        {{-- Modale globale d'ajout rapide au panier (produits variés) --}}
        @livewire(\App\Modules\Client\Livewire\QuickAddToCartModal::class)

        {{-- Bouton d'aide flottant (bas droite, fidèle à la maquette) --}}
        <a
            href="{{ url('/contact') }}"
            class="fixed bottom-20 right-4 z-40 flex h-12 w-12 items-center justify-center rounded-full border border-slate-200 bg-white text-[#ed7e0f] shadow-lg transition hover:scale-105 hover:shadow-xl md:bottom-6 md:right-6"
            aria-label="Besoin d'aide ?"
            title="Besoin d'aide ?"
        >
            <span class="absolute right-0.5 top-0.5 h-2.5 w-2.5 rounded-full bg-[#ed7e0f] ring-2 ring-white"></span>
            <i class="fa-solid fa-question text-lg" aria-hidden="true"></i>
        </a>

        {{-- Footer --}}
        <footer class="bg-black text-gray-200">
            <div class="mx-auto max-w-[1440px] px-4 py-12 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <h3 class="mb-4 text-base font-semibold text-white">Service Client</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="{{ url('/contact') }}" class="transition hover:text-[#ed7e0f]">Nous contacter</a></li>
                            <li><a href="{{ url('/terms-of-use') }}" class="transition hover:text-[#ed7e0f]">Conditions d'utilisation</a></li>
                            <li><a href="{{ url('/privacy-policy') }}" class="transition hover:text-[#ed7e0f]">Politique de confidentialité</a></li>
                            <li><a href="{{ url('/legal-terms') }}" class="transition hover:text-[#ed7e0f]">Mentions légales</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="mb-4 text-base font-semibold text-white">À propos d'AKEVAS</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="{{ url('/shops') }}" class="transition hover:text-[#ed7e0f]">Nos boutiques</a></li>
                            <li><a href="{{ url('/products') }}" class="transition hover:text-[#ed7e0f]">Catalogue produits</a></li>
                            <li><a href="{{ $sellerBaseUrl }}" class="transition hover:text-[#ed7e0f]">Vendre sur AKEVAS</a></li>
                            <li><a href="{{ $deliveryBaseUrl }}" class="transition hover:text-[#ed7e0f]">Devenir livreur</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="mb-4 text-base font-semibold text-white">Espaces dédiés</h3>
                        <ul class="space-y-2 text-sm text-gray-400">
                            <li><a href="{{ $sellerBaseUrl }}" class="transition hover:text-[#ed7e0f]">Portail Vendeur ({{ config('akevas.domains.seller') }})</a></li>
                            <li><a href="{{ $deliveryBaseUrl }}" class="transition hover:text-[#ed7e0f]">Portail Livreur ({{ config('akevas.domains.delivery') }})</a></li>
                        </ul>
                    </div>

                    <div>
                        <h3 class="mb-4 text-base font-semibold text-white">Paiement sécurisé</h3>
                        <p class="mb-4 text-sm text-gray-400">Payez facilement par Mobile Money ou carte bancaire.</p>
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/orange.jpeg') }}" alt="Orange Money" class="h-8 rounded bg-white p-0.5 object-contain">
                            <img src="{{ asset('images/momo.jpeg') }}" alt="MTN Mobile Money" class="h-8 rounded bg-white p-0.5 object-contain">
                            <img src="{{ asset('images/visa.png') }}" alt="Visa" class="h-8 rounded bg-white px-1.5 py-0.5 object-contain">
                        </div>
                    </div>
                </div>

                <div class="mt-10 border-t border-gray-800 pt-6 text-center text-xs text-gray-500">
                    &copy; {{ date('Y') }} Akevas Marketplace — Tous droits réservés.
                </div>
            </div>
        </footer>

        {{-- Navigation mobile fixe en bas (5 onglets) --}}
        <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white md:hidden">
            @php
                $isHomeNav = request()->routeIs('client.home') || request()->routeIs('client.gender.home');
                $isShopsNav = request()->routeIs('client.shops.*');
                $isProductsNav = request()->routeIs('client.products.*') || request()->routeIs('client.categories.*');
                $isCartNav = request()->routeIs('client.cart') || request()->routeIs('client.checkout');
                $isAccountNav = request()->routeIs('client.account') || request()->routeIs('client.orders*') || request()->routeIs('client.profile') || request()->routeIs('client.login');
            @endphp
            <div class="grid grid-cols-5 text-center text-[11px] font-medium text-slate-500">
                <a href="{{ route('client.home') }}" wire:navigate class="relative flex flex-col items-center gap-1 py-2 {{ $isHomeNav ? 'text-[#ed7e0f]' : '' }}">
                    @if($isHomeNav)
                        <span class="absolute top-0 h-0.5 w-10 rounded-full bg-[#ed7e0f]"></span>
                    @endif
                    <i class="fa-solid fa-house text-[18px]" aria-hidden="true"></i>
                    <span>Accueil</span>
                </a>
                <a href="{{ route('client.shops.index') }}" wire:navigate class="relative flex flex-col items-center gap-1 py-2 {{ $isShopsNav ? 'text-[#ed7e0f]' : '' }}">
                    @if($isShopsNav)
                        <span class="absolute top-0 h-0.5 w-10 rounded-full bg-[#ed7e0f]"></span>
                    @endif
                    <i class="fa-solid fa-store text-[18px]" aria-hidden="true"></i>
                    <span>Boutiques</span>
                </a>
                <a href="{{ route('client.products.index') }}" wire:navigate class="relative flex flex-col items-center gap-1 py-2 {{ $isProductsNav ? 'text-[#ed7e0f]' : '' }}">
                    @if($isProductsNav)
                        <span class="absolute top-0 h-0.5 w-10 rounded-full bg-[#ed7e0f]"></span>
                    @endif
                    <i class="fa-solid fa-bag-shopping text-[18px]" aria-hidden="true"></i>
                    <span>Produits</span>
                </a>
                <a href="{{ route('client.cart') }}" wire:navigate class="relative flex flex-col items-center gap-1 py-2 {{ $isCartNav ? 'text-[#ed7e0f]' : '' }}">
                    @if($isCartNav)
                        <span class="absolute top-0 h-0.5 w-10 rounded-full bg-[#ed7e0f]"></span>
                    @endif
                    <i class="fa-solid fa-cart-shopping text-[18px]" aria-hidden="true"></i>
                    <span>Panier</span>
                </a>
                <a href="{{ $portalAuthenticated ? route('client.account') : route('client.login') }}" class="relative flex flex-col items-center gap-1 py-2 {{ $isAccountNav ? 'text-[#ed7e0f]' : '' }}">
                    @if($isAccountNav)
                        <span class="absolute top-0 h-0.5 w-10 rounded-full bg-[#ed7e0f]"></span>
                    @endif
                    @if($portalAuthenticated)
                        <x-user.avatar :user="$portalUser" size="xs" class="!h-5 !w-5 !text-[9px]" />
                    @else
                        <i class="fa-solid fa-user text-[18px]" aria-hidden="true"></i>
                    @endif
                    <span>Compte</span>
                </a>
            </div>
        </nav>
    </div>
@endsection
