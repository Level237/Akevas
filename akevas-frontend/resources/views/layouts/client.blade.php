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

    <div class="flex min-h-screen flex-col bg-[#F8F9FC]" x-data="{ drawerOpen: false }">
        {{-- 1. TopBar bordeaux (masquée si utilisateur connecté) --}}
        @if(!$portalAuthenticated)
            <div class="bg-[#6e0a13] px-4 py-2.5 text-white">
                <div class="mx-auto flex max-w-[1440px] flex-wrap items-center justify-center gap-3 text-center">
                    <span class="text-xs font-bold uppercase tracking-wide sm:text-sm">
                        DEVENEZ VENDEUR SUR AKEVAS
                    </span>
                    <a
                        href="{{ $sellerBaseUrl }}"
                        class="inline-flex items-center rounded-md bg-[#ed7e0f] px-4 py-1.5 text-xs font-bold text-white shadow-sm transition hover:bg-[#d66a00] sm:text-sm"
                    >
                        Créer votre boutique
                    </a>
                </div>
            </div>
        @endif

        {{-- 2. Header principal (2 lignes fidèles à la maquette) --}}
        <header class="sticky top-0 z-40 bg-white shadow-[0_1px_0_0_rgba(15,23,42,0.06)]">
            {{-- Ligne 1 : Logo | Barre de recherche | FEMME HOMME ENFANT | Compte | Panier --}}
            <div class="mx-auto flex h-[72px] max-w-[1440px] items-center justify-between gap-6 px-4 sm:px-6 lg:px-8">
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
                            <a
                                href="{{ url('/gender/' . ($gender['id'] ?? '')) }}"
                                wire:navigate
                                class="text-xs font-semibold uppercase tracking-wider text-slate-800 transition hover:text-[#ed7e0f]"
                            >
                                {{ $gender['gender_name'] ?? $gender['name'] ?? '' }}
                            </a>
                        @endforeach
                    </nav>

                    <div class="flex items-center gap-3">
                        {{-- Icône Compte / Menu utilisateur --}}
                        @if($portalAuthenticated)
                            <div class="relative" x-data="{ userMenu: false }" @click.outside="userMenu = false">
                                <button
                                    type="button"
                                    @click="userMenu = !userMenu"
                                    class="inline-flex items-center justify-center rounded-full p-2 text-slate-800 transition hover:bg-slate-100 hover:text-[#ed7e0f]"
                                    aria-label="Mon compte"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                    </svg>
                                </button>
                                <div
                                    x-show="userMenu"
                                    x-cloak
                                    class="absolute right-0 mt-2 w-48 rounded-xl border border-slate-200 bg-white py-2 shadow-lg"
                                >
                                    <div class="border-b border-slate-100 px-4 py-2">
                                        <p class="truncate text-xs font-semibold text-slate-900">{{ $portalUser['name'] ?? 'Mon compte' }}</p>
                                    </div>
                                    <div class="space-y-0.5 px-2 py-1 text-xs font-medium text-slate-700">
                                        <a href="{{ route('client.account') }}" class="block rounded-lg px-2 py-1.5 hover:bg-slate-50">Tableau de bord</a>
                                        <a href="{{ route('client.orders') }}" class="block rounded-lg px-2 py-1.5 hover:bg-slate-50">Mes commandes</a>
                                        <a href="{{ route('client.profile') }}" class="block rounded-lg px-2 py-1.5 hover:bg-slate-50">Mon profil</a>
                                    </div>
                                    <form method="POST" action="{{ route('client.logout') }}" class="border-t border-slate-100 px-2 pt-1">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg px-2 py-1.5 text-left text-xs font-medium text-red-600 hover:bg-red-50">
                                            Déconnexion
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
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                            </a>
                        @endif

                        {{-- Icône Panier Livewire avec badge dynamique --}}
                        @livewire(\App\Modules\Client\Livewire\CartBadge::class)
                    </div>
                </div>
            </div>

            {{-- Barre de recherche mobile --}}
            <div class="border-t border-slate-100 px-4 py-2.5 md:hidden">
                @livewire(\App\Modules\Client\Livewire\SearchBar::class)
            </div>

            {{-- Ligne 2 : Hamburger orange à gauche + Catégories centrées avec chevrons --}}
            <div class="hidden border-t border-slate-100 md:block">
                <div class="mx-auto flex h-11 max-w-[1440px] items-center justify-between px-4 sm:px-6 lg:px-8">
                    <button
                        type="button"
                        @click="drawerOpen = true"
                        class="inline-flex items-center justify-center rounded-lg p-1.5 text-[#ed7e0f] transition hover:bg-orange-50"
                        aria-label="Toutes les catégories"
                    >
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>

                    <nav class="no-scrollbar flex flex-1 items-center justify-center gap-6 overflow-x-auto px-6" aria-label="Catégories">
                        @foreach($navCategories as $category)
                            <a
                                href="{{ url('/c/' . ($category['category_url'] ?? $category['id'] ?? '')) }}"
                                wire:navigate
                                class="inline-flex shrink-0 items-center gap-1 text-[13px] font-medium text-slate-700 transition hover:text-[#ed7e0f]"
                            >
                                <span>{{ $category['category_name'] ?? $category['name'] ?? '' }}</span>
                                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                </svg>
                            </a>
                        @endforeach
                    </nav>

                    <div class="w-8 shrink-0"></div>
                </div>
            </div>
        </header>

        {{-- Drawer latéral Catégories (au clic sur le hamburger orange) --}}
        <div x-show="drawerOpen" x-cloak class="fixed inset-0 z-50 flex">
            <div class="fixed inset-0 bg-black/40 backdrop-blur-xs" @click="drawerOpen = false"></div>
            <div class="relative z-10 flex w-72 max-w-[85vw] flex-col bg-white shadow-2xl">
                <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                    <span class="text-sm font-bold text-slate-900">Toutes les catégories</span>
                    <button type="button" @click="drawerOpen = false" class="rounded-lg p-1 text-slate-500 hover:bg-slate-100">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                    </button>
                </div>
                <div class="flex-1 space-y-1 overflow-y-auto p-3">
                    @foreach($navCategories as $category)
                        <a
                            href="{{ url('/c/' . ($category['category_url'] ?? $category['id'] ?? '')) }}"
                            class="flex items-center justify-between rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 transition hover:bg-orange-50 hover:text-[#ed7e0f]"
                        >
                            <span>{{ $category['category_name'] ?? $category['name'] ?? '' }}</span>
                            <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" /></svg>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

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
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" />
            </svg>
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

        {{-- Navigation mobile fixe en bas --}}
        <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-slate-200 bg-white/95 backdrop-blur md:hidden">
            <div class="grid grid-cols-4 py-2 text-center text-[11px] font-medium text-slate-600">
                <a href="{{ route('client.home') }}" class="flex flex-col items-center gap-1 {{ request()->routeIs('client.home') ? 'text-[#ed7e0f]' : '' }}">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 12 8.954-8.955a1.126 1.126 0 0 1 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75" /></svg>
                    Accueil
                </a>
                <a href="{{ url('/shops') }}" class="flex flex-col items-center gap-1">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 21v-7.5a.75.75 0 0 1 .75-.75h3a.75.75 0 0 1 .75.75V21m-4.5 0H2.36m11.14 0H18m0 0h3.64m-1.39 0V9.349M3.75 21V9.349m0 0a3.001 3.001 0 0 0 3.75-.615A2.993 2.993 0 0 0 9.75 9.75c.896 0 1.7-.393 2.25-1.016a2.993 2.993 0 0 0 2.25 1.016c.896 0 1.7-.393 2.25-1.015a3.001 3.001 0 0 0 3.75.614" /></svg>
                    Boutiques
                </a>
                <a href="{{ url('/cart') }}" class="flex flex-col items-center gap-1">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272" /></svg>
                    Panier
                </a>
                <a href="{{ $portalAuthenticated ? route('client.account') : route('client.login') }}" class="flex flex-col items-center gap-1">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" /></svg>
                    Compte
                </a>
            </div>
        </nav>
    </div>
@endsection
