@extends('layouts.base')

@section('body_class', 'min-h-screen bg-gray-50 text-slate-900 antialiased')

@section('layout')
    @php
        $sellerShop = $shop ?? [];
        $sellerCoins = $coins ?? (int) ($sellerShop['coins'] ?? 0);
        $shopId = $sellerShop['shop_id'] ?? $sellerShop['id'] ?? null;
        $shopName = $sellerShop['shop_name'] ?? ($portalUser['userName'] ?? $portalUser['name'] ?? 'Ma boutique');
        $shopEmail = trim((string) ($sellerData['email'] ?? $portalUser['email'] ?? ''));
        $unreadCount = (int) ($unreadNotificationsCount ?? ($sellerData['notifications_is_count'] ?? 0));
        $clientDomain = config('akevas.domains.client');

        $avatarUser = [
            'userName' => $sellerData['firstName'] ?? $shopName,
            'profile' => $sellerShop['shop_profile'] ?? null,
        ];

        $isAccountValidated = isset($isSellerValidated)
            ? (bool) $isSellerValidated
            : (
                ((!empty($sellerData) && (int) ($sellerData['isSeller'] ?? 0) === 1)
                    || (empty($sellerData) && (int) ($isSeller ?? ($portalUser['isSeller'] ?? 0)) === 1))
                && (!array_key_exists('state', $sellerShop) || (string) $sellerShop['state'] === '1')
            );
    @endphp

    <div class="min-h-screen bg-gray-50" x-data="{ drawerOpen: false, searchOpen: false }">
        {{-- SidebarLeft compact desktop (icônes fines non foncées) --}}
        <aside class="fixed left-0 top-0 z-50 hidden h-screen w-[84px] flex-col items-center rounded-br-3xl rounded-tr-3xl border-r border-slate-200/70 bg-white/95 py-4 shadow-lg backdrop-blur-md md:flex">
            @if ($isAccountValidated)
                <a href="{{ route('seller.products.create') }}" title="Créer un produit" class="mb-8 mt-2 flex h-10 w-10 items-center justify-center rounded-2xl bg-[#6e0a13] text-white shadow-md transition-transform hover:scale-105">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span class="sr-only">Créer</span>
                </a>
            @else
                <span title="Compte en attente de validation" aria-disabled="true" class="mb-8 mt-2 flex h-10 w-10 cursor-not-allowed items-center justify-center rounded-2xl bg-slate-200 text-slate-400">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                    <span class="sr-only">Création désactivée</span>
                </span>
            @endif

            <nav class="flex w-full flex-1 flex-col items-center gap-1.5 px-1.5" aria-label="Navigation vendeur">
                @php
                    $isDash = request()->routeIs('seller.dashboard');
                    $isProd = request()->routeIs('seller.products.*');
                    $isOrd = request()->routeIs('seller.orders.*');
                    $isAcc = request()->routeIs('seller.account');
                @endphp

                <a href="{{ route('seller.dashboard') }}" class="group relative flex w-full flex-col items-center rounded-xl py-2.5 transition {{ $isDash ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-slate-400 hover:bg-orange-50/70 hover:text-[#ed7e0f]' }}">
                    <svg class="mb-1 h-[22px] w-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
                    <span class="text-center text-[10px] font-medium leading-tight tracking-wide">Tableau de bord</span>
                    @if($isDash)<span class="absolute -left-1.5 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-[#ed7e0f]"></span>@endif
                </a>

                @if($shopId)
                    <a href="http://{{ $clientDomain }}/shop/{{ $shopId }}" target="_blank" rel="noopener" class="group relative flex w-full flex-col items-center rounded-xl py-2.5 text-slate-400 transition hover:bg-orange-50/70 hover:text-[#ed7e0f]">
                        <svg class="mb-1 h-[22px] w-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614"/></svg>
                        <span class="text-center text-[10px] font-medium leading-tight tracking-wide">Ma Boutique</span>
                    </a>
                @endif

                <a href="{{ route('seller.products.index') }}" class="group relative flex w-full flex-col items-center rounded-xl py-2.5 transition {{ $isProd ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-slate-400 hover:bg-orange-50/70 hover:text-[#ed7e0f]' }}">
                    <svg class="mb-1 h-[22px] w-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                    <span class="text-[10px] font-medium tracking-wide">Produits</span>
                    @if($isProd)<span class="absolute -left-1.5 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-[#ed7e0f]"></span>@endif
                </a>

                <a href="{{ route('seller.orders.index') }}" class="group relative flex w-full flex-col items-center rounded-xl py-2.5 transition {{ $isOrd ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-slate-400 hover:bg-orange-50/70 hover:text-[#ed7e0f]' }}">
                    <svg class="mb-1 h-[22px] w-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                    <span class="text-[10px] font-medium tracking-wide">Commandes</span>
                    @if($isOrd)<span class="absolute -left-1.5 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-[#ed7e0f]"></span>@endif
                </a>

                <a href="{{ route('seller.account') }}" class="group relative flex w-full flex-col items-center rounded-xl py-2.5 transition {{ $isAcc ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-slate-400 hover:bg-orange-50/70 hover:text-[#ed7e0f]' }}">
                    <svg class="mb-1 h-[22px] w-[22px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                    <span class="text-[10px] font-medium tracking-wide">Profil</span>
                    @if($isAcc)<span class="absolute -left-1.5 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r-full bg-[#ed7e0f]"></span>@endif
                </a>
            </nav>

            <div class="mb-2 flex flex-col items-center gap-4">
                <a href="{{ route('seller.account') }}" class="flex h-8 w-8 items-center justify-center rounded-full border border-slate-200 bg-slate-50 text-slate-400 transition hover:border-[#ed7e0f] hover:text-[#ed7e0f]" aria-label="Profil">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </a>
            </div>
        </aside>

        {{-- Drawer Mobile --}}
        <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-50 md:hidden">
            <div @click="drawerOpen = false" class="absolute inset-0 bg-black/50"></div>
            <div class="relative flex h-full w-72 max-w-[85vw] flex-col bg-white shadow-xl">
                <div class="flex h-16 items-center justify-between border-b border-gray-100 px-4">
                    <div class="flex items-center gap-2">
                        <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-9 w-9 object-contain">
                        <span class="font-semibold text-[#ed7e0f]">Espace Vendeur</span>
                    </div>
                    <button type="button" @click="drawerOpen = false" class="rounded-lg p-2 text-gray-500 hover:bg-gray-100" aria-label="Fermer">
                        <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto p-3 text-sm">
                    <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.dashboard') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-solid fa-house w-4 text-center"></i> Tableau de bord</a>
                    <a href="{{ route('seller.products.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.products.index') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-solid fa-bag-shopping w-4 text-center"></i> Mes produits</a>
                    @if ($isAccountValidated)
                        <a href="{{ route('seller.products.create') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-gray-700 hover:bg-gray-50"><i class="fa-solid fa-plus w-4 text-center"></i> Ajouter un produit</a>
                    @endif
                    <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.orders.*') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-solid fa-cart-shopping w-4 text-center"></i> Commandes</a>
                    <a href="{{ route('seller.recharge') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.recharge') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-solid fa-coins w-4 text-center"></i> Recharger des coins</a>
                    <a href="{{ route('seller.pro') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.pro') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-solid fa-bolt w-4 text-center"></i> Booster ma boutique</a>
                    <a href="{{ route('seller.shop.editor') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.shop.editor') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-solid fa-pen-to-square w-4 text-center"></i> Modifier la boutique</a>
                    <a href="{{ route('seller.docs.edit') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.docs.*') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-regular fa-id-card w-4 text-center"></i> Documents KYC</a>
                    <a href="{{ route('seller.reviews') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.reviews') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-regular fa-star w-4 text-center"></i> Avis clients</a>
                    <a href="{{ route('seller.notifications') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.notifications*') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-regular fa-bell w-4 text-center"></i> Notifications</a>
                    <a href="{{ route('seller.catalogue') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.catalogue') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-regular fa-file-pdf w-4 text-center"></i> Catalogue PDF</a>
                    <a href="{{ route('seller.account') }}" class="flex items-center gap-3 rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.account') ? 'bg-orange-50 font-semibold text-[#ed7e0f]' : 'text-gray-700 hover:bg-gray-50' }}"><i class="fa-regular fa-user w-4 text-center"></i> Mon compte</a>
                </nav>

                <div class="border-t border-gray-100 p-3">
                    <form method="POST" action="{{ route('seller.logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-gray-200 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                            <i class="fa-solid fa-right-from-bracket mr-2"></i>Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Header Sticky (fidèle à dashboard/seller/layouts/header.tsx) --}}
        <header class="sticky top-0 z-40 border-b border-gray-100 bg-white/95 shadow-xs backdrop-blur-sm md:pl-[84px]">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-2 px-3 sm:gap-4 sm:px-6">
                {{-- Left: Logo & mobile menu --}}
                <div class="flex items-center gap-2 sm:gap-3">
                    <button
                        type="button"
                        @click="drawerOpen = true"
                        class="-ml-1 rounded-lg p-2 text-gray-600 transition hover:bg-gray-100 hover:text-gray-900 md:hidden"
                        aria-label="Ouvrir le menu"
                    >
                        <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
                    </button>

                    <a href="{{ route('seller.dashboard') }}" class="group flex items-center gap-2">
                        <img src="{{ asset('images/favicon.png') }}" alt="Espace Vendeur" class="h-10 w-10 object-contain sm:h-11 sm:w-11">
                        <span class="hidden bg-gradient-to-r from-[#ed7e0f] to-[#f19b45] bg-clip-text text-lg font-semibold text-transparent sm:inline sm:text-xl">
                            Espace Vendeur
                        </span>
                    </a>
                </div>

                {{-- Center: Search bar desktop --}}
                <div class="hidden flex-1 justify-center px-4 sm:flex">
                    <form method="GET" action="{{ route('seller.products.index') }}" class="relative w-full max-w-md">
                        <input
                            type="search"
                            name="q"
                            value="{{ request()->query('q', '') }}"
                            placeholder="Rechercher..."
                            class="w-full rounded-lg border border-gray-200 bg-gray-50 py-2 pl-10 pr-4 text-sm focus:border-transparent focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                        >
                        <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400" aria-hidden="true"></i>
                    </form>
                </div>

                {{-- Right: Actions --}}
                <div class="flex items-center gap-2 sm:gap-3">
                    <button
                        type="button"
                        @click="searchOpen = true"
                        class="rounded-full p-2 text-gray-500 transition hover:text-[#ed7e0f] sm:hidden"
                        aria-label="Rechercher"
                    >
                        <i class="fa-solid fa-magnifying-glass text-base" aria-hidden="true"></i>
                    </button>

                    {{-- Notifications --}}
                    <a
                        href="{{ route('seller.notifications') }}"
                        class="relative rounded-full bg-gray-50 p-2 text-gray-500 transition hover:bg-gray-100 hover:text-gray-700"
                        title="Notifications"
                        aria-label="Notifications"
                    >
                        <i class="fa-regular fa-bell text-lg" aria-hidden="true"></i>
                        @if($unreadCount > 0)
                            <span class="absolute right-1.5 top-1.5 h-2 w-2 rounded-full bg-[#ed7e0f]"></span>
                        @endif
                    </a>

                    {{-- Coins pill --}}
                    <a
                        href="{{ route('seller.recharge') }}"
                        class="inline-flex items-center gap-1.5 rounded-full border border-[#ed7e0f]/20 bg-[#fff7f0] px-2.5 py-1 text-xs font-semibold text-[#ed7e0f] transition hover:bg-orange-100/70 sm:px-3 sm:text-sm"
                    >
                        <i class="fa-solid fa-coins text-xs" aria-hidden="true"></i>
                        <span>{{ $sellerCoins }}</span>
                    </a>

                    {{-- Avatar + Shop name + Dropdown --}}
                    <div class="relative" x-data="{ menuOpen: false }" @click.outside="menuOpen = false">
                        <button
                            type="button"
                            @click="menuOpen = !menuOpen"
                            class="group flex cursor-pointer items-center gap-2"
                            aria-label="Menu compte vendeur"
                        >
                            <x-user.avatar :user="$avatarUser" size="sm" bg="bg-gradient-to-br from-[#ed7e0f] to-[#f19b45]" class="border-2 border-gray-200 transition group-hover:border-[#ed7e0f]" />
                            <span class="hidden max-w-[130px] truncate text-sm font-medium text-gray-900 transition group-hover:text-[#ed7e0f] sm:block">
                                {{ $shopName }}
                            </span>
                        </button>

                        <div
                            x-show="menuOpen"
                            x-cloak
                            class="absolute right-0 z-50 mt-2 w-60 rounded-xl border border-gray-200 bg-white py-2 shadow-xl"
                        >
                            <div class="border-b border-gray-100 px-4 py-2.5">
                                <p class="truncate text-sm font-semibold text-gray-900">{{ $shopName }}</p>
                                @if($shopEmail !== '')
                                    <p class="truncate text-xs text-gray-500">{{ $shopEmail }}</p>
                                @endif
                            </div>

                            <div class="space-y-0.5 px-2 py-1.5 text-sm text-gray-700">
                                @if($shopId)
                                    <a href="http://{{ $clientDomain }}/shop/{{ $shopId }}" target="_blank" rel="noopener" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 hover:bg-gray-50">
                                        <i class="fa-solid fa-store w-4 text-center text-gray-400"></i> Voir ma boutique
                                    </a>
                                @endif
                                <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 hover:bg-gray-50">
                                    <i class="fa-solid fa-gauge-high w-4 text-center text-gray-400"></i> Tableau de bord
                                </a>
                                <a href="{{ route('seller.shop.editor') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 hover:bg-gray-50">
                                    <i class="fa-solid fa-pen-to-square w-4 text-center text-gray-400"></i> Éditer la boutique
                                </a>
                                <a href="{{ route('seller.docs.edit') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 hover:bg-gray-50">
                                    <i class="fa-regular fa-id-card w-4 text-center text-gray-400"></i> Documents KYC
                                </a>
                                <a href="{{ route('seller.reviews') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 hover:bg-gray-50">
                                    <i class="fa-regular fa-star w-4 text-center text-gray-400"></i> Avis clients
                                </a>
                                <a href="{{ route('seller.catalogue') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 hover:bg-gray-50">
                                    <i class="fa-regular fa-file-pdf w-4 text-center text-gray-400"></i> Catalogue PDF
                                </a>
                                <a href="{{ route('seller.account') }}" class="flex items-center gap-2.5 rounded-lg px-2.5 py-2 hover:bg-gray-50">
                                    <i class="fa-regular fa-user w-4 text-center text-gray-400"></i> Mon compte
                                </a>
                            </div>

                            <form method="POST" action="{{ route('seller.logout') }}" class="border-t border-gray-100 px-2 pt-1.5">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2.5 rounded-lg px-2.5 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                    <i class="fa-solid fa-right-from-bracket w-4 text-center"></i> Déconnexion
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Mobile search overlay --}}
        <div x-show="searchOpen" x-cloak class="fixed inset-0 z-50 bg-white/95 md:hidden">
            <div class="flex items-center gap-2 border-b border-gray-100 px-4 py-3">
                <button type="button" @click="searchOpen = false" class="rounded-full p-2 text-gray-500 hover:text-[#ed7e0f]" aria-label="Fermer">
                    <i class="fa-solid fa-xmark text-lg" aria-hidden="true"></i>
                </button>
                <form method="GET" action="{{ route('seller.products.index') }}" class="relative flex-1">
                    <input
                        type="search"
                        name="q"
                        placeholder="Rechercher un produit..."
                        class="w-full rounded-lg border border-gray-200 bg-gray-50 py-2 pl-10 pr-4 text-sm focus:outline-none focus:ring-2 focus:ring-[#ed7e0f]"
                    >
                    <i class="fa-solid fa-magnifying-glass pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-xs text-gray-400" aria-hidden="true"></i>
                </form>
            </div>
        </div>

        {{-- Main content --}}
        <main class="mx-auto max-w-7xl px-4 py-8 pb-24 md:pl-[108px] md:pr-6 md:pb-10">
            @if (session('success'))
                <div class="mb-6 flex items-center justify-between rounded-lg border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700" x-data="{ show: true }" x-show="show">
                    <span class="flex items-center gap-2">
                        <i class="fa-regular fa-circle-check text-base" aria-hidden="true"></i>
                        {{ session('success') }}
                    </span>
                    <button type="button" @click="show = false" class="text-green-600 hover:text-green-800">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 space-y-1 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>

        {{-- Mobile 5-tab bottom navigation (icônes fines en contour) --}}
        <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/80 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgba(15,23,42,0.05)] backdrop-blur-md md:hidden" aria-label="Navigation mobile">
            @php
                $isHomeM = request()->routeIs('seller.dashboard');
                $isShopM = request()->routeIs('seller.shop.*');
                $isProdM = request()->routeIs('seller.products.*');
                $isOrdM = request()->routeIs('seller.orders.*');
                $isAccM = request()->routeIs('seller.account');
            @endphp
            <div class="grid h-[68px] grid-cols-5">
                <a href="{{ route('seller.dashboard') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isHomeM ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isHomeM)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isHomeM ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isHomeM ? 'font-semibold' : 'font-medium' }}">Accueil</span>
                </a>

                <a href="{{ route('seller.shop.editor') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isShopM ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isShopM)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isShopM ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isShopM ? 'font-semibold' : 'font-medium' }}">Boutique</span>
                </a>

                <a href="{{ route('seller.products.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isProdM ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isProdM)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isProdM ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isProdM ? 'font-semibold' : 'font-medium' }}">Produits</span>
                </a>

                <a href="{{ route('seller.orders.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isOrdM ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isOrdM)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isOrdM ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isOrdM ? 'font-semibold' : 'font-medium' }}">Commandes</span>
                </a>

                <a href="{{ route('seller.account') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isAccM ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isAccM)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isAccM ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isAccM ? 'font-semibold' : 'font-medium' }}">Profil</span>
                </a>
            </div>
        </nav>
    </div>
@endsection
