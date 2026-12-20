@extends('layouts.seller')

@section('title', 'Mon compte — Espace Vendeur')
@section('page_title', 'Mon compte')

@section('content')
    @php
        $userName = $portalUser['userName'] ?? $portalUser['name'] ?? ($sellerData['user']['userName'] ?? 'Vendeur');
        $userEmail = $portalUser['email'] ?? ($sellerData['user']['email'] ?? '—');
        $userPhone = $portalUser['phone_number'] ?? ($sellerData['user']['phone_number'] ?? '—');
        $shopId = $shop['shop_id'] ?? $shop['id'] ?? null;
    @endphp

    <div class="max-w-4xl mx-auto space-y-6">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-2xl bg-orange-50 border border-orange-200 flex items-center justify-center overflow-hidden shrink-0">
                    @if (!empty($shop['shop_profile']))
                        <img src="{{ $shop['shop_profile'] }}" alt="" class="w-full h-full object-cover">
                    @else
                        <span class="text-xl font-bold text-[#ed7e0f]">{{ strtoupper(substr($userName, 0, 1)) }}</span>
                    @endif
                </div>
                <div>
                    <h2 class="text-xl font-bold text-slate-900">{{ $shop['shop_name'] ?? $userName }}</h2>
                    <p class="text-sm text-slate-500">{{ $userEmail }} · {{ $userPhone }}</p>
                </div>
            </div>

            @if ($shopId)
                <a href="http://{{ config('akevas.domains.client') }}/shop/{{ $shopId }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Voir ma boutique publique ↗
                </a>
            @endif
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('seller.shop.editor') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#ed7e0f] transition">
                <h3 class="font-bold text-slate-900">Modifier la boutique</h3>
                <p class="text-xs text-slate-500 mt-1">Nom, description, adresse, catégories et photos.</p>
            </a>
            <a href="{{ route('seller.docs.edit') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#ed7e0f] transition">
                <h3 class="font-bold text-slate-900">Documents KYC</h3>
                <p class="text-xs text-slate-500 mt-1">Mettre à jour votre logo et votre pièce d'identité.</p>
            </a>
            <a href="{{ route('seller.recharge') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#ed7e0f] transition">
                <h3 class="font-bold text-slate-900">Recharger des coins</h3>
                <p class="text-xs text-slate-500 mt-1">Solde actuel : {{ number_format((int) ($shop['coins'] ?? 0), 0, ',', ' ') }} coins.</p>
            </a>
            <a href="{{ route('seller.pro') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#ed7e0f] transition">
                <h3 class="font-bold text-slate-900">Booster ma boutique</h3>
                <p class="text-xs text-slate-500 mt-1">Augmenter votre visibilité sur la marketplace.</p>
            </a>
            <a href="{{ route('seller.reviews') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#ed7e0f] transition">
                <h3 class="font-bold text-slate-900">Avis clients</h3>
                <p class="text-xs text-slate-500 mt-1">Consulter les notes et retours de vos acheteurs.</p>
            </a>
            <a href="{{ route('seller.catalogue') }}" class="bg-white rounded-2xl border border-slate-200 p-5 hover:border-[#ed7e0f] transition">
                <h3 class="font-bold text-slate-900">Catalogue imprimable</h3>
                <p class="text-xs text-slate-500 mt-1">Exporter votre liste de produits au format PDF.</p>
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 flex items-center justify-between">
            <div>
                <p class="font-semibold text-sm text-slate-900">Session vendeur</p>
                <p class="text-xs text-slate-500">Déconnectez-vous en toute sécurité de cet appareil.</p>
            </div>
            <form method="POST" action="{{ route('seller.logout') }}">
                @csrf
                <button type="submit" class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">
                    Se déconnecter
                </button>
            </form>
        </div>
    </div>
@endsection
