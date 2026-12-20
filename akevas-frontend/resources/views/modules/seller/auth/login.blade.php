@extends('layouts.base')

@section('title', 'Connexion vendeur — Akevas')
@section('body_class', 'min-h-screen bg-slate-50 antialiased')

@section('layout')
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        {{-- Left visual band --}}
        <div class="hidden lg:flex relative flex-col justify-between p-12 text-white overflow-hidden bg-[#6e0a13]">
            <img src="{{ asset('images/shop.jpg') }}" alt="Boutique partenaire Akevas" class="absolute inset-0 w-full h-full object-cover opacity-30">
            <div class="absolute inset-0 bg-gradient-to-t from-[#3c050a]/90 via-[#6e0a13]/70 to-[#6e0a13]/50"></div>

            <div class="relative z-10">
                <a href="{{ route('seller.home') }}" class="inline-flex items-center gap-2 bg-white rounded-xl px-3 py-2 shadow-sm">
                    <x-brand.logo />
                </a>
            </div>

            <div class="relative z-10 max-w-md space-y-4">
                <h2 class="text-3xl font-bold leading-tight">Pilotez votre boutique au quotidien</h2>
                <p class="text-white/85 text-sm leading-relaxed">
                    Ajoutez vos produits, suivez les commandes en cours et boostez votre visibilité depuis un seul tableau de bord.
                </p>
                <div class="pt-4 border-t border-white/20 text-xs text-white/75">
                    « Depuis que nous gérons nos commandes sur Akevas, le suivi client et la livraison sont beaucoup plus clairs. »
                </div>
            </div>
        </div>

        {{-- Right form --}}
        <div class="flex flex-col justify-center px-6 py-12 sm:px-12 lg:px-20 bg-white">
            <div class="w-full max-w-md mx-auto">
                <div class="lg:hidden mb-8 flex items-center justify-between">
                    <a href="{{ route('seller.home') }}"><x-brand.logo /></a>
                    <a href="{{ route('seller.home') }}" class="text-xs font-medium text-slate-600 hover:text-[#ed7e0f]">Retour à l'accueil</a>
                </div>

                <h1 class="text-2xl font-bold text-slate-900">Connexion Espace Vendeur</h1>
                <p class="text-sm text-slate-600 mt-1.5 mb-8">
                    Connectez-vous avec votre numéro de téléphone et votre mot de passe.
                </p>

                @if (session('success'))
                    <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700 space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form method="POST" action="{{ route('seller.login.submit') }}" class="space-y-5" x-data="{ showPwd: false }">
                    @csrf

                    <div>
                        <label for="phone_number" class="block text-sm font-medium text-slate-700 mb-1.5">Numéro de téléphone</label>
                        <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-[#ed7e0f] focus-within:ring-2 focus-within:ring-[#ed7e0f]/20">
                            <span class="inline-flex items-center px-3.5 bg-slate-50 border-r border-slate-200 text-sm text-slate-600 font-medium">+237</span>
                            <input
                                id="phone_number"
                                name="phone_number"
                                type="tel"
                                value="{{ old('phone_number') }}"
                                required
                                autocomplete="tel"
                                placeholder="6XX XXX XXX"
                                class="flex-1 px-3.5 py-2.5 text-sm outline-none bg-white"
                            >
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">Mot de passe</label>
                        <div class="relative">
                            <input
                                id="password"
                                name="password"
                                :type="showPwd ? 'text' : 'password'"
                                required
                                autocomplete="current-password"
                                placeholder="Votre mot de passe"
                                class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 pr-11 text-sm outline-none focus:border-[#ed7e0f] focus:ring-2 focus:ring-[#ed7e0f]/20"
                            >
                            <button type="button" @click="showPwd = !showPwd" class="absolute inset-y-0 right-0 px-3 text-xs text-slate-500 hover:text-slate-700">
                                <span x-text="showPwd ? 'Masquer' : 'Voir'">Voir</span>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="w-full rounded-xl bg-[#ed7e0f] py-3 text-sm font-semibold text-white hover:bg-[#d97100] transition cursor-pointer">
                        Se connecter
                    </button>
                </form>

                <div class="mt-7 pt-6 border-t border-slate-100 text-center space-y-2 text-sm text-slate-600">
                    <p>
                        Vous n'avez pas encore de boutique ?
                        <a href="{{ route('seller.register') }}" class="font-semibold text-[#ed7e0f] hover:underline">Ouvrir ma boutique</a>
                    </p>
                    <p class="text-xs text-slate-400">
                        <a href="{{ route('seller.home') }}" class="hover:text-slate-600">← Retour à l'accueil vendeur</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
