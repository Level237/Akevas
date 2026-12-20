@extends('layouts.seller-public')

@section('title', 'Vendre sur Akevas — Espace Vendeur')

@section('content')
    {{-- Hero Section (reproduit Homepage.tsx) --}}
    <section class="relative bg-gradient-to-r from-[#ed7e0f] to-[#6e0a13] py-16 sm:py-24">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 text-center text-white">
            <h1 class="text-3xl sm:text-5xl font-bold mb-5 leading-tight">
                Développez votre business avec Akevas
            </h1>
            <p class="text-base sm:text-xl text-white/90 max-w-2xl mx-auto mb-8">
                Ouvrez votre boutique en ligne, publiez vos produits et gérez vos commandes depuis un espace simple conçu pour les commerçants au Cameroun.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-3">
                <a href="{{ route('seller.register') }}" class="inline-flex items-center justify-center rounded-xl bg-white px-7 py-3.5 text-sm sm:text-base font-semibold text-[#ed7e0f] hover:bg-slate-100 transition">
                    Commencer maintenant
                </a>
                <a href="{{ route('seller.login') }}" class="inline-flex items-center justify-center rounded-xl border border-white/40 bg-white/10 px-7 py-3.5 text-sm sm:text-base font-semibold text-white hover:bg-white/20 transition">
                    J'ai déjà un compte
                </a>
            </div>
        </div>
    </section>

    {{-- Benefits Section --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 py-14 sm:py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 sm:gap-8">
            <div class="bg-white p-7 rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-5 text-[#ed7e0f]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-900 mb-2">Vendez sans limites</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Touchez des acheteurs dans plusieurs villes grâce à votre vitrine en ligne et votre catalogue produits structuré.
                </p>
            </div>

            <div class="bg-white p-7 rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-5 text-[#ed7e0f]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8h4l3 4v4a1 1 0 01-1 1h-1"/></svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-900 mb-2">Logistique simplifiée</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Suivez chaque commande étape par étape et appuyez-vous sur le réseau de livraison Akevas pour expédier vos colis.
                </p>
            </div>

            <div class="bg-white p-7 rounded-2xl border border-slate-100 shadow-sm">
                <div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center mb-5 text-[#ed7e0f]">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"/></svg>
                </div>
                <h2 class="text-lg font-semibold text-slate-900 mb-2">Paiements sécurisés</h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Encaissements fiables par Orange Money et MTN Mobile Money avec suivi de vos transactions depuis le tableau de bord.
                </p>
            </div>
        </div>
    </section>

    {{-- Illustration Section --}}
    <section class="bg-white py-14 sm:py-20 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-14 items-center">
            <div class="relative hidden lg:block">
                <img src="{{ asset('images/vendor.jpg') }}" alt="Vendeur sur Akevas" class="w-full max-w-lg mx-auto rounded-2xl shadow-md object-cover">
            </div>

            <div class="space-y-5">
                <h2 class="text-2xl sm:text-4xl font-bold text-slate-900 leading-tight">
                    Transformez votre activité en boutique en ligne
                </h2>

                <div class="lg:hidden">
                    <img src="{{ asset('images/vendor.jpg') }}" alt="Vendeur sur Akevas" class="w-full max-w-md mx-auto rounded-2xl shadow-md object-cover">
                </div>

                <p class="text-base text-slate-600 leading-relaxed">
                    Que vous soyez artisan, créateur ou commerçant, Akevas réunit vos produits, vos commandes, vos avis clients et vos options de visibilité au même endroit.
                </p>

                <ul class="space-y-3 text-sm sm:text-base text-slate-700">
                    <li class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        Inscription gratuite et validation rapide du dossier
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        Gestion des variantes, prix de gros et stocks en temps réel
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-6 h-6 rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        Assistance vendeur dédiée 7j/7
                    </li>
                </ul>

                <div class="pt-3">
                    <a href="{{ route('seller.register') }}" class="inline-flex items-center gap-2 rounded-xl bg-[#ed7e0f] px-7 py-3.5 text-sm font-semibold text-white hover:bg-[#d97100] transition">
                        Créer ma boutique
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Section --}}
    <section class="max-w-4xl mx-auto px-4 sm:px-6 py-16 text-center">
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mb-4">Prêt à lancer votre boutique ?</h2>
        <p class="text-slate-600 mb-7 max-w-xl mx-auto">
            Préparez vos informations personnelles, votre logo et votre pièce d'identité pour démarrer en quelques minutes.
        </p>
        <div class="flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('seller.register') }}" class="rounded-xl bg-[#ed7e0f] px-7 py-3.5 text-sm font-semibold text-white hover:bg-[#d97100] transition">
                Devenir vendeur
            </a>
            <a href="{{ route('seller.guide') }}" class="rounded-xl bg-slate-200/80 px-7 py-3.5 text-sm font-semibold text-slate-800 hover:bg-slate-200 transition">
                Lire le guide vendeur
            </a>
        </div>
    </section>
@endsection
