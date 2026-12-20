@extends('layouts.base')

@section('body_class', 'min-h-screen bg-gray-50 text-slate-900 antialiased')

@section('layout')
    @php
        $adminUserName = $portalUser['userName'] ?? $portalUser['name'] ?? $portalUser['firstName'] ?? 'Admin';
        $isDash = request()->routeIs('admin.dashboard*');
        $isProd = request()->routeIs('admin.products.*');
        $isDeliv = request()->routeIs('admin.deliveries.*');
        $isShop = request()->routeIs('admin.shops.*');
        $isCat = request()->routeIs('admin.categories.*');
        $isCust = request()->routeIs('admin.customers.*');
        $isOrd = request()->routeIs('admin.orders.*');
        $isRev = request()->routeIs('admin.reviews.*');
        $isFeed = request()->routeIs('admin.feedbacks.*');
        $isTown = request()->routeIs('admin.towns.*');
        $isQuart = request()->routeIs('admin.quarters.*');
        $isAcc = request()->routeIs('admin.account.*');
    @endphp

    <div
        class="flex min-h-screen bg-gray-50"
        x-data="{
            sidebarOpen: false,
            expanded: {
                boutiques: @js($isShop),
                categories: @js($isCat),
                commentaires: @js($isRev),
            },
            toggle(key) {
                this.expanded[key] = !this.expanded[key];
            }
        }"
    >
        {{-- Mobile Menu Toggle Button --}}
        <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            class="fixed left-4 top-3.5 z-50 flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-gray-600 transition hover:bg-gray-100 md:hidden"
            aria-label="Ouvrir le menu"
        >
            <x-admin.icon name="menu" class="h-5 w-5" x-show="!sidebarOpen" />
            <x-admin.icon name="x" class="h-5 w-5" x-show="sidebarOpen" x-cloak />
        </button>

        {{-- Mobile Overlay --}}
        <div
            x-show="sidebarOpen"
            x-cloak
            @click="sidebarOpen = false"
            class="fixed inset-0 z-30 bg-black/20 backdrop-blur-[1px] md:hidden"
        ></div>

        {{-- Sidebar fixe (fidèle à Sidebar.tsx de akevas-client) --}}
        <aside
            class="fixed left-0 top-0 z-40 h-screen w-64 transform bg-white shadow-lg transition-transform duration-200 ease-in-out md:translate-x-0"
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        >
            <div class="flex h-full flex-col bg-white">
                {{-- Logo header --}}
                <div class="flex h-20 items-center justify-center border-b border-gray-100">
                    <a href="{{ route('admin.dashboard') }}" @click="sidebarOpen = false" class="group flex items-center space-x-3">
                        <div class="rounded-xl bg-[#ed7e0f]/10 p-2 transition-colors group-hover:bg-[#ed7e0f]/20">
                            <x-admin.icon name="package" class="h-6 w-6 text-[#ed7e0f]" />
                        </div>
                        <span class="bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-2xl font-bold tracking-tight text-transparent">
                            Akevas
                        </span>
                    </a>
                </div>

                {{-- Navigation 11 entrées --}}
                <nav class="flex-1 space-y-1.5 overflow-y-auto px-4 py-6" aria-label="Navigation administration">
                    {{-- 1. Dashboard --}}
                    <a
                        href="{{ route('admin.dashboard') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isDash ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="dashboard" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isDash ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Dashboard</span>
                    </a>

                    {{-- 2. Products --}}
                    <a
                        href="{{ route('admin.products.index') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isProd ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="package" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isProd ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Products</span>
                    </a>

                    {{-- 3. Livreurs --}}
                    <a
                        href="{{ route('admin.deliveries.index') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isDeliv ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="truck" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isDeliv ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Livreurs</span>
                    </a>

                    {{-- 4. Boutiques (submenu) --}}
                    <div>
                        <button
                            type="button"
                            @click="toggle('boutiques')"
                            class="group flex w-full cursor-pointer items-center justify-between rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isShop ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                        >
                            <span class="flex items-center space-x-3">
                                <x-admin.icon name="store" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isShop ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                                <span>Boutiques</span>
                            </span>
                            <x-admin.icon name="chevron-down" class="h-4 w-4 transition-transform {{ $isShop ? 'text-[#ed7e0f]' : 'text-gray-400' }}" ::class="expanded.boutiques ? 'rotate-180' : ''" />
                        </button>
                        <div x-show="expanded.boutiques" x-cloak class="ml-4 mt-1.5 space-y-1 border-l-2 border-gray-100 pl-4">
                            <a href="{{ route('admin.shops.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 rounded-lg px-4 py-2 text-sm transition {{ request()->routeIs('admin.shops.index') ? 'bg-[#ed7e0f]/10 font-semibold text-[#ed7e0f]' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.shops.index') ? 'bg-[#ed7e0f]' : 'bg-gray-300' }}"></span>
                                <span>Listes</span>
                            </a>
                            <a href="{{ route('admin.shops.create') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 rounded-lg px-4 py-2 text-sm transition {{ request()->routeIs('admin.shops.create') ? 'bg-[#ed7e0f]/10 font-semibold text-[#ed7e0f]' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.shops.create') ? 'bg-[#ed7e0f]' : 'bg-gray-300' }}"></span>
                                <span>Nouvelle boutique</span>
                            </a>
                        </div>
                    </div>

                    {{-- 5. Categories (submenu) --}}
                    <div>
                        <button
                            type="button"
                            @click="toggle('categories')"
                            class="group flex w-full cursor-pointer items-center justify-between rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isCat ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                        >
                            <span class="flex items-center space-x-3">
                                <x-admin.icon name="folder" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isCat ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                                <span>Categories</span>
                            </span>
                            <x-admin.icon name="chevron-down" class="h-4 w-4 transition-transform {{ $isCat ? 'text-[#ed7e0f]' : 'text-gray-400' }}" ::class="expanded.categories ? 'rotate-180' : ''" />
                        </button>
                        <div x-show="expanded.categories" x-cloak class="ml-4 mt-1.5 space-y-1 border-l-2 border-gray-100 pl-4">
                            <a href="{{ route('admin.categories.index') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 rounded-lg px-4 py-2 text-sm transition {{ request()->routeIs('admin.categories.index') ? 'bg-[#ed7e0f]/10 font-semibold text-[#ed7e0f]' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.categories.index') ? 'bg-[#ed7e0f]' : 'bg-gray-300' }}"></span>
                                <span>Listes</span>
                            </a>
                            <a href="{{ route('admin.categories.create') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 rounded-lg px-4 py-2 text-sm transition {{ request()->routeIs('admin.categories.create') ? 'bg-[#ed7e0f]/10 font-semibold text-[#ed7e0f]' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.categories.create') ? 'bg-[#ed7e0f]' : 'bg-gray-300' }}"></span>
                                <span>Nouvelle categorie</span>
                            </a>
                        </div>
                    </div>

                    {{-- 6. Clients --}}
                    <a
                        href="{{ route('admin.customers.index') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isCust ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="users" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isCust ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Clients</span>
                    </a>

                    {{-- 7. Orders --}}
                    <a
                        href="{{ route('admin.orders.index') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isOrd ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="cart" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isOrd ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Orders</span>
                    </a>

                    {{-- 8. Commentaires (submenu) --}}
                    <div>
                        <button
                            type="button"
                            @click="toggle('commentaires')"
                            class="group flex w-full cursor-pointer items-center justify-between rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isRev ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                        >
                            <span class="flex items-center space-x-3">
                                <x-admin.icon name="star" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isRev ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                                <span>Commentaires</span>
                            </span>
                            <x-admin.icon name="chevron-down" class="h-4 w-4 transition-transform {{ $isRev ? 'text-[#ed7e0f]' : 'text-gray-400' }}" ::class="expanded.commentaires ? 'rotate-180' : ''" />
                        </button>
                        <div x-show="expanded.commentaires" x-cloak class="ml-4 mt-1.5 space-y-1 border-l-2 border-gray-100 pl-4">
                            <a href="{{ route('admin.reviews.products') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 rounded-lg px-4 py-2 text-sm transition {{ request()->routeIs('admin.reviews.products') ? 'bg-[#ed7e0f]/10 font-semibold text-[#ed7e0f]' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.reviews.products') ? 'bg-[#ed7e0f]' : 'bg-gray-300' }}"></span>
                                <span>Produits</span>
                            </a>
                            <a href="{{ route('admin.reviews.shops') }}" @click="sidebarOpen = false" class="flex items-center space-x-3 rounded-lg px-4 py-2 text-sm transition {{ request()->routeIs('admin.reviews.shops') ? 'bg-[#ed7e0f]/10 font-semibold text-[#ed7e0f]' : 'text-gray-500 hover:bg-gray-50 hover:text-gray-900' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ request()->routeIs('admin.reviews.shops') ? 'bg-[#ed7e0f]' : 'bg-gray-300' }}"></span>
                                <span>Boutiques</span>
                            </a>
                        </div>
                    </div>

                    {{-- 9. Feedbacks --}}
                    <a
                        href="{{ route('admin.feedbacks.index') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isFeed ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="message" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isFeed ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Feedbacks</span>
                    </a>

                    {{-- 10. Villes --}}
                    <a
                        href="{{ route('admin.towns.index') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isTown ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="map" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isTown ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Villes</span>
                    </a>

                    {{-- 11. Quartiers --}}
                    <a
                        href="{{ route('admin.quarters.index') }}"
                        @click="sidebarOpen = false"
                        class="group flex items-center space-x-3 rounded-xl px-4 py-3 text-sm font-medium transition-all {{ $isQuart ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}"
                    >
                        <x-admin.icon name="map-pin" class="h-5 w-5 transition-transform group-hover:scale-105 {{ $isQuart ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Quartiers</span>
                    </a>
                </nav>

                {{-- Footer Compte + Déconnexion --}}
                <div class="flex flex-col gap-2 border-t border-gray-100 bg-gray-50/30 p-4">
                    <a
                        href="{{ route('admin.account.index') }}"
                        @click="sidebarOpen = false"
                        class="flex items-center space-x-3 rounded-xl px-4 py-2.5 text-sm font-medium transition-all {{ $isAcc ? 'bg-gradient-to-r from-[#ed7e0f]/10 to-transparent text-[#ed7e0f] shadow-xs ring-1 ring-[#ed7e0f]/20' : 'text-gray-700 hover:bg-white hover:text-gray-900 hover:shadow-xs' }}"
                    >
                        <x-admin.icon name="user" class="h-5 w-5 {{ $isAcc ? 'text-[#ed7e0f]' : 'text-gray-400' }}" />
                        <span>Compte</span>
                    </a>

                    <form method="POST" action="{{ route('admin.logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full cursor-pointer items-center rounded-xl border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 shadow-xs transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        >
                            <x-admin.icon name="logout" class="mr-3 h-5 w-5 text-gray-400" />
                            <span>Deconnexion</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- Colonne principale --}}
        <div class="min-w-0 flex-1 md:ml-64">
            {{-- Header fixe (fidèle à Header.tsx de akevas-client) --}}
            <header class="fixed left-0 right-0 top-0 z-30 h-16 border-b border-gray-200/80 bg-white/80 backdrop-blur-sm md:left-64">
                <div class="flex h-full items-center justify-between px-4 pl-14 md:pl-6">
                    {{-- Recherche desktop --}}
                    <div class="hidden w-full max-w-[400px] sm:block">
                        <form method="GET" action="{{ route('admin.products.index') }}" class="relative">
                            <x-admin.icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" />
                            <input
                                type="search"
                                name="q"
                                value="{{ request()->query('q', '') }}"
                                placeholder="Rechercher..."
                                class="w-full rounded-lg border border-gray-200 bg-white/60 py-2 pl-9 pr-4 text-sm text-gray-700 transition focus:border-[#ed7e0f] focus:bg-white focus:outline-none"
                            >
                        </form>
                    </div>
                    <div class="sm:hidden"></div>

                    {{-- Actions droite --}}
                    <div class="flex items-center gap-1.5 sm:gap-2">
                        {{-- Notifications dropdown --}}
                        <div class="relative" x-data="{ notifOpen: false }" @click.outside="notifOpen = false">
                            <button
                                type="button"
                                @click="notifOpen = !notifOpen"
                                class="relative flex h-9 w-9 cursor-pointer items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-800"
                                aria-label="Notifications"
                            >
                                <x-admin.icon name="bell" class="h-5 w-5" />
                                <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-red-500"></span>
                            </button>

                            <div x-show="notifOpen" x-cloak class="absolute right-0 mt-2 w-80 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
                                <div class="border-b border-gray-100 px-4 py-2.5 text-sm font-semibold text-gray-900">Notifications</div>
                                <div class="divide-y divide-gray-50">
                                    <a href="{{ route('admin.orders.index') }}" class="block px-4 py-3 hover:bg-gray-50">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium text-gray-900">Nouvelle commande</span>
                                            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                                        </div>
                                        <p class="mt-0.5 text-xs text-gray-500">Consultez les commandes récentes</p>
                                    </a>
                                    <a href="{{ route('admin.feedbacks.index') }}" class="block px-4 py-3 hover:bg-gray-50">
                                        <div class="flex items-center justify-between">
                                            <span class="text-sm font-medium text-gray-900">Feedbacks en attente</span>
                                            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                                        </div>
                                        <p class="mt-0.5 text-xs text-gray-500">Vérifiez les retours vendeurs &amp; livreurs</p>
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Settings --}}
                        <a
                            href="{{ route('admin.account.index') }}"
                            class="hidden h-9 w-9 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-800 sm:inline-flex"
                            aria-label="Paramètres"
                        >
                            <x-admin.icon name="settings" class="h-5 w-5" />
                        </a>

                        {{-- User menu --}}
                        <div class="relative" x-data="{ userOpen: false }" @click.outside="userOpen = false">
                            <button
                                type="button"
                                @click="userOpen = !userOpen"
                                class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-1.5 transition hover:bg-gray-100"
                            >
                                <x-user.avatar :user="['userName' => $adminUserName]" size="sm" bg="bg-orange-100 text-[#ed7e0f]" />
                                <div class="hidden text-left md:block">
                                    <div class="text-sm font-medium leading-tight text-gray-900">{{ $adminUserName }}</div>
                                    <div class="text-xs text-gray-500">Administrateur</div>
                                </div>
                            </button>

                            <div x-show="userOpen" x-cloak class="absolute right-0 mt-2 w-56 rounded-xl border border-gray-200 bg-white py-1.5 shadow-xl">
                                <div class="border-b border-gray-100 px-4 py-2 text-sm font-semibold text-gray-900">Mon compte</div>
                                <a href="{{ route('admin.account.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <x-admin.icon name="user" class="h-4 w-4 text-gray-400" />
                                    Profil
                                </a>
                                <a href="{{ route('admin.account.index') }}" class="flex items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                    <x-admin.icon name="settings" class="h-4 w-4 text-gray-400" />
                                    Paramètres
                                </a>
                                <form method="POST" action="{{ route('admin.logout') }}" class="mt-1 border-t border-gray-100 pt-1">
                                    @csrf
                                    <button type="submit" class="flex w-full cursor-pointer items-center gap-2 px-4 py-2 text-left text-sm text-red-600 hover:bg-red-50">
                                        <x-admin.icon name="logout" class="h-4 w-4 text-red-500" />
                                        Déconnexion
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Contenu principal --}}
            <main class="mt-16 p-4 md:p-6">
                @if (session('success'))
                    <div x-data="{ show: true }" x-show="show" class="mb-5 flex items-center justify-between rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
                        <span class="flex items-center gap-2">
                            <x-admin.icon name="check-circle" class="h-4 w-4 shrink-0 text-green-600" />
                            {{ session('success') }}
                        </span>
                        <button type="button" @click="show = false" class="cursor-pointer text-green-600 hover:text-green-800" aria-label="Fermer">
                            <x-admin.icon name="x" class="h-4 w-4" />
                        </button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 space-y-1 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                        @foreach ($errors->all() as $error)
                            <p class="flex items-center gap-2">
                                <x-admin.icon name="alert-circle" class="h-4 w-4 shrink-0 text-red-500" />
                                <span>{{ $error }}</span>
                            </p>
                        @endforeach
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
@endsection
