@extends('layouts.client')

@section('title', 'Tous les produits | Akevas')
@section('meta_description', 'Parcourez tous les produits disponibles sur Akevas Marketplace avec filtres de prix et vente en gros.')

@section('content')
    <div class="mx-auto max-w-[1440px] px-4 py-8 sm:px-6 lg:px-8">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-slate-900 sm:text-3xl">Catalogue Produits</h1>
                <p class="mt-1 text-sm text-slate-500">Filtrez par budget ou affichez uniquement les offres de gros.</p>
            </div>
        </div>

        {{-- Barre de filtres SSR --}}
        <form method="GET" action="{{ route('client.products.index') }}" class="mb-8 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="w-36">
                <label for="min_price" class="block text-xs font-medium text-slate-600">Prix min (FCFA)</label>
                <input id="min_price" name="min_price" type="number" min="0" value="{{ $filters['min_price'] ?? '' }}" placeholder="0" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
            </div>
            <div class="w-36">
                <label for="max_price" class="block text-xs font-medium text-slate-600">Prix max (FCFA)</label>
                <input id="max_price" name="max_price" type="number" min="0" value="{{ $filters['max_price'] ?? '' }}" placeholder="500000" class="mt-1 w-full rounded-xl border border-slate-200 px-3 py-2 text-sm focus:border-[#ed7e0f] focus:outline-none">
            </div>
            <label class="inline-flex items-center gap-2 rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-medium text-slate-700">
                <input type="checkbox" name="wholesale" value="1" @checked(!empty($filters['is_wholesale'])) class="rounded text-[#ed7e0f] focus:ring-[#ed7e0f]">
                <span>Gros uniquement</span>
            </label>
            <button type="submit" class="rounded-xl bg-[#ed7e0f] px-5 py-2 text-sm font-semibold text-white transition hover:bg-[#d66a00]">
                Filtrer
            </button>
            @if(!empty($filters['min_price']) || !empty($filters['max_price']) || !empty($filters['is_wholesale']))
                <a href="{{ route('client.products.index') }}" class="px-3 py-2 text-xs font-semibold text-slate-500 hover:text-slate-900">
                    Réinitialiser
                </a>
            @endif
        </form>

        @if(empty($products))
            <div class="rounded-3xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                Aucun produit ne correspond à vos critères pour le moment.
            </div>
        @else
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:gap-5 lg:grid-cols-4 xl:grid-cols-5">
                @foreach($products as $product)
                    <x-client.product-card :product="$product" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
