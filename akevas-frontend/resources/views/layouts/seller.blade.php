@extends('layouts.base')

@section('body_class', 'min-h-screen bg-[#F8F9FC] text-slate-900 antialiased')

@section('layout')
    @php
        $sellerShop = $shop ?? [];
        $sellerCoins = $coins ?? (int) ($sellerShop['coins'] ?? 0);
        $shopId = $sellerShop['shop_id'] ?? $sellerShop['id'] ?? null;
        $shopName = $sellerShop['shop_name'] ?? ($portalUser['userName'] ?? $portalUser['name'] ?? 'Ma boutique');
        $shopLogo = $sellerShop['shop_profile'] ?? null;
        $clientDomain = config('akevas.domains.client');

        $navItems = [
            ['route' => 'seller.dashboard', 'label' => 'Accueil', 'match' => 'seller.dashboard', 'icon' => 'home'],
            ['route' => 'seller.products.index', 'label' => 'Produits', 'match' => 'seller.products.*', 'icon' => 'bag'],
            ['route' => 'seller.orders.index', 'label' => 'Commandes', 'match' => 'seller.orders.*', 'icon' => 'cart'],
            ['route' => 'seller.pro', 'label' => 'Boost', 'match' => 'seller.pro*', 'icon' => 'zap'],
            ['route' => 'seller.account', 'label' => 'Compte', 'match' => 'seller.account', 'icon' => 'user'],
        ];
    @endphp

    <div class="min-h-screen flex bg-[#F8F9FC]" x-data="{ drawerOpen: false }">
        {{-- Desktop compact sidebar (fidèle à SidebarLeft.tsx) --}}
        <aside class="hidden md:flex fixed top-0 left-0 h-screen w-[88px] flex-col items-center py-4 bg-white rounded-tr-3xl rounded-br-3xl shadow-md border-r border-[#ed7e0f]/10 z-40">
            <a href="{{ route('seller.products.create') }}" title="Nouveau produit" class="mb-7 mt-1 flex items-center justify-center w-11 h-11 rounded-2xl bg-[#6e0a13] text-white shadow-md hover:scale-105 transition-transform">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                <span class="sr-only">Créer un produit</span>
            </a>

            <nav class="flex flex-col gap-1.5 flex-1 w-full px-1.5 items-center">
                <a href="{{ route('seller.dashboard') }}" class="relative group flex flex-col items-center w-full py-2.5 rounded-xl transition {{ request()->routeIs('seller.dashboard') ? 'bg-[#6e0a13]/10 text-[#ed7e0f] font-semibold' : 'text-slate-500 hover:bg-[#6e0a13]/5 hover:text-[#6e0a13]' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                    <span class="text-[10px] leading-tight">Accueil</span>
                    @if (request()->routeIs('seller.dashboard'))
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-[#ed7e0f] rounded-r-full"></span>
                    @endif
                </a>

                @if ($shopId)
                    <a href="http://{{ $clientDomain }}/shop/{{ $shopId }}" target="_blank" rel="noopener" class="group flex flex-col items-center w-full py-2.5 rounded-xl transition text-slate-500 hover:bg-[#6e0a13]/5 hover:text-[#6e0a13]">
                        <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 9l1-5h16l1 5M4 9v10a1 1 0 001 1h14a1 1 0 001-1V9M9 20v-6h6v6"/></svg>
                        <span class="text-[10px] leading-tight text-center">Boutique</span>
                    </a>
                @endif

                <a href="{{ route('seller.products.index') }}" class="relative group flex flex-col items-center w-full py-2.5 rounded-xl transition {{ request()->routeIs('seller.products.*') ? 'bg-[#6e0a13]/10 text-[#ed7e0f] font-semibold' : 'text-slate-500 hover:bg-[#6e0a13]/5 hover:text-[#6e0a13]' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    <span class="text-[10px] leading-tight">Produits</span>
                    @if (request()->routeIs('seller.products.*'))
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-[#ed7e0f] rounded-r-full"></span>
                    @endif
                </a>

                <a href="{{ route('seller.orders.index') }}" class="relative group flex flex-col items-center w-full py-2.5 rounded-xl transition {{ request()->routeIs('seller.orders.*') ? 'bg-[#6e0a13]/10 text-[#ed7e0f] font-semibold' : 'text-slate-500 hover:bg-[#6e0a13]/5 hover:text-[#6e0a13]' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span class="text-[10px] leading-tight">Commandes</span>
                    @if (request()->routeIs('seller.orders.*'))
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-[#ed7e0f] rounded-r-full"></span>
                    @endif
                </a>

                <a href="{{ route('seller.shop.editor') }}" class="relative group flex flex-col items-center w-full py-2.5 rounded-xl transition {{ request()->routeIs('seller.shop.*') ? 'bg-[#6e0a13]/10 text-[#ed7e0f] font-semibold' : 'text-slate-500 hover:bg-[#6e0a13]/5 hover:text-[#6e0a13]' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    <span class="text-[10px] leading-tight">Éditeur</span>
                    @if (request()->routeIs('seller.shop.*'))
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-[#ed7e0f] rounded-r-full"></span>
                    @endif
                </a>

                <a href="{{ route('seller.pro') }}" class="relative group flex flex-col items-center w-full py-2.5 rounded-xl transition {{ request()->routeIs('seller.pro*') || request()->routeIs('seller.recharge') ? 'bg-[#6e0a13]/10 text-[#ed7e0f] font-semibold' : 'text-slate-500 hover:bg-[#6e0a13]/5 hover:text-[#6e0a13]' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                    <span class="text-[10px] leading-tight">Boost</span>
                    @if (request()->routeIs('seller.pro*') || request()->routeIs('seller.recharge'))
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-[#ed7e0f] rounded-r-full"></span>
                    @endif
                </a>

                <a href="{{ route('seller.reviews') }}" class="relative group flex flex-col items-center w-full py-2.5 rounded-xl transition {{ request()->routeIs('seller.reviews') ? 'bg-[#6e0a13]/10 text-[#ed7e0f] font-semibold' : 'text-slate-500 hover:bg-[#6e0a13]/5 hover:text-[#6e0a13]' }}">
                    <svg class="w-5 h-5 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/></svg>
                    <span class="text-[10px] leading-tight">Avis</span>
                    @if (request()->routeIs('seller.reviews'))
                        <span class="absolute left-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-[#ed7e0f] rounded-r-full"></span>
                    @endif
                </a>
            </nav>

            <div class="flex flex-col items-center gap-3 mt-4">
                <a href="{{ route('seller.account') }}" title="Mon compte" class="w-10 h-10 rounded-full bg-[#ed7e0f]/10 flex items-center justify-center text-[#ed7e0f] border border-[#ed7e0f]/20 hover:border-[#ed7e0f] overflow-hidden transition">
                    @if ($shopLogo)
                        <img src="{{ $shopLogo }}" alt="{{ $shopName }}" class="w-full h-full object-cover">
                    @else
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    @endif
                </a>
            </div>
        </aside>

        {{-- Mobile drawer --}}
        <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-50 md:hidden">
            <div @click="drawerOpen = false" class="absolute inset-0 bg-slate-900/50"></div>
            <div class="relative w-72 max-w-[85vw] h-full bg-white shadow-xl flex flex-col">
                <div class="flex items-center justify-between px-4 h-16 border-b border-slate-200">
                    <x-brand.logo />
                    <button type="button" @click="drawerOpen = false" class="p-2 rounded-lg hover:bg-slate-100" aria-label="Fermer">
                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <nav class="flex-1 overflow-y-auto p-3 space-y-1 text-sm">
                    <a href="{{ route('seller.dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.dashboard') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Tableau de bord</a>
                    <a href="{{ route('seller.products.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.products.index') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Mes produits</a>
                    <a href="{{ route('seller.products.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-slate-700 hover:bg-slate-50">Ajouter un produit</a>
                    <a href="{{ route('seller.orders.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.orders.*') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Commandes</a>
                    <a href="{{ route('seller.recharge') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.recharge') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Recharger des coins</a>
                    <a href="{{ route('seller.pro') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.pro') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Booster ma boutique</a>
                    <a href="{{ route('seller.shop.editor') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.shop.editor') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Modifier la boutique</a>
                    <a href="{{ route('seller.docs.edit') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.docs.*') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Documents KYC</a>
                    <a href="{{ route('seller.reviews') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.reviews') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Avis clients</a>
                    <a href="{{ route('seller.notifications') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.notifications*') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Notifications</a>
                    <a href="{{ route('seller.catalogue') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.catalogue') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Catalogue PDF</a>
                    <a href="{{ route('seller.account') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl {{ request()->routeIs('seller.account') ? 'bg-orange-50 text-[#ed7e0f] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">Mon compte</a>
                </nav>
                <div class="p-3 border-t border-slate-200">
                    <form method="POST" action="{{ route('seller.logout') }}">
                        @csrf
                        <button type="submit" class="w-full rounded-xl border border-slate-300 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Main content column --}}
        <div class="flex-1 flex flex-col md:pl-[88px] min-w-0">
            <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-6 flex items-center justify-between gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="drawerOpen = true" class="md:hidden p-2 -ml-2 rounded-lg text-slate-700 hover:bg-slate-100" aria-label="Menu">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <h1 class="text-sm sm:text-base font-semibold text-slate-800 truncate">@yield('page_title', 'Espace Vendeur')</h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <a href="{{ route('seller.recharge') }}" class="inline-flex items-center gap-1.5 rounded-full bg-orange-50 border border-orange-200 px-3 py-1.5 text-xs font-semibold text-[#ed7e0f] hover:bg-orange-100 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="2"/><path stroke-linecap="round" stroke-width="2" d="M12 8v8m-2-5.5c0-.8.9-1.5 2-1.5s2 .7 2 1.5-.9 1.5-2 1.5-2 .7-2 1.5.9 1.5 2 1.5 2-.7 2-1.5"/></svg>
                        <span>{{ number_format($sellerCoins, 0, ',', ' ') }} coins</span>
                    </a>

                    <a href="{{ route('seller.notifications') }}" class="p-2 rounded-full text-slate-600 hover:bg-slate-100 transition" title="Notifications" aria-label="Notifications">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                    </a>

                    <a href="{{ route('seller.account') }}" class="hidden sm:inline-flex items-center gap-2 text-xs font-medium text-slate-700 hover:text-[#ed7e0f] max-w-[160px]">
                        <span class="truncate">{{ $shopName }}</span>
                    </a>

                    <form method="POST" action="{{ route('seller.logout') }}" class="hidden sm:block">
                        @csrf
                        <button type="submit" class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-100 transition">
                            Déconnexion
                        </button>
                    </form>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 pb-24 md:pb-8 max-w-7xl w-full mx-auto">
                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-3">
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        {{-- Mobile 5-tab bottom navigation --}}
        <nav class="md:hidden fixed bottom-0 inset-x-0 z-40 bg-white border-t border-slate-200 grid grid-cols-5 h-16">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['match']); @endphp
                <a href="{{ route($item['route']) }}" class="relative flex flex-col items-center justify-center text-[11px] font-medium {{ $active ? 'text-[#ed7e0f]' : 'text-slate-500' }}">
                    @if ($active)
                        <span class="absolute top-0 inset-x-3 h-0.5 bg-[#ed7e0f] rounded-b-full"></span>
                    @endif
                    @switch($item['icon'])
                        @case('home')
                            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            @break
                        @case('bag')
                            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                            @break
                        @case('cart')
                            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                            @break
                        @case('zap')
                            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            @break
                        @default
                            <svg class="w-5 h-5 mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    @endswitch
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>
    </div>
@endsection
