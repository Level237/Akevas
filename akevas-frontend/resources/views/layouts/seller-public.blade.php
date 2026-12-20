@extends('layouts.base')

@section('body_class', 'min-h-screen bg-[#F8F9FC] text-slate-900 antialiased')

@section('layout')
    @php
        $clientBaseUrl = 'http://' . config('akevas.domains.client');
        $isSellerAuth = !empty($portalAuthenticated) && !empty($portalUser);
        $sellerName = trim((string) ($portalUser['shop']['shop_name'] ?? $portalUser['firstName'] ?? $portalUser['userName'] ?? $portalUser['name'] ?? 'Vendeur'));
        $sellerEmail = trim((string) ($portalUser['email'] ?? ''));
    @endphp

    {{-- 1. TopBar bordeaux (fidèle à topBar.tsx — masquée si connecté) --}}
    @if(!$isSellerAuth)
        <div class="bg-[#6E0A13] py-2.5 sm:py-3">
            <div class="flex flex-wrap items-center justify-center gap-3 px-4">
                <h2 class="text-xs font-bold uppercase tracking-wide text-white sm:text-base">
                    DEVENEZ VENDEUR SUR AKEVAS
                </h2>
                <a
                    href="{{ route('seller.guide') }}"
                    class="inline-flex items-center justify-center rounded-md bg-[#ed7e0f] px-4 py-2 text-xs font-bold text-white transition hover:bg-[#ed7e0f]/90 sm:text-sm"
                >
                    Créer votre boutique
                </a>
            </div>
        </div>
    @endif

    {{-- 2. Header principal (fidèle à header.tsx + menuNavigation.tsx + dropdown-account.tsx) --}}
    <header class="sticky top-0 z-40 w-full border-b border-slate-100 bg-white" x-data="{ mobileOpen: false }">
        {{-- Mobile (< md) --}}
        <div class="relative flex h-16 items-center justify-between px-4 md:hidden">
            <button
                type="button"
                @click="mobileOpen = true"
                class="-ml-2 rounded-lg p-2 text-slate-800 hover:bg-slate-100"
                aria-label="Ouvrir le menu"
            >
                <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
            </button>

            <a href="{{ route('seller.home') }}" class="absolute left-1/2 flex -translate-x-1/2 items-center" aria-label="Akevas Vendeur">
                <x-brand.logo size="sm" />
            </a>

            <a
                href="{{ $isSellerAuth ? route('seller.dashboard') : route('seller.login') }}"
                class="flex h-9 w-9 items-center justify-center rounded-full border-2 border-gray-200 bg-gradient-to-br from-[#ed7e0f] to-[#f19b45] text-white transition hover:border-[#ed7e0f]"
                aria-label="{{ $isSellerAuth ? 'Mon espace vendeur' : 'Se connecter' }}"
            >
                @if($isSellerAuth)
                    <x-user.avatar :user="$portalUser" size="sm" bg="bg-transparent" />
                @else
                    <i class="fa-regular fa-user text-sm" aria-hidden="true"></i>
                @endif
            </a>
        </div>

        {{-- Desktop (>= md) --}}
        <div class="mx-auto hidden max-w-[1440px] items-center justify-between gap-4 px-8 py-3 md:flex lg:px-16">
            {{-- Logo Akevas --}}
            <a href="{{ route('seller.home') }}" class="shrink-0" aria-label="Akevas Vendeur">
                <x-brand.logo size="lg" />
            </a>

            {{-- Menu Navigation centré (5 liens exacts de menuNavigation.tsx) --}}
            <nav class="flex flex-1 justify-center" aria-label="Navigation vendeur">
                <ul class="flex items-center gap-6 lg:gap-8">
                    <li class="py-2">
                        <a href="{{ route('seller.guide') }}" class="text-sm text-gray-700 transition-colors hover:text-[#ed7e0f] {{ request()->routeIs('seller.guide') ? 'font-medium text-[#ed7e0f]' : '' }}">
                            Guide du vendeur
                        </a>
                    </li>
                    <li class="py-2">
                        <a href="{{ route('seller.register.personal') }}" class="text-sm text-gray-700 transition-colors hover:text-[#ed7e0f] {{ request()->routeIs('seller.register*') ? 'font-medium text-[#ed7e0f]' : '' }}">
                            Devenir vendeur
                        </a>
                    </li>
                    <li class="py-2">
                        <a href="{{ route('seller.dashboard') }}" class="text-sm text-gray-700 transition-colors hover:text-[#ed7e0f]">
                            Espace Vendeur
                        </a>
                    </li>
                    <li class="py-2">
                        <a href="{{ $clientBaseUrl }}/shops" target="_blank" rel="noopener" class="text-sm text-gray-700 transition-colors hover:text-[#ed7e0f]">
                            Marketplace
                        </a>
                    </li>
                    <li class="py-2">
                        <a href="{{ $clientBaseUrl }}/contact" target="_blank" rel="noopener" class="text-sm text-gray-700 transition-colors hover:text-[#ed7e0f]">
                            Contact
                        </a>
                    </li>
                </ul>
            </nav>

            {{-- Actions droite : Avatar rond orange + Dropdown + Bouton Devenir vendeur pro --}}
            <div class="flex shrink-0 items-center gap-3.5">
                <div class="relative" x-data="{ open: false, timer: null }" @mouseenter="clearTimeout(timer); open = true" @mouseleave="timer = setTimeout(() => open = false, 150)" @click.outside="open = false">
                    <button
                        type="button"
                        @click="open = !open"
                        class="group flex h-9 w-9 cursor-pointer items-center justify-center rounded-full border-2 border-gray-200 bg-gradient-to-br from-[#ed7e0f] to-[#f19b45] text-white transition-colors hover:border-[#ed7e0f]"
                        aria-label="Menu compte vendeur"
                    >
                        @if($isSellerAuth)
                            <x-user.avatar :user="$portalUser" size="sm" bg="bg-transparent" />
                        @else
                            <i class="fa-regular fa-user text-sm" aria-hidden="true"></i>
                        @endif
                    </button>

                    <div
                        x-show="open"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute right-0 z-50 mt-2 w-64 rounded-lg border border-gray-200 bg-white py-2 shadow-lg"
                    >
                        @if(!$isSellerAuth)
                            <div class="px-4 py-3 text-center">
                                <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-500">
                                    <i class="fa-regular fa-user text-lg" aria-hidden="true"></i>
                                </div>
                                <p class="mb-3 text-sm text-gray-600">Connectez-vous pour accéder à votre compte</p>
                                <div class="space-y-2">
                                    <a href="{{ route('seller.login') }}" class="block w-full rounded-md bg-[#ed7e0f] py-2 text-center text-sm font-medium text-white transition hover:bg-[#ed7e0f]/90">
                                        Se connecter
                                    </a>
                                    <a href="{{ route('seller.register.personal') }}" class="block w-full rounded-md py-2 text-center text-sm font-medium text-gray-700 transition hover:bg-gray-100">
                                        S'inscrire
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="border-b border-gray-100 px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <x-user.avatar :user="$portalUser" size="md" bg="bg-gradient-to-br from-[#ed7e0f] to-[#f19b45]" />
                                    <div class="min-w-0">
                                        <p class="truncate text-sm font-semibold text-gray-900">{{ $sellerName }}</p>
                                        @if($sellerEmail !== '')
                                            <p class="truncate text-xs text-gray-500">{{ $sellerEmail }}</p>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="py-2">
                                <p class="px-4 py-1 text-xs font-medium text-gray-500">Navigation</p>
                                <a href="{{ route('seller.dashboard') }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <span class="flex items-center gap-3">
                                        <i class="fa-solid fa-store w-4 text-center text-gray-500" aria-hidden="true"></i>
                                        Dashboard
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-400" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('seller.products.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <span class="flex items-center gap-3">
                                        <i class="fa-solid fa-box w-4 text-center text-gray-500" aria-hidden="true"></i>
                                        Mes produits
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-400" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('seller.orders.index') }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <span class="flex items-center gap-3">
                                        <i class="fa-solid fa-cart-shopping w-4 text-center text-gray-500" aria-hidden="true"></i>
                                        Mes commandes
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-400" aria-hidden="true"></i>
                                </a>
                            </div>

                            <div class="border-t border-gray-100 pt-2">
                                <p class="px-4 py-1 text-xs font-medium text-gray-500">Réglages</p>
                                <a href="{{ route('seller.account') }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <span class="flex items-center gap-3">
                                        <i class="fa-regular fa-user w-4 text-center text-gray-500" aria-hidden="true"></i>
                                        Mon compte
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-400" aria-hidden="true"></i>
                                </a>
                                <a href="{{ route('seller.help') }}" class="flex items-center justify-between px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <span class="flex items-center gap-3">
                                        <i class="fa-regular fa-circle-question w-4 text-center text-gray-500" aria-hidden="true"></i>
                                        Aide
                                    </span>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-gray-400" aria-hidden="true"></i>
                                </a>
                                <form method="POST" action="{{ route('seller.logout') }}" class="mt-1">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                        <i class="fa-solid fa-right-from-bracket mr-3 w-4 text-center" aria-hidden="true"></i>
                                        Se déconnecter
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </div>

                <a
                    href="{{ route('seller.pro') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2 text-xs font-medium text-white transition hover:bg-[#ed7e0f]/90 sm:text-sm"
                >
                    <span>Devenir vendeur pro</span>
                    <i class="fa-solid fa-lock text-xs" aria-hidden="true"></i>
                </a>
            </div>
        </div>

        {{-- Drawer Mobile --}}
        <div x-show="mobileOpen" x-cloak class="fixed inset-0 z-50 md:hidden">
            <div @click="mobileOpen = false" class="absolute inset-0 bg-black/50"></div>
            <div class="relative flex h-full w-full max-w-xs flex-col bg-white shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-200 px-4 py-3">
                    <h2 class="text-base font-semibold text-slate-900">Menu</h2>
                    <button type="button" @click="mobileOpen = false" class="rounded-lg p-1.5 text-slate-600 hover:bg-slate-100" aria-label="Fermer">
                        <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 p-4 text-sm">
                    <a href="{{ route('seller.guide') }}" class="block rounded-lg px-3 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-[#ed7e0f]">Guide du vendeur</a>
                    <a href="{{ route('seller.register.personal') }}" class="block rounded-lg px-3 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-[#ed7e0f]">Devenir vendeur</a>
                    <a href="{{ route('seller.dashboard') }}" class="block rounded-lg px-3 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-[#ed7e0f]">Espace Vendeur</a>
                    <a href="{{ $clientBaseUrl }}/shops" target="_blank" rel="noopener" class="block rounded-lg px-3 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-[#ed7e0f]">Marketplace</a>
                    <a href="{{ $clientBaseUrl }}/contact" target="_blank" rel="noopener" class="block rounded-lg px-3 py-2.5 text-gray-700 hover:bg-orange-50 hover:text-[#ed7e0f]">Contact</a>
                </nav>

                <div class="space-y-2 border-t border-slate-200 p-4">
                    <a href="{{ route('seller.pro') }}" class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#ed7e0f] px-4 py-2.5 text-sm font-medium text-white">
                        <span>Devenir vendeur pro</span>
                        <i class="fa-solid fa-lock text-xs" aria-hidden="true"></i>
                    </a>
                    @if(!$isSellerAuth)
                        <a href="{{ route('seller.login') }}" class="block w-full rounded-lg border border-slate-300 px-4 py-2.5 text-center text-sm font-medium text-slate-700">
                            Se connecter
                        </a>
                        <a href="{{ route('seller.register.personal') }}" class="block w-full rounded-lg bg-slate-100 px-4 py-2.5 text-center text-sm font-medium text-slate-700">
                            S'inscrire
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer (fidèle à Homepage.tsx) --}}
    <footer class="bg-gray-900 py-8 pb-24 text-center text-white md:pb-8">
        <div class="mx-auto max-w-7xl px-4">
            <p class="text-sm text-gray-400">
                © {{ date('Y') }} Akevas. La marketplace africaine de confiance.
            </p>
        </div>
    </footer>

    {{-- Barre mobile fixe en bas (fidèle à mobile-nav.tsx) --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-200 bg-white md:hidden" aria-label="Navigation mobile vendeur">
        <div class="flex h-16 items-center justify-around">
            @foreach ([
                ['route' => 'seller.home', 'label' => 'Accueil', 'icon' => 'fa-solid fa-house', 'match' => 'seller.home'],
                ['route' => 'seller.guide', 'label' => 'Guide', 'icon' => 'fa-solid fa-store', 'match' => 'seller.guide'],
                ['route' => 'seller.products.index', 'label' => 'Produits', 'icon' => 'fa-solid fa-bag-shopping', 'match' => 'seller.products.*'],
                ['route' => 'seller.orders.index', 'label' => 'Commandes', 'icon' => 'fa-solid fa-cart-shopping', 'match' => 'seller.orders.*'],
                ['route' => $isSellerAuth ? 'seller.account' : 'seller.login', 'label' => 'Compte', 'icon' => 'fa-regular fa-user', 'match' => 'seller.account'],
            ] as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" class="relative flex h-full flex-1 flex-col items-center justify-center {{ $active ? 'text-[#ed7e0f]' : 'text-gray-500' }}">
                    @if($active)
                        <span class="absolute top-0 h-0.5 w-12 rounded-full bg-[#ed7e0f]"></span>
                    @endif
                    <i class="{{ $item['icon'] }} text-lg" aria-hidden="true"></i>
                    <span class="mt-1 text-[11px]">{{ $item['label'] }}</span>
                </a>
            @endforeach
        </div>
    </nav>
@endsection
