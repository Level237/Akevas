@extends('layouts.base')

@section('body_class', 'min-h-screen bg-[#F8F9FC] text-slate-900 antialiased')

@section('layout')
    {{-- TopBar --}}
    <div class="bg-[#6e0a13] text-white text-xs sm:text-sm py-2 px-4">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center justify-between gap-2">
            <span class="font-medium">Espace Vendeur Akevas — Vendez à travers tout le Cameroun</span>
            <div class="flex items-center gap-4">
                <a href="{{ route('seller.guide') }}" class="hover:underline text-white/90">Guide vendeur</a>
                <a href="{{ route('seller.help') }}" class="hover:underline text-white/90">Aide</a>
                <a href="http://{{ config('akevas.domains.client') }}" class="hover:underline text-white/90 hidden sm:inline">Aller sur la marketplace</a>
            </div>
        </div>
    </div>

    {{-- Header --}}
    <header class="sticky top-0 z-40 bg-white border-b border-slate-200/80 shadow-xs" x-data="{ open: false }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('seller.home') }}" class="flex items-center gap-2 shrink-0">
                <x-brand.logo />
                <span class="hidden sm:inline-block rounded-md bg-[#6e0a13]/10 px-2 py-0.5 text-xs font-semibold text-[#6e0a13]">Vendeur</span>
            </a>

            <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-700">
                <a href="{{ route('seller.home') }}" class="hover:text-[#ed7e0f] transition {{ request()->routeIs('seller.home') ? 'text-[#ed7e0f]' : '' }}">Accueil</a>
                <a href="{{ route('seller.guide') }}" class="hover:text-[#ed7e0f] transition {{ request()->routeIs('seller.guide') ? 'text-[#ed7e0f]' : '' }}">Comment vendre</a>
                <a href="{{ route('seller.help') }}" class="hover:text-[#ed7e0f] transition {{ request()->routeIs('seller.help') ? 'text-[#ed7e0f]' : '' }}">Centre d'aide</a>
            </nav>

            <div class="hidden md:flex items-center gap-3">
                @if (!empty($portalUser))
                    <a href="{{ route('seller.dashboard') }}" class="rounded-xl bg-[#ed7e0f] px-4 py-2 text-sm font-medium text-white hover:bg-[#d97100] transition">
                        Tableau de bord
                    </a>
                @else
                    <a href="{{ route('seller.login') }}" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                        Connexion
                    </a>
                    <a href="{{ route('seller.register') }}" class="rounded-xl bg-[#ed7e0f] px-4 py-2 text-sm font-medium text-white hover:bg-[#d97100] transition">
                        Ouvrir ma boutique
                    </a>
                @endif
            </div>

            <button type="button" @click="open = !open" class="md:hidden rounded-lg p-2 text-slate-700 hover:bg-slate-100" aria-label="Ouvrir le menu">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    <path x-show="open" x-cloak stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div x-show="open" x-cloak class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-3 text-sm">
            <a href="{{ route('seller.home') }}" class="block py-1.5 font-medium text-slate-700">Accueil</a>
            <a href="{{ route('seller.guide') }}" class="block py-1.5 font-medium text-slate-700">Comment vendre</a>
            <a href="{{ route('seller.help') }}" class="block py-1.5 font-medium text-slate-700">Centre d'aide</a>
            <div class="pt-2 border-t border-slate-100 flex flex-col gap-2">
                @if (!empty($portalUser))
                    <a href="{{ route('seller.dashboard') }}" class="text-center rounded-xl bg-[#ed7e0f] px-4 py-2.5 font-medium text-white">Tableau de bord</a>
                @else
                    <a href="{{ route('seller.login') }}" class="text-center rounded-xl border border-slate-300 px-4 py-2.5 font-medium text-slate-700">Connexion</a>
                    <a href="{{ route('seller.register') }}" class="text-center rounded-xl bg-[#ed7e0f] px-4 py-2.5 font-medium text-white">Ouvrir ma boutique</a>
                @endif
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="bg-slate-900 text-slate-300 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-10 grid grid-cols-1 md:grid-cols-3 gap-8 text-sm">
            <div>
                <p class="text-white font-semibold text-base mb-2">Akevas Vendeur</p>
                <p class="text-slate-400 leading-relaxed">
                    La plateforme pour créer votre boutique en ligne, gérer vos commandes et développer vos ventes en toute simplicité.
                </p>
            </div>
            <div>
                <p class="text-white font-semibold mb-3">Liens utiles</p>
                <ul class="space-y-2 text-slate-400">
                    <li><a href="{{ route('seller.register') }}" class="hover:text-white">Ouvrir une boutique</a></li>
                    <li><a href="{{ route('seller.guide') }}" class="hover:text-white">Guide du vendeur</a></li>
                    <li><a href="{{ route('seller.help') }}" class="hover:text-white">Questions fréquentes</a></li>
                    <li><a href="{{ route('seller.login') }}" class="hover:text-white">Connexion vendeur</a></li>
                </ul>
            </div>
            <div>
                <p class="text-white font-semibold mb-3">Assistance</p>
                <ul class="space-y-2 text-slate-400">
                    <li>Support vendeur disponible 7j/7</li>
                    <li>Paiements par Orange Money &amp; MTN MoMo</li>
                    <li><a href="http://{{ config('akevas.domains.client') }}" class="hover:text-white">Retour sur akevas.com</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800 py-5 text-center text-xs text-slate-500">
            © {{ date('Y') }} Akevas. Tous droits réservés.
        </div>
    </footer>
@endsection
