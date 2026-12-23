@extends('layouts.base')

@section('body_class', 'min-h-screen bg-white text-slate-900 antialiased')

@section('layout')
    @php
        $clientBaseUrl = request()->getScheme() . '://' . config('akevas.domains.client');
        $isSellerAuth = !empty($portalAuthenticated) && !empty($portalUser);
        $sellerName = trim((string) ($portalUser['shop']['shop_name'] ?? $portalUser['firstName'] ?? $portalUser['userName'] ?? $portalUser['name'] ?? 'Vendeur'));
        $sellerEmail = trim((string) ($portalUser['email'] ?? ''));
    @endphp

    {{-- Header épuré sur fond blanc (fidèle à la maquette) --}}
    <header
        x-data="{
            mobileOpen: false,
            scrolled: false,
            init() {
                const onScroll = () => { this.scrolled = window.scrollY > 12; };
                onScroll();
                window.addEventListener('scroll', onScroll, { passive: true });
            }
        }"
        class="sticky top-0 z-40 w-full bg-white/95 backdrop-blur-md transition-all duration-200"
        :class="scrolled ? 'border-b border-slate-100 shadow-xs' : 'border-b border-transparent'"
    >
        {{-- Mobile (< md) --}}
        <div class="relative flex h-16 items-center justify-between px-4 md:hidden">
            <button
                type="button"
                @click="mobileOpen = true"
                class="-ml-2 cursor-pointer rounded-full p-2 text-slate-800 transition hover:bg-slate-100"
                aria-label="Ouvrir le menu"
            >
                <i class="fa-solid fa-bars text-lg" aria-hidden="true"></i>
            </button>

            <a href="{{ route('seller.home') }}" class="absolute left-1/2 flex -translate-x-1/2 items-center" aria-label="Akevas Vendeur">
                <x-brand.logo size="sm" />
            </a>

            <a
                href="{{ $isSellerAuth ? route('seller.dashboard') : route('seller.login') }}"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-slate-100 text-slate-700 transition hover:bg-slate-200"
                aria-label="{{ $isSellerAuth ? 'Mon espace vendeur' : 'Se connecter' }}"
            >
                @if($isSellerAuth)
                    <x-user.avatar :user="$portalUser" size="sm" bg="bg-[#ed7e0f]" />
                @else
                    <i class="fa-regular fa-user text-sm" aria-hidden="true"></i>
                @endif
            </a>
        </div>

        {{-- Desktop (>= md) --}}
        <div class="mx-auto hidden h-[68px] w-full max-w-7xl items-center justify-between gap-4 px-6 sm:px-8 md:flex lg:px-12">
            {{-- Logo Akevas sans fond --}}
            <a href="{{ route('seller.home') }}" class="shrink-0" aria-label="Akevas Vendeur">
                <x-brand.logo size="md" />
            </a>

            {{-- Navigation centrée avec pilule douce sur l'élément actif --}}
            <nav class="flex flex-1 justify-center" aria-label="Navigation vendeur">
                <ul class="flex items-center gap-1 lg:gap-2">
                    <li>
                        <a
                            href="{{ route('seller.home') }}"
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-[13px] font-medium transition-colors {{ request()->routeIs('seller.home') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            Accueil
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('seller.guide') }}"
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-[13px] font-medium transition-colors {{ request()->routeIs('seller.guide') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            Guide du vendeur
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('seller.register.personal') }}"
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-[13px] font-medium transition-colors {{ request()->routeIs('seller.register*') ? 'bg-slate-100 text-slate-900' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}"
                        >
                            Devenir vendeur
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ route('seller.dashboard') }}"
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-[13px] font-medium text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900"
                        >
                            Espace Vendeur
                        </a>
                    </li>
                    <li>
                        <a
                            href="{{ $clientBaseUrl }}/shops"
                            target="_blank"
                            rel="noopener"
                            class="inline-flex items-center rounded-full px-4 py-1.5 text-[13px] font-medium text-slate-600 transition-colors hover:bg-slate-50 hover:text-slate-900"
                        >
                            Marketplace
                        </a>
                    </li>
                </ul>
            </nav>

            {{-- Actions droite : Icône compte ronde + Pilule orange --}}
            <div class="flex shrink-0 items-center gap-2.5">
                <div class="relative" x-data="{ open: false, timer: null }" @mouseenter="clearTimeout(timer); open = true" @mouseleave="timer = setTimeout(() => open = false, 150)" @click.outside="open = false">
                    <button
                        type="button"
                        @click="open = !open"
                        class="flex h-9 w-9 cursor-pointer items-center justify-center rounded-full bg-slate-100 text-slate-700 transition-colors hover:bg-slate-200"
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
                    class="inline-flex items-center gap-2 rounded-full bg-[#ed7e0f] px-5 py-2.5 text-xs font-semibold text-white transition hover:bg-[#d97009] sm:text-sm"
                >
                    <span>Devenir vendeur pro</span>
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

    {{-- Barre mobile fixe en bas (icônes fines en contour) --}}
    <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200/80 bg-white/95 pb-[env(safe-area-inset-bottom)] shadow-[0_-4px_20px_rgba(15,23,42,0.05)] backdrop-blur-md md:hidden" aria-label="Navigation mobile vendeur">
        @php
            $isHomeP = request()->routeIs('seller.home');
            $isGuideP = request()->routeIs('seller.guide');
            $isProdP = request()->routeIs('seller.products.*');
            $isOrdP = request()->routeIs('seller.orders.*');
            $isAccP = request()->routeIs('seller.account');
        @endphp
        <div class="grid h-[68px] grid-cols-5">
            <a href="{{ route('seller.home') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isHomeP ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                @if($isHomeP)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isHomeP ? 'bg-[#ed7e0f]/10' : '' }}">
                    <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/></svg>
                </span>
                <span class="text-[10px] {{ $isHomeP ? 'font-semibold' : 'font-medium' }}">Accueil</span>
            </a>

            <a href="{{ route('seller.guide') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isGuideP ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                @if($isGuideP)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isGuideP ? 'bg-[#ed7e0f]/10' : '' }}">
                    <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 0 0 6 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 0 1 6 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 0 1 6-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0 0 18 18a8.967 8.967 0 0 0-6 2.292m0-14.25v14.25"/></svg>
                </span>
                <span class="text-[10px] {{ $isGuideP ? 'font-semibold' : 'font-medium' }}">Guide</span>
            </a>

            <a href="{{ route('seller.products.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isProdP ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                @if($isProdP)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isProdP ? 'bg-[#ed7e0f]/10' : '' }}">
                    <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007Z"/></svg>
                </span>
                <span class="text-[10px] {{ $isProdP ? 'font-semibold' : 'font-medium' }}">Produits</span>
            </a>

            <a href="{{ route('seller.orders.index') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isOrdP ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                @if($isOrdP)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isOrdP ? 'bg-[#ed7e0f]/10' : '' }}">
                    <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z"/></svg>
                </span>
                <span class="text-[10px] {{ $isOrdP ? 'font-semibold' : 'font-medium' }}">Commandes</span>
            </a>

            <a href="{{ $isSellerAuth ? route('seller.account') : route('seller.login') }}" class="relative flex flex-col items-center justify-center gap-0.5 transition {{ $isAccP ? 'text-[#ed7e0f]' : 'text-slate-400 hover:text-slate-600' }}">
                @if($isAccP)<span class="absolute top-0 h-[2.5px] w-8 rounded-b-full bg-[#ed7e0f]"></span>@endif
                <span class="flex items-center justify-center rounded-full px-3 py-1 transition {{ $isAccP ? 'bg-[#ed7e0f]/10' : '' }}">
                    <svg class="h-[20px] w-[20px]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z"/></svg>
                </span>
                <span class="text-[10px] {{ $isAccP ? 'font-semibold' : 'font-medium' }}">Compte</span>
            </a>
        </div>
    </nav>
@endsection
