@extends('layouts.base')

@section('body_class', 'min-h-screen bg-[#F8F9FB] text-slate-900 antialiased')

@section('layout')
    @php
        $sellerShop = $shop ?? [];
        $sellerCoins = $coins ?? (int) ($sellerShop['coins'] ?? 0);
        $shopId = $sellerShop['shop_id'] ?? $sellerShop['id'] ?? null;
        $shopName = $sellerShop['shop_name'] ?? ($portalUser['userName'] ?? $portalUser['name'] ?? 'Ma boutique');
        $shopEmail = trim((string) ($sellerData['email'] ?? $portalUser['email'] ?? ''));
        $unreadCount = (int) ($unreadNotificationsCount ?? ($sellerData['notifications_is_count'] ?? 0));
        $clientDomain = config('akevas.domains.client');
        $clientScheme = request()->getScheme();
        $publicShopUrl = $shopId ? "{$clientScheme}://{$clientDomain}/shop/{$shopId}" : null;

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

        $isDash = request()->routeIs('seller.dashboard');
        $isProd = request()->routeIs('seller.products.*');
        $isOrd = request()->routeIs('seller.orders.*');
        $isEditor = request()->routeIs('seller.shop.*');
        $isRecharge = request()->routeIs('seller.recharge') || request()->routeIs('seller.coins.*');
        $isBoost = request()->routeIs('seller.pro*');
        $isReviews = request()->routeIs('seller.reviews');
        $isCat = request()->routeIs('seller.catalogue');
        $isDocs = request()->routeIs('seller.docs.*');
        $isNotif = request()->routeIs('seller.notifications*');
        $isAcc = request()->routeIs('seller.account');
        $isHelp = request()->routeIs('seller.help');

        $navLink = static fn (bool $active): string => $active
            ? 'flex items-center gap-3 rounded-xl bg-[#ed7e0f]/10 px-3 py-2.5 text-sm font-semibold text-[#ed7e0f] transition'
            : 'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 hover:text-slate-900';

        $iconClass = static fn (bool $active): string => $active
            ? 'h-[18px] w-[18px] shrink-0 text-[#ed7e0f]'
            : 'h-[18px] w-[18px] shrink-0 text-slate-400';
    @endphp

    <div
        class="min-h-screen overflow-x-clip bg-[#F8F9FB]"
        x-data="{ drawerOpen: false, searchOpen: false }"
        x-effect="document.body.classList.toggle('overflow-hidden', drawerOpen || searchOpen)"
        @keydown.escape.window="drawerOpen = false; searchOpen = false"
    >
        {{-- Overlay mobile/tablette --}}
        <div
            x-show="drawerOpen"
            x-cloak
            x-transition.opacity.duration.200ms
            @click="drawerOpen = false"
            class="fixed inset-0 z-40 bg-slate-900/40 backdrop-blur-[1px] lg:hidden"
        ></div>

        {{-- Sidebar unifiée (fixe desktop lg+, tiroir responsive sur mobile/tablette) --}}
        <aside
            class="fixed inset-y-0 left-0 z-50 flex h-[100dvh] w-[280px] max-w-[85vw] -translate-x-full flex-col border-r border-slate-200/80 bg-white transition-transform duration-200 ease-out lg:w-64 lg:translate-x-0"
            :class="drawerOpen ? '!translate-x-0 shadow-2xl' : '-translate-x-full lg:translate-x-0'"
        >
            {{-- En-tête marque --}}
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-slate-100 px-5">
                <a href="{{ route('seller.dashboard') }}" @click="drawerOpen = false" class="flex items-center" aria-label="Espace Vendeur Akevas">
                    <x-brand.logo size="sm" />
                </a>
                <button
                    type="button"
                    @click="drawerOpen = false"
                    class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 lg:hidden"
                    aria-label="Fermer le menu"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Action principale : Ajouter un produit --}}
            <div class="px-4 pt-4">
                @if ($isAccountValidated)
                    <a
                        href="{{ route('seller.products.create') }}"
                        @click="drawerOpen = false"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-[#ed7e0f] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#d97009]"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        <span>Nouveau produit</span>
                    </a>
                @else
                    <span
                        title="Compte en attente de validation"
                        aria-disabled="true"
                        class="flex w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm font-medium text-slate-400"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z"/></svg>
                        <span>Compte en attente</span>
                    </span>
                @endif
            </div>

            {{-- Navigation structurée par sections --}}
            <nav class="flex-1 space-y-5 overflow-y-auto px-3 py-5" aria-label="Navigation vendeur">
                {{-- Groupe 1 : Activité --}}
                <div>
                    <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Activité</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('seller.dashboard') }}" @click="drawerOpen = false" class="{{ $navLink($isDash) }}">
                            <svg class="{{ $iconClass($isDash) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                            <span>Tableau de bord</span>
                        </a>

                        <a href="{{ route('seller.products.index') }}" @click="drawerOpen = false" class="{{ $navLink($isProd) }}">
                            <svg class="{{ $iconClass($isProd) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                            <span>Produits</span>
                        </a>

                        <a href="{{ route('seller.orders.index') }}" @click="drawerOpen = false" class="{{ $navLink($isOrd) }}">
                            <svg class="{{ $iconClass($isOrd) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                            <span>Commandes</span>
                        </a>
                    </div>
                </div>

                {{-- Groupe 2 : Boutique --}}
                <div>
                    <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Boutique</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('seller.shop.editor') }}" @click="drawerOpen = false" class="{{ $navLink($isEditor) }}">
                            <svg class="{{ $iconClass($isEditor) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614"/></svg>
                            <span>Ma boutique</span>
                        </a>

                        <a href="{{ route('seller.recharge') }}" @click="drawerOpen = false" class="{{ $navLink($isRecharge) }} justify-between">
                            <span class="flex items-center gap-3">
                                <svg class="{{ $iconClass($isRecharge) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="M7 6h1v4"/><path d="m16.71 13.88.7.71-2.82 2.82"/></svg>
                                <span>Coins</span>
                            </span>
                            <span class="rounded-full bg-orange-50 px-2 py-0.5 text-[11px] font-semibold text-[#ed7e0f] tabular-nums">{{ $sellerCoins }}</span>
                        </a>

                        <a href="{{ route('seller.pro') }}" @click="drawerOpen = false" class="{{ $navLink($isBoost) }}">
                            <svg class="{{ $iconClass($isBoost) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3.75 13.5 10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75Z"/></svg>
                            <span>Booster</span>
                        </a>

                        <a href="{{ route('seller.reviews') }}" @click="drawerOpen = false" class="{{ $navLink($isReviews) }}">
                            <svg class="{{ $iconClass($isReviews) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z"/></svg>
                            <span>Avis clients</span>
                        </a>

                        <a href="{{ route('seller.catalogue') }}" @click="drawerOpen = false" class="{{ $navLink($isCat) }}">
                            <svg class="{{ $iconClass($isCat) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z"/></svg>
                            <span>Catalogue PDF</span>
                        </a>

                        @if($publicShopUrl)
                            <a href="{{ $publicShopUrl }}" target="_blank" rel="noopener" class="{{ $navLink(false) }} justify-between">
                                <span class="flex items-center gap-3">
                                    <svg class="{{ $iconClass(false) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 0 0 3 8.25v10.5A2.25 2.25 0 0 0 5.25 21h10.5A2.25 2.25 0 0 0 18 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/></svg>
                                    <span>Voir en ligne</span>
                                </span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Groupe 3 : Compte --}}
                <div>
                    <p class="mb-1.5 px-3 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Compte</p>
                    <div class="space-y-0.5">
                        <a href="{{ route('seller.docs.edit') }}" @click="drawerOpen = false" class="{{ $navLink($isDocs) }}">
                            <svg class="{{ $iconClass($isDocs) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 9h3.75M15 12h3.75M15 15h3.75M4.5 19.5h15a2.25 2.25 0 0 0 2.25-2.25V6.75A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25v10.5A2.25 2.25 0 0 0 4.5 19.5Zm6-10.125a1.875 1.875 0 1 1-3.75 0 1.875 1.875 0 0 1 3.75 0Zm1.294 6.336a6.721 6.721 0 0 1-3.17.789 6.721 6.721 0 0 1-3.168-.789 3.376 3.376 0 0 1 6.338 0Z"/></svg>
                            <span>Documents KYC</span>
                        </a>

                        <a href="{{ route('seller.account') }}" @click="drawerOpen = false" class="{{ $navLink($isAcc) }}">
                            <svg class="{{ $iconClass($isAcc) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                            <span>Mon compte</span>
                        </a>

                        <a href="{{ route('seller.help') }}" @click="drawerOpen = false" class="{{ $navLink($isHelp) }}">
                            <svg class="{{ $iconClass($isHelp) }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z"/></svg>
                            <span>Aide</span>
                        </a>
                    </div>
                </div>
            </nav>

            {{-- Pied de sidebar : déconnexion --}}
            <div class="shrink-0 border-t border-slate-100 p-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))]">
                <form method="POST" action="{{ route('seller.logout') }}">
                    @csrf
                    <button
                        type="submit"
                        class="flex w-full cursor-pointer items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-red-50 hover:text-red-600"
                    >
                        <svg class="h-[18px] w-[18px] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15m3 0 3-3m0 0-3-3m3 3H9"/></svg>
                        <span>Déconnexion</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Colonne principale --}}
        <div class="flex min-h-screen flex-col lg:pl-64">
            {{-- Header Sticky épuré --}}
            <header class="sticky top-0 z-30 border-b border-slate-200/70 bg-white/95 backdrop-blur-md">
                <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                    {{-- Gauche : Menu mobile + recherche desktop --}}
                    <div class="flex flex-1 items-center gap-3">
                        <button
                            type="button"
                            @click="drawerOpen = true"
                            class="-ml-1.5 flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-slate-600 transition hover:bg-slate-100 hover:text-slate-900 lg:hidden"
                            aria-label="Ouvrir le menu"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                        </button>

                        <a href="{{ route('seller.dashboard') }}" class="flex shrink-0 items-center gap-2 lg:hidden" aria-label="Espace Vendeur">
                            <img src="{{ asset('images/favicon.png') }}" alt="Akevas" class="h-8 w-8 object-contain sm:hidden">
                            <span class="hidden sm:inline-flex"><x-brand.logo size="sm" /></span>
                        </a>

                        <form method="GET" action="{{ route('seller.products.index') }}" class="relative hidden w-full max-w-sm sm:block">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                            <input
                                type="search"
                                name="q"
                                value="{{ request()->query('q', '') }}"
                                placeholder="Rechercher un produit..."
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-10 pr-4 text-sm text-slate-800 placeholder:text-slate-400 focus:border-[#ed7e0f] focus:bg-white focus:outline-none"
                            >
                        </form>
                    </div>

                    {{-- Droite : Recherche mobile, Notifications, Coins, Profil --}}
                    <div class="flex items-center gap-2 sm:gap-3">
                        <button
                            type="button"
                            @click="searchOpen = true"
                            class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-800 sm:hidden"
                            aria-label="Rechercher"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/></svg>
                        </button>

                        <a
                            href="{{ route('seller.notifications') }}"
                            class="relative flex h-9 w-9 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-800"
                            title="Notifications"
                            aria-label="Notifications"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0"/></svg>
                            @if($unreadCount > 0)
                                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-[#ed7e0f]"></span>
                            @endif
                        </a>

                        <a
                            href="{{ route('seller.recharge') }}"
                            class="inline-flex items-center gap-1.5 rounded-full border border-[#ed7e0f]/20 bg-orange-50/80 px-3 py-1.5 text-xs font-semibold text-[#ed7e0f] transition hover:bg-orange-100/70 sm:text-sm"
                        >
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><circle cx="8" cy="8" r="6"/><path d="M18.09 10.37A6 6 0 1 1 10.34 18"/><path d="M7 6h1v4"/><path d="m16.71 13.88.7.71-2.82 2.82"/></svg>
                            <span class="tabular-nums">{{ $sellerCoins }}</span>
                        </a>

                        {{-- Avatar + Dropdown --}}
                        <div class="relative" x-data="{ menuOpen: false }" @click.outside="menuOpen = false">
                            <button
                                type="button"
                                @click="menuOpen = !menuOpen"
                                class="flex cursor-pointer items-center gap-2 rounded-full py-1 pl-1 pr-2 transition hover:bg-slate-100"
                                aria-label="Menu compte vendeur"
                            >
                                <x-user.avatar :user="$avatarUser" size="sm" bg="bg-[#ed7e0f]" />
                                <span class="hidden max-w-[130px] truncate text-sm font-medium text-slate-800 sm:block">
                                    {{ $shopName }}
                                </span>
                            </button>

                            <div
                                x-show="menuOpen"
                                x-cloak
                                class="absolute right-0 z-50 mt-2 w-56 rounded-xl border border-slate-200 bg-white py-2 shadow-xl"
                            >
                                <div class="border-b border-slate-100 px-4 py-2.5">
                                    <p class="truncate text-sm font-semibold text-slate-900">{{ $shopName }}</p>
                                    @if($shopEmail !== '')
                                        <p class="truncate text-xs text-slate-500">{{ $shopEmail }}</p>
                                    @endif
                                </div>

                                <div class="space-y-0.5 px-2 py-1.5 text-sm text-slate-700">
                                    @if($publicShopUrl)
                                        <a href="{{ $publicShopUrl }}" target="_blank" rel="noopener" class="block rounded-lg px-2.5 py-2 hover:bg-slate-50">Voir ma boutique</a>
                                    @endif
                                    <a href="{{ route('seller.shop.editor') }}" class="block rounded-lg px-2.5 py-2 hover:bg-slate-50">Éditer la boutique</a>
                                    <a href="{{ route('seller.account') }}" class="block rounded-lg px-2.5 py-2 hover:bg-slate-50">Mon compte</a>
                                </div>

                                <form method="POST" action="{{ route('seller.logout') }}" class="border-t border-slate-100 px-2 pt-1.5">
                                    @csrf
                                    <button type="submit" class="w-full cursor-pointer rounded-lg px-2.5 py-2 text-left text-sm font-medium text-red-600 hover:bg-red-50">
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Overlay recherche mobile --}}
            <div x-show="searchOpen" x-cloak class="fixed inset-0 z-50 bg-white sm:hidden">
                <div class="flex items-center gap-2 border-b border-slate-100 px-4 py-3">
                    <button type="button" @click="searchOpen = false" class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full text-slate-500 hover:bg-slate-100" aria-label="Fermer">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
                    </button>
                    <form method="GET" action="{{ route('seller.products.index') }}" class="relative flex-1">
                        <input
                            type="search"
                            name="q"
                            placeholder="Rechercher un produit..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 py-2 pl-4 pr-4 text-sm focus:border-[#ed7e0f] focus:bg-white focus:outline-none"
                        >
                    </form>
                </div>
            </div>

            {{-- Contenu principal --}}
            <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-6 pb-24 sm:px-6 lg:px-8 lg:pb-10">
                @if (session('success'))
                    <div class="mb-6 flex items-center justify-between rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700" x-data="{ show: true }" x-show="show">
                        <span>{{ session('success') }}</span>
                        <button type="button" @click="show = false" class="cursor-pointer text-green-600 hover:text-green-800" aria-label="Fermer">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/></svg>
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
        </div>

        {{-- Barre mobile fixe en bas (icônes fines en contour) --}}
        <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-slate-200/80 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgba(15,23,42,0.05)] backdrop-blur-md lg:hidden" aria-label="Navigation mobile">
            <div class="grid h-[68px] grid-cols-5">
                <a href="{{ route('seller.dashboard') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isDash ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isDash)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isDash ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isDash ? 'font-semibold' : 'font-medium' }}">Accueil</span>
                </a>

                <a href="{{ route('seller.shop.editor') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isEditor ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isEditor)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isEditor ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isEditor ? 'font-semibold' : 'font-medium' }}">Boutique</span>
                </a>

                <a href="{{ route('seller.products.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isProd ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isProd)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isProd ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isProd ? 'font-semibold' : 'font-medium' }}">Produits</span>
                </a>

                <a href="{{ route('seller.orders.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isOrd ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                    @if($isOrd)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isOrd ? 'bg-[#ed7e0f]/10' : '' }}">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                    </span>
                    <span class="text-[10px] {{ $isOrd ? 'font-semibold' : 'font-medium' }}">Commandes</span>
                </a>

                <button
                    type="button"
                    @click="drawerOpen = true"
                    class="relative flex cursor-pointer flex-col items-center justify-center gap-0.5 transition"
                    :class="drawerOpen ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600'"
                >
                    <span class="flex items-center justify-center rounded-full px-3 py-1 transition" :class="drawerOpen ? 'bg-[#ed7e0f]/10' : ''">
                        <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z"/></svg>
                    </span>
                    <span class="text-[10px] font-medium">Menu</span>
                </button>
            </div>
        </nav>
    </div>
@endsection
